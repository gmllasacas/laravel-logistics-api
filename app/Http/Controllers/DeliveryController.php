<?php

namespace App\Http\Controllers;

use App\Classes\DeliveryCreationService;
use App\Exceptions\CreateException;
use App\Http\Requests\CreateDeliveryRequest;
use App\Http\Requests\GetPackageSizeRequest;
use App\Http\Requests\ListDeliveriesRequest;
use App\Http\Requests\UpdateDeliveryRequest;
use App\Http\Requests\BulkUpdateReadyForPickUpDeliveryRequest;
use App\Http\Resources\DeliveriesCollection;
use App\Http\Resources\DeliveryLabelsCollection;
use App\Http\Resources\DeliveryResource;
use App\Http\Resources\DeliveryStatusesCollection;
use App\Http\Resources\DeliveryUpdatesCollection;
use App\Http\Resources\DeliveryBulkUpdatesCollection;
use App\Http\Resources\FullDeliveryResource;
use App\Http\Resources\PackageStatusResource;
use App\Http\Resources\LabelResource;
use App\Http\Resources\PODCollection;
use App\Jobs\PrintLabels;
use App\Models\Delivery;
use App\Models\DeliveryStatus;
use App\Models\Package;
use App\Models\SpeedService;
use App\Models\Store;
use App\Repositories\AccountRepository;
use App\Repositories\DeliveryRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Arr;
use Carbon\Carbon;

class DeliveryController extends Controller
{
    /**
     * @var DeliveryRepository
     */
    protected $delivery_repository;

    /**
     * @var DeliveryCreationService
     */
    protected $delivery_creation_service;

    /**
     * DeliveryController constructor.
     * @param DeliveryRepository $delivery_repository
     * @param DeliveryCreationService $delivery_creation_service
     */
    public function __construct(
        DeliveryRepository $delivery_repository,
        DeliveryCreationService $delivery_creation_service
    ) {
        $this->delivery_repository = $delivery_repository;
        $this->delivery_creation_service = $delivery_creation_service;
    }

    /**
     * @param CreateDeliveryRequest $request
     * @return JsonResponse
     */
    public function create(CreateDeliveryRequest $request): JsonResponse
    {
        try {
            $delivery = $this->delivery_creation_service->create($request, false);

            return (new DeliveryResource($delivery))->response()->setStatusCode(200);
        } catch (CreateException $e) {
            return response()->json($e->getMessage(), 400);
        } catch (\Throwable $e) {
            Log::error('Delivery controller error: ' . $e->getMessage());
            return response()->json('Unable to process request', 400);
        }
    }

    /**
     * @param UpdateDeliveryRequest $request
     * @param string $delivery_id
     * @return JsonResponse
     */
    public function update(UpdateDeliveryRequest $request, string $delivery_id): JsonResponse
    {
        try {
            $delivery = Delivery::query()->where('delivery_id', $delivery_id)->first();
            if (!$delivery) {
                return response()->json("Delivery not found", 404);
            }
            if ($request->user()->cannot('update', $delivery)) {
                return response()->json('Permission denied', 403);
            }
            if ($delivery->ready_for_pickup && !$request->input('ready_for_pickup')) {
                return response()->json("Ready for pickup can't be changed", 400);
            }
            if (!$delivery->isEditable()) {
                return response()->json("Delivery not editable", 400);
            }

            //hack for unset spedd_service after validation to validate delivery end time based on speed service
            $inputs = $request->validated();
            unset($inputs['speed_service']);

            Log::debug('Delivery Update API Payload: ' . PHP_EOL . $request->getContent());
            $delivery = $this->delivery_repository->edit($delivery, $inputs);

            return (new DeliveryResource($delivery))->response()->setStatusCode(200);
        } catch (\Throwable $e) {
            Log::error('Delivery controller error: ' . $e->getMessage());
            return response()->json('Unable to process request', 400);
        }
    }

    /**
     * @param BulkUpdateReadyForPickUpDeliveryRequest $request
     * @return JsonResponse
     */
    public function bulkUpdateReadyForPickup(BulkUpdateReadyForPickUpDeliveryRequest $request): JsonResponse
    {
        try {
            $delivery_ids = $request->validated();
            $now = date('Y-m-d');

            foreach ($delivery_ids['deliveries'] as $delivery_id) {
                $delivery = Delivery::query()->where('delivery_id', $delivery_id)->first();
                if (!$delivery) {
                    return response()->json("Delivery " . $delivery_id . " not found", 404);
                }

                if ($request->user()->cannot('update', $delivery)) {
                    return response()->json('Permission denied', 403);
                }

                if (!$delivery->isEditable()) {
                    return response()->json("Delivery " . $delivery_id . " not editable", 400);
                }

                if ($delivery->delivery_date < $now) {
                    return response()->json("Delivery date is in the past for " . $delivery_id, 400);
                }
            }

            Log::debug('Bulk Update API Payload: ' . PHP_EOL . $request->getContent());
            $deliveries = $this->delivery_repository->bulkEdit($delivery_ids['deliveries'], 'ready_for_pickup');

            return (new DeliveryBulkUpdatesCollection($deliveries))->response()->setStatusCode(200);
        } catch (\Throwable $e) {
            Log::error('Delivery controller error: ' . $e->getMessage());
            return response()->json('Unable to process request', 400);
        }
    }

    /**
     * @param Request $request
     * @param string $delivery_id
     * @return JsonResponse
     */
    public function cancel(Request $request, string $delivery_id): JsonResponse
    {
        try {
            $delivery = Delivery::query()->where('delivery_id', $delivery_id)->first();
            if (!$delivery) {
                return response()->json("Delivery not found", 404);
            }

            if ($request->user()->cannot('delete', $delivery)) {
                return response()->json('Permission denied', 403);
            }

            if ($delivery->last_status == DeliveryStatus::WEBHOOK_STATUSES['CANCELLED']) {
                return (new DeliveryResource($delivery))->response()->setStatusCode(200);
            }

            if (!$delivery->isEditable()) {
                return response()->json("Delivery cannot be cancelled", 400);
            }

            $delivery = $this->delivery_repository->cancel($delivery);

            return (new DeliveryResource($delivery))->response()->setStatusCode(200);
        } catch (\Throwable $e) {
            Log::error('Delivery controller error: ' . $e->getMessage());
            return response()->json('Unable to process request', 400);
        }
    }

    /**
     * Retrieve delivery object with package statuses
     *
     * @param Request $request
     * @param string $delivery_id
     * @return JsonResponse
     */
    public function get(Request $request, string $delivery_id): JsonResponse
    {
        $delivery = Delivery::query()->where('delivery_id', $delivery_id)->first();

        if (!$delivery) {
            return response()->json('Delivery not found', 404);
        }

        if ($request->user()->cannot('view', $delivery)) {
            return response()->json('Permission denied', 403);
        }

        return (new FullDeliveryResource($delivery))->response()->setStatusCode(200);
    }

    /**
     * Retrieve package object with the delivery related and its statuses
     *
     * @param Request $request
     * @param string $tracking_number
     * @return JsonResponse
     */
    public function getStatus(Request $request, string $tracking_number): JsonResponse
    {
        $package = Package::query()->where('tracking_number', $tracking_number)->first();

        if (!$package) {
            return response()->json('Package not found', 404);
        }

        $delivery = Delivery::query()->where('id', $package->delivery_id)->first();

        if (!$delivery) {
            return response()->json('Delivery not found', 404);
        }

        $package->delivery = (object) $delivery;

        $package->history = (object) $this->delivery_repository->listDeliveryUpdates($delivery->id, $package->id);

        return (new PackageStatusResource($package))->response()->setStatusCode(200);
    }

    /**
     * List deliveries
     *
     * @param ListDeliveriesRequest $request
     * @return JsonResponse
     */
    public function list(ListDeliveriesRequest $request): JsonResponse
    {
        $filters = $request->input();
        $filters['account_id'] = $request->user()->account_id;
        $filters['per_page'] = $request->input('per_page', 10);

        $items = $this->delivery_repository->listDeliveries($filters);

        return (new DeliveriesCollection($items))->response()->setStatusCode(200);
    }

    /**
     * Retrieve packages labels list
     *
     * @param Request $request
     * @param string $delivery_id
     * @return JsonResponse
     */
    public function listLabels(Request $request, string $delivery_id): JsonResponse
    {
        $delivery = Delivery::query()->where('delivery_id', $delivery_id)->first();

        if (!$delivery) {
            return response()->json('Delivery not found', 404);
        }

        if ($request->user()->cannot('view', $delivery)) {
            return response()->json('Permission denied', 403);
        }

        $items = $this->delivery_repository->getPackageLabels($delivery->id);

        return (new DeliveryLabelsCollection($items))->response()->setStatusCode(200);
    }

    /**
     * Get single label by delivery id and tracking number
     *
     * @param Request $request
     * @param string $delivery_id
     * @param string $tracking_number
     * @return JsonResponse
     */
    public function getLabel(Request $request, string $delivery_id, string $tracking_number): JsonResponse
    {
        $delivery = Delivery::query()->where('delivery_id', $delivery_id)->first();

        if (!$delivery) {
            return response()->json('Delivery not found', 404);
        }

        $package = Package::query()->where('tracking_number', $tracking_number)->first();
        if (!$package) {
            return response()->json('Package not found', 404);
        }
        if ($package->delivery_id != $delivery->id) {
            return response()->json('Package not related to delivery_id', 400);
        }

        if ($request->user()->cannot('view', $delivery)) {
            return response()->json('Permission denied', 403);
        }

        $item = $this->delivery_repository->getSinglePackageLabel($delivery->id, $tracking_number);

        return (new LabelResource($item))->response()->setStatusCode(200);
    }

    /**
     * List Proof of Deliveries available for delivery
     *
     * @param Request $request
     * @param string $delivery_id
     * @return JsonResponse
     */
    public function listPODs(Request $request, string $delivery_id): JsonResponse
    {
        $delivery = Delivery::query()->where('delivery_id', $delivery_id)->first();

        if (!$delivery) {
            return response()->json('Delivery not found', 404);
        }

        if ($request->user()->cannot('view', $delivery)) {
            return response()->json('Permission denied', 403);
        }

        $items = $this->delivery_repository->listPODs($delivery->id);

        return (new PODCollection($items))->response()->setStatusCode(200);
    }

    /**
     * List status updates for delivery and package
     *
     * @param Request $request
     * @param string $delivery_id
     * @param string $tracking_number
     * @return JsonResponse
     */
    public function listUpdates(Request $request, string $delivery_id, string $tracking_number): JsonResponse
    {
        $delivery = Delivery::query()->where('delivery_id', $delivery_id)->first();

        if (!$delivery) {
            return response()->json('Delivery not found', 404);
        }

        $package = Package::query()->where('tracking_number', $tracking_number)->first();
        if (!$package) {
            return response()->json('Package not found', 404);
        }
        if ($package->delivery_id != $delivery->id) {
            return response()->json('Package not related to delivery_id', 400);
        }

        if ($request->user()->cannot('view', $delivery)) {
            return response()->json('Permission denied', 403);
        }

        $items = $this->delivery_repository->listDeliveryUpdates($delivery->id, $package->id);

        $request->request->add(['order_number' => $package->order_number]);
        return (new DeliveryUpdatesCollection($items))->response()->setStatusCode(200);
    }

    /**
     * Compile all delivery labels and send to email
     *
     * @param Request $request
     * @param string $delivery_id
     * @return JsonResponse
     */
    public function printLabels(Request $request, string $delivery_id): JsonResponse
    {
        $delivery = Delivery::query()->where('delivery_id', $delivery_id)->first();

        if (!$delivery) {
            return response()->json('Delivery not found', 404);
        }

        if ($request->user()->cannot('view', $delivery)) {
            return response()->json('Permission denied', 403);
        }

        $labels = $this->delivery_repository->getPackageLabels($delivery->id);

        if (!count($labels)) {
            return response()->json('Delivery package labels not found', 404);
        }

        if (count($delivery->packages) != count($labels)) {
            return response()->json("Delivery doesn't have all package labels. Please try again later.", 400);
        }

        PrintLabels::dispatch($delivery, $request->user());

        return response()->json('Success', 201);
    }

    /**
     * @param Request $request
     * @param string $delivery_id
     * @return JsonResponse
     */
    public function checkIfEditable(Request $request, string $delivery_id): JsonResponse
    {
        $delivery = Delivery::query()->where('delivery_id', $delivery_id)->first();

        if (!$delivery) {
            return response()->json('Delivery not found', 404);
        }

        if ($request->user()->cannot('view', $delivery)) {
            return response()->json('Permission denied', 403);
        }

        if (!$delivery->isEditable()) {
            return response()->json("Delivery cannot be edited/cancelled", 400);
        }

        return response()->json('Success', 200);
    }
}

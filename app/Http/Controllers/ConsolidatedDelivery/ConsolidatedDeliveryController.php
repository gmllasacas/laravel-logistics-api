<?php

namespace App\Http\Controllers\ConsolidatedDelivery;

use App\Classes\DeliveryCreationService;
use App\Exceptions\CreateException;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateDeliveryRequest;
use App\Http\Resources\DeliveryResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class ConsolidatedDeliveryController extends Controller
{
    /**
     * @var DeliveryCreationService
     */
    protected $delivery_creation_service;

    /**
     * ConsolidatedDeliveryController constructor.
     * @param DeliveryCreationService $delivery_creation_service
     */
    public function __construct(DeliveryCreationService $delivery_creation_service)
    {
        $this->delivery_creation_service = $delivery_creation_service;
    }

    /**
     * @param CreateDeliveryRequest $request
     * @return JsonResponse
     */
    public function create(CreateDeliveryRequest $request): JsonResponse
    {
        try {
            $delivery = $this->delivery_creation_service->create($request, true);

            return (new DeliveryResource($delivery))->response()->setStatusCode(200);
        } catch (CreateException $e) {
            return response()->json($e->getMessage(), 400);
        } catch (\Throwable $e) {
            Log::error('Consolidated delivery error: ' . $e->getMessage());
            return response()->json('Unable to process request', 400);
        }
    }
}

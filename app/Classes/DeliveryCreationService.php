<?php

namespace App\Classes;

use App\Exceptions\CreateException;
use App\Http\Requests\CreateDeliveryRequest;
use App\Models\Delivery;
use App\Models\SpeedService;
use App\Models\Store;
use App\Repositories\AccountRepository;
use App\Repositories\DeliveryRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Shared validation and orchestration for creating point-to-point and consolidated deliveries.
 */
class DeliveryCreationService
{
    /**
     * @var DeliveryRepository
     */
    protected $delivery_repository;

    public function __construct(DeliveryRepository $delivery_repository)
    {
        $this->delivery_repository = $delivery_repository;
    }

    /**
     * Validate account settings, stores, and cut-off times, then persist the delivery.
     *
     * @param CreateDeliveryRequest $request
     * @param bool $consolidated
     * @return Delivery
     * @throws CreateException
     */
    public function create(CreateDeliveryRequest $request, bool $consolidated = false): Delivery
    {
        $user = $request->user();
        $customer = $user->account->customer;
        $speed_service = $request->input('speed_service');

        $speed_subscription = AccountRepository::getSpeedServiceSubscription(Auth::user()->account_id, $speed_service);
        if (!$speed_subscription) {
            throw new CreateException("Speed service {$speed_service} is not available for current user");
        }

        $pickup_store = $this->resolveStore($request->input('pickup.store_id'), Store::TYPE['pickup'], $customer->id, 'pickup', 'Pickup');

        $cut_off = $this->resolveCutOff($consolidated, $speed_service, $speed_subscription, $pickup_store);
        if ($cut_off && date('H:i:s') >= $cut_off) {
            throw new CreateException("You can't request delivery later than cut-off time");
        }

        $this->resolveStore($request->input('dropoff.store_id'), Store::TYPE['dropoff'], $customer->id, 'dropoff', 'Dropoff');

        $data = $request->input();
        $data['type_of_order'] = $this->resolveOrderType($customer->orderTypeSettings, $consolidated);
        $data['reattempt_count'] = $this->resolveReattemptCount($customer->enterprise_settings, $request);

        Log::debug('Delivery Create API Payload: ' . PHP_EOL . $request->getContent());

        return $this->delivery_repository->create($data);
    }

    /**
     * Validate and return a store if store_id is provided.
     *
     * @throws CreateException
     */
    protected function resolveStore(?string $store_id, string $type, int $customer_id, string $type_label, string $owner_label): ?Store
    {
        if (!$store_id) {
            return null;
        }

        $store = Store::query()
            ->where('store_id', $store_id)
            ->where('type', $type)
            ->first();

        if (!$store) {
            throw new CreateException("Store {$store_id} doesn't belong to {$type_label} locations");
        }

        if ($customer_id != $store->customer_id) {
            throw new CreateException("{$owner_label} store {$store_id} isn't available for current user");
        }

        return $store;
    }

    /**
     * Resolve the cut-off time for point-to-point vs consolidated deliveries.
     */
    protected function resolveCutOff(bool $consolidated, string $speed_service, $speed_subscription, ?Store $pickup_store): ?string
    {
        if ($consolidated) {
            return ($pickup_store && $pickup_store->cut_off)
                ? $pickup_store->cut_off
                : $speed_subscription->consolidated_cut_off;
        }

        $speed = SpeedService::query()->where('delivery_speed', $speed_service)->first();
        return ($speed && $speed->p2p_cut_off) ? $speed->p2p_cut_off : null;
    }

    /**
     * Validate and resolve the order type for the customer.
     *
     * @throws CreateException
     */
    protected function resolveOrderType($order_type_settings, bool $consolidated): string
    {
        if (!$order_type_settings) {
            throw new CreateException("Order type settings not defined for the current user");
        }

        if ($consolidated) {
            $type = data_get($order_type_settings->first(), 'type');
            if ($type == 'PP') {
                throw new CreateException("Order type {$type} isn't available for current user");
            }
            return (string) $type;
        }

        $types = data_get($order_type_settings->toArray(), '*.type');
        if (!in_array('PP', $types)) {
            throw new CreateException("Order type PP isn't available for current user");
        }

        return 'PP';
    }

    /**
     * Validate enterprise esignature and reattempt settings and return reattempt_count.
     *
     * @throws CreateException
     */
    protected function resolveReattemptCount($enterprise_settings, CreateDeliveryRequest $request): string
    {
        if (!$enterprise_settings) {
            throw new CreateException("Enterprise settings not defined for the current user");
        }

        $settings = $enterprise_settings->toArray();

        if ($request->input('esignature') == 1 && $settings['esign'] == 0) {
            throw new CreateException("E-signature isn't available for current user");
        }

        if (
            $request->input('reattempt') == 1
            && in_array(
                $request->input('speed_service'),
                [SpeedService::SPEED['SAME_DAY'], SpeedService::SPEED['NEXT_DAY']]
            )
        ) {
            $reattempt_option = strtolower($request->input('speed_service')) . '_reattempts';
            if (!data_get($settings, $reattempt_option) || $settings['no_of_reattempts'] == 0) {
                throw new CreateException("Reattempt setting isn't available for current user");
            }

            return (string) $settings['no_of_reattempts'];
        }

        return "0";
    }
}

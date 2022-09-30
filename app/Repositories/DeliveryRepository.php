<?php

namespace App\Repositories;

use App\Classes\FarEyeClient;
use App\Classes\PricingService;
use App\Exceptions\CreateException;
use App\Jobs\CreateOrder;
use App\Jobs\CustomerChargeEstimation;
use App\Models\Contact;
use App\Models\Delivery;
use App\Models\DeliveryStatus;
use App\Models\DeliveryWindow;
use App\Models\Package;
use App\Models\PackageLabel;
use App\Models\PackageStatus;
use App\Models\ProofOfDelivery;
use App\Models\SpeedService;
use App\Models\Store;
use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DeliveryRepository
{
    /**
     * Store delivery object
     *
     * @param array $data
     * @return Delivery
     * @throws CreateException
     */
    public function create(array $data): Delivery
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            if ($store_id = data_get($data, 'pickup.store_id')) {
                $store = Store::query()->where('store_id', $store_id)->first();
                $address = $store->address->replicate();
                $address->save();
            } else {
                $address = AddressRepository::create($data['pickup']['address']);
            }
            $pickup_id = $address->id;

            if ($store_id = data_get($data, 'dropoff.store_id')) {
                $store = Store::query()->where('store_id', $store_id)->first();
                $address = $store->address->replicate();
                $address->save();
            } else {
                $address = AddressRepository::create($data['dropoff']['address']);
            }
            $dropoff_id = $address->id;

            $delivery_date = data_get($data, 'delivery_date');

            if (in_array(data_get($data, 'speed_service'), [SpeedService::SPEED['EXPRESS'], SpeedService::SPEED['SAME_DAY']])) {
                $delivery_date = date('Y-m-d');
            } elseif (data_get($data, 'speed_service') == SpeedService::SPEED['NEXT_DAY']) {
                //solve EST and UTC time difference
                $today = new \DateTime();
                $today->setTimezone(new \DateTimeZone('America/New_York'));
                $today->add(new \DateInterval('P1D'));
                $delivery_date = $today->format('Y-m-d');
            }

            $delivery = new Delivery();
            $delivery->account_id = Auth::user()->account_id;
            $delivery->pickup_address_id = $pickup_id;
            $delivery->dropoff_address_id = $dropoff_id;
            $delivery->type = data_get($data, 'type_of_order');
            $delivery->pick_up_phone_number = data_get($data, 'pickup.pick_up_phone_number');
            $delivery->consignee_phone_number = data_get($data, 'dropoff.consignee_phone_number');
            $delivery->consignee_email = data_get($data, 'dropoff.consignee_email');
            $delivery->consignee_first_name = data_get($data, 'dropoff.consignee_first_name');
            $delivery->consignee_last_name = data_get($data, 'dropoff.consignee_last_name');
            $delivery->speed_service = data_get($data, 'speed_service');
            $delivery->delivery_date = $delivery_date;
            $delivery->special_instructions = data_get($data, 'special_instructions');
            //Override by enterprise setting Yes
            $delivery->ready_for_pickup = data_get(Auth::user(), 'account.customer.enterprise_settings.auto_ready_for_pickup') ? 1 : data_get($data, 'ready_for_pickup');
            $delivery->reattempt_count = data_get($data, 'reattempt_count');
            $delivery->esignature = data_get($data, 'esignature');
            $delivery->generateDeliveryId();

            if (!$delivery->delivery_date) {
                if ($delivery->speed_service == SpeedService::SPEED['NEXT_DAY']) {
                    $delivery->delivery_date = date('Y-m-d', strtotime('+1 day'));
                } else {
                    $delivery->delivery_date = date('Y-m-d');
                }
            }

            $delivery->save();

            if (data_get($data, 'delivery_windows')) {
                foreach (data_get($data, 'delivery_windows') as $delivery_window) {
                    $delivery_window['delivery_id'] = $delivery->id;

                    DeliveryWindow::create($delivery_window);
                }
            }

            if ($contacts = data_get($data, 'pickup.contacts')) {
                foreach ($contacts as $contact) {
                    $contact['delivery_id'] = $delivery->id;
                    $contact['delivery_contact_type'] = 'pickup';
                    Contact::create($contact);
                }
            }

            if ($contacts = data_get($data, 'dropoff.contacts')) {
                foreach ($contacts as $contact) {
                    $contact['delivery_id'] = $delivery->id;
                    $contact['delivery_contact_type'] = 'dropoff';
                    Contact::create($contact);
                }
            }

            foreach (data_get($data, 'packages') as $package) {
                $package['delivery_id'] = $delivery->id;

                $group = null;
                if (data_get($package, 'quantity') > 1) {
                    $group = Str::random();
                }
                $package['group'] = $group;
                for ($i = 0; $i < data_get($package, 'quantity'); $i++) {
                    PackageRepository::create($package);
                }
            }

            $farEye = new FarEyeClient();
            $farEye->validateOrder($delivery);

            if ($delivery->type != 'FX') {
                $pricing_service = new PricingService($delivery);
                $pricing_service->estimate();
            }

            CreateOrder::dispatch($farEye);

            DB::connection()->getPdo()->commit();
        } catch (\Exception $e) {
            DB::connection()->getPdo()->rollBack();

            throw new CreateException($e->getMessage());
        }

        return $delivery;
    }

    /**
     * Edit Order
     *
     * @param Delivery $delivery
     * @param array $data
     * @return Delivery
     * @throws CreateException
     */
    public function edit(Delivery $delivery, array $data): Delivery
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $delivery_date = data_get($data, 'delivery_date');

            if (in_array(data_get($data, 'speed_service'), [SpeedService::SPEED['EXPRESS'], SpeedService::SPEED['SAME_DAY']])) {
                $delivery_date = date('Y-m-d');
            } elseif (data_get($data, 'speed_service') == SpeedService::SPEED['NEXT_DAY']) {
                //solve EST and UTC time difference
                $today = new \DateTime();
                $today->setTimezone(new \DateTimeZone('America/New_York'));
                $today->add(new \DateInterval('P1D'));
                $delivery_date = $today->format('Y-m-d');
            }

            $delivery->speed_service = data_get($data, 'speed_service');
            $delivery->pick_up_phone_number = data_get($data, 'pickup.pick_up_phone_number', $delivery->pick_up_phone_number);
            $delivery->consignee_phone_number = data_get($data, 'dropoff.consignee_phone_number', $delivery->consignee_phone_number);
            $delivery->consignee_email = data_get($data, 'dropoff.consignee_email', $delivery->consignee_email);
            $delivery->consignee_first_name = data_get($data, 'dropoff.consignee_first_name', $delivery->consignee_first_name);
            $delivery->consignee_last_name = data_get($data, 'dropoff.consignee_last_name', $delivery->consignee_last_name);
            $delivery->special_instructions = data_get($data, 'special_instructions', $delivery->special_instructions);
            $delivery->delivery_date = $delivery_date;
            $delivery->ready_for_pickup = data_get($data, 'ready_for_pickup');
            $delivery->save();

            $pickup = $delivery->pickup_address;
            if ($store_id = data_get($data, 'pickup.store_id')) {
                $store = Store::query()->where('store_id', $store_id)->first();
                $address = $store->address->replicate();
                $address->save();

                $delivery->pickup_address_id = $address->id;
                $delivery->save();
            } else {
                AddressRepository::update($pickup, $data['pickup']['address']);
            }

            $dropoff = $delivery->dropoff_address;
            if ($store_id = data_get($data, 'dropoff.store_id')) {
                $store = Store::query()->where('store_id', $store_id)->first();
                $address = $store->address->replicate();
                $address->save();

                $delivery->dropoff_address_id = $address->id;
                $delivery->save();
            } else {
                AddressRepository::update($dropoff, $data['dropoff']['address']);
            }

            if (data_get($data, 'delivery_windows')) {
                foreach (data_get($data, 'delivery_windows') as $key => $delivery_window) {
                    $item = $delivery->delivery_windows[$key];
                    $item->fill($delivery_window);
                    $item->save();
                }
            }

            $delivery->refresh();
            $farEye = new FarEyeClient();
            $farEye->updateOrder($delivery);

            $pricing_service = new PricingService($delivery);
            $pricing_service->estimate();

            DB::connection()->getPdo()->commit();
        } catch (\Exception $e) {
            DB::connection()->getPdo()->rollBack();

            throw new CreateException($e->getMessage());
        }

        return $delivery;
    }

    /**
     * Bulk Edit Order
     *
     * @param array $deliveries
     * @param string $field
     * @return Collection
     * @throws CreateException
     */
    public function bulkEdit(array $delivery_ids, string $field)
    {
        try {
            DB::connection()->getPdo()->beginTransaction();
            $deliveries = collect();

            foreach ($delivery_ids as $delivery_id) {
                $delivery = Delivery::query()->where('delivery_id', $delivery_id)->first();

                if ($field == 'ready_for_pickup') {
                    $delivery->ready_for_pickup = 1;
                }
                $delivery->save();
                $delivery->refresh();
                $deliveries->push($delivery);

                $farEye = new FarEyeClient();
                $farEye->updateOrder($delivery);
            }

            DB::connection()->getPdo()->commit();

            return $deliveries;
        } catch (\Exception $e) {
            DB::connection()->getPdo()->rollBack();
            dd($e);
            throw new CreateException($e->getMessage());
        }

        return $delivery;
    }

    /**
     * Cancel order
     *
     * @param Delivery $delivery
     * @return Delivery
     * @throws CreateException
     */
    public function cancel(Delivery $delivery): Delivery
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $farEye = new FarEyeClient();
            $farEye->cancelOrder($delivery);

            DB::connection()->getPdo()->commit();
        } catch (\Exception $e) {
            DB::connection()->getPdo()->rollBack();

            throw new CreateException($e->getMessage());
        }

        return $delivery;
    }

    /**
     * Get list of last statuses for each package in delivery
     *
     * @param string $delivery_id
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getPackageLastStatuses(string $delivery_id)
    {
        $query = PackageStatus::query()
            ->select('package_statuses.*')
            ->leftJoin('package_statuses as ps', function ($join) {
                $join->on('ps.package_id', '=', 'package_statuses.package_id')
                    ->on('ps.delivery_status_received_at', '>', 'package_statuses.delivery_status_received_at');
            })
            ->leftJoin('packages as p', 'p.id', '=', 'package_statuses.package_id')
            ->where('p.delivery_id', $delivery_id)
            ->whereNull('ps.id')
            ->groupBy('package_statuses.package_id')
            ->orderBy('package_statuses.last_updated_at', 'DESC')
            ->limit(100)
            ->get();

        $tmp = [];
        foreach ($query as $item) {
            $tmp[] = $item;
        }

        return $tmp;
    }

    /**
     * Get list of delivery package labels
     *
     * @param string $delivery_id
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getPackageLabels(string $delivery_id)
    {
        $query = PackageLabel::query()
            ->leftJoin('packages as p', 'p.id', '=', 'package_labels.package_id')
            ->where('p.delivery_id', $delivery_id)
            ->whereNotNull('package_labels.label_url')
            ->where('package_labels.label_url', '<>', '')
            ->groupBy('package_labels.package_id')
            ->get();

        return $query;
    }

    /**
     * Get single package label by delivery id and tracking number
     *
     * @param string $delivery_id
     * @param string $tracking_number
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|object|null
     */
    public function getSinglePackageLabel(string $delivery_id, string $tracking_number)
    {
        $query = PackageLabel::query()
            ->leftJoin('packages as p', 'p.id', '=', 'package_labels.package_id')
            ->where('p.delivery_id', $delivery_id)
            ->where('p.tracking_number', $tracking_number)
            ->groupBy('package_labels.id')
            ->first();

        return $query;
    }

    /**
     * Get list of PODs available for delivery
     *
     * @param string $delivery_id
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function listPODs(string $delivery_id)
    {
        $query = ProofOfDelivery::query()
            ->where('delivery_id', $delivery_id)
            ->orderBy('created_at', 'DESC')
            ->get();

        return $query;
    }

    /**
     * Get list of Deliveries with all filters
     *
     * @param array $filters
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function listDeliveries(array $filters)
    {
        $query = Delivery::query()
            ->select('deliveries.*')
            ->where('account_id', $filters['account_id']);

        if ($search = data_get($filters, 'search')) {
            $query->leftJoin('packages as p', 'p.delivery_id', '=', 'deliveries.id')
                ->leftJoin('addresses as pa', 'pa.id', '=', 'deliveries.pickup_address_id')
                ->leftJoin('addresses as da', 'da.id', '=', 'deliveries.dropoff_address_id')
                ->groupBy('deliveries.id');
            $query->where(function ($q) use ($search) {
                $q->orWhere('deliveries.delivery_id', 'LIKE', "%{$search}%")
                    ->orWhere('p.order_number', 'LIKE', "%{$search}%")
                    ->orWhere('p.tracking_number', 'LIKE', "%{$search}%")
                    ->orWhere('pa.line1', 'LIKE', "%{$search}%")
                    ->orWhere('pa.line2', 'LIKE', "%{$search}%")
                    ->orWhere('da.line1', 'LIKE', "%{$search}%")
                    ->orWhere('da.line2', 'LIKE', "%{$search}%");
            });
        }

        if ($status = data_get($filters, 'status')) {
            $query->where('deliveries.last_status', $status);
        }

        if (data_get($filters, 'ready_for_pickup') !== null) {
            $query->where('deliveries.ready_for_pickup', data_get($filters, 'ready_for_pickup'));
        }

        if ($created_at_from = data_get($filters, 'created_at_from')) {
            $created_at_to = data_get($filters, 'created_at_to');
            $query->where('deliveries.created_at', '>=', $created_at_from . ' 00:00:00')
                ->where('deliveries.created_at', '<=', $created_at_to . ' 23:59:59');
        }

        if ($delivery_date_from = data_get($filters, 'delivery_date_from')) {
            $delivery_date_to = data_get($filters, 'delivery_date_to');
            $query->where('deliveries.delivery_date', '>=', $delivery_date_from . ' 00:00:00')
                ->where('deliveries.delivery_date', '<=', $delivery_date_to . ' 23:59:59');
        }

        if (data_get($filters, 'sort_by')) {
            $query->orderBy('deliveries.' . $filters['sort_by'], $filters['sort_order']);
        }

        return $query->paginate(data_get($filters, 'per_page'));
    }

    public function listDeliveryUpdates(string $delivery_id, int $package_id)
    {
        $delivery_statuses = [
            DeliveryStatus::WEBHOOK_STATUSES['DELIVERY_SUCCESS'],
            DeliveryStatus::WEBHOOK_STATUSES['PICKUP_SUCCESS'],
            DeliveryStatus::WEBHOOK_STATUSES['ARRIVED_AT_PICKUP'],
            DeliveryStatus::WEBHOOK_STATUSES['OUT_FOR_PICKUP'],
            DeliveryStatus::WEBHOOK_STATUSES['ORDER_ASSIGNED_TO_DRIVER'],
            DeliveryStatus::WEBHOOK_STATUSES['ORDER_CONFIRMED'],
            DeliveryStatus::WEBHOOK_STATUSES['PARTIAL_PICKUP'],
            DeliveryStatus::WEBHOOK_STATUSES['PARTIAL_DELIVERY'],
            DeliveryStatus::WEBHOOK_STATUSES['OUT_FOR_DELIVERY'],
            DeliveryStatus::WEBHOOK_STATUSES['UNDELIVERED'],
        ];

        $query = DeliveryStatus::query()
            ->select(['delivery_statuses.status_code as status', 'delivery_statuses.status as status_ui', 'delivery_statuses.status_received_at as date', DB::raw('GROUP_CONCAT(pod.url SEPARATOR ",") as pod')])
            ->leftJoin('proof_of_deliveries as pod', function ($join) {
                $join->on('pod.delivery_id', '=', 'delivery_statuses.delivery_id')
                    ->on('pod.delivery_status_code', '=', 'delivery_statuses.status_code');
            })
            ->whereIn('delivery_statuses.status_code', $delivery_statuses)
            ->where('delivery_statuses.delivery_id', $delivery_id)
            ->groupBy('delivery_statuses.id');


        $items = $query->orderBy(DB::raw('date'), 'DESC')->get();

        return $items;
    }
}

<?php

namespace App\Classes;

use App\Exceptions\CreateException;
use App\Models\Delivery;
use App\Models\Package;
use App\Models\SpeedService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Class FarEyeClient
 * @package App\Classes
 */
class FarEyeClient
{
    /**
     * Validated data array
     *
     * @var
     */
    private $validated_data;

    /**
     * Map delivery to FarEye
     *
     * @param Delivery $delivery
     * @param string $type_of_action
     * @return array
     */
    public function mapDelivery(Delivery $delivery, string $type_of_action = 'Create'): array
    {
        $typeMap = $this->typeOrderMap($delivery->type);
        $datetimes = $this->timeTransformation($delivery);

        //echo 'Speed service: '.$delivery->speed_service . PHP_EOL;
        //echo 'Current time: '.date('Y-m-d H:i:s') . PHP_EOL;
        //echo 'Store open hour start: '.$delivery->pickup_address->store->open_hours->start_time . PHP_EOL;
        //echo 'Store open hour end: '.$delivery->pickup_address->store->open_hours->end_time . PHP_EOL;
        //echo 'Delivery window start: '.$delivery->delivery_windows[0]->start_datetime . PHP_EOL;
        //echo 'Delivery window end: '.$delivery->delivery_windows[0]->end_datetime . PHP_EOL;
        //echo 'Origin/Return start time: '.$datetimes['origin_start_time'] . PHP_EOL;
        //echo 'Origin/Return end time: '.$datetimes['origin_end_time'] . PHP_EOL;
        //echo 'Destination start time: '.$datetimes['destination_start_time'] . PHP_EOL;
        //echo 'Destination end time: '.$datetimes['destination_end_time'] . PHP_EOL;
        //echo 'createddatetime attribute: '.date('Y-m-d H:i:s');
        //die();

        $data = [
            [
                'referenceNumber' => $delivery->packages[0]->order_number,
                'type_of_action' => $type_of_action,
                'processDefinitionCode' => 'order_booking',
                'processData' => [
                    'service_type' => 'Forward',
                    'order_number' => $delivery->delivery_id,
                    'type_of_order' => $typeMap['fe_type'],
                    'type_of_service' => SpeedService::farEyeMapping($delivery->speed_service),
                    'ready_for_pickup' => $delivery->ready_for_pickup ? 'Yes' : 'No',
                    //'invoice_value' => '',
                    'origin_code' => isset($delivery->pickup_address->store->store_id) ? $delivery->pickup_address->store->store_id : '',
                    'origin_name' => $delivery->pickup_address->name,
                    'origin_address_line1' => $delivery->pickup_address->line1,
                    'origin_address_line2' => $delivery->pickup_address->line2,
                    'origin_landmark' => $delivery->pickup_address->landmark,
                    'origin_city' => $delivery->pickup_address->city,
                    'origin_province_state' => $delivery->pickup_address->province_state->name,
                    'origin_location' => $delivery->pickup_address->location,
                    'origin_postal_code' => $delivery->pickup_address->postal_code,
                    'origin_contact_number' => $delivery->pick_up_phone_number,
                    'origin_preferred_start_time' => $datetimes['origin_start_time'],
                    'origin_preferred_end_time' => $datetimes['origin_end_time'],
                    'return_code' => isset($delivery->pickup_address->store->store_id) ? $delivery->pickup_address->store->store_id : '',
                    'return_name' => $delivery->pickup_address->name,
                    'return_address_line1' => $delivery->pickup_address->line1,
                    'return_address_line2' => $delivery->pickup_address->line2,
                    'return_landmark' => $delivery->pickup_address->landmark,
                    'return_city' => $delivery->pickup_address->city,
                    'return_province_state' => $delivery->pickup_address->province_state->name,
                    'return_postal_code' => $delivery->pickup_address->postal_code,
                    'return_preferred_start_time' => $datetimes['origin_start_time'],
                    'return_preferred_end_time' => $datetimes['origin_end_time'],
                    'return_contact_number' => $delivery->pick_up_phone_number,
                    'destination_code' => isset($delivery->dropoff_address->store->store_id) ? $delivery->dropoff_address->store->store_id : '',
                    'destination_name' => $delivery->dropoff_address->name,
                    'destination_address_line1' => $delivery->dropoff_address->line1,
                    'destination_address_line2' => $delivery->dropoff_address->line2,
                    'destination_landmark' => $delivery->dropoff_address->landmark,
                    'destination_city' => $delivery->dropoff_address->city,
                    'destination_province_state' => $delivery->dropoff_address->province_state->name,
                    'destination_postal_code' => $delivery->dropoff_address->postal_code,
                    'destination_contact_number' => $delivery->consignee_phone_number,
                    'destination_unit_number' => $delivery->dropoff_address->unit_number,
                    'destination_location' => $delivery->dropoff_address->location,
                    'destination_buzzer_code' => $delivery->dropoff_address->buzzer_code,
                    'destination_preferred_start_time' => $datetimes['destination_start_time'],
                    'destination_preferred_end_time' => $datetimes['destination_end_time'],
                    'customer_email' => $delivery->consignee_email,
                    'special_delivery_instructions' => $delivery->special_instructions,
                    'origin_wait_time' => '30 mins',
                    'createddatetime' => date('Y-m-d H:i:s'),
                    'reattempt_count' => $delivery->reattempt_count,
                    'pod_signature_required' => ($delivery->esignature ? 'True' : 'False'),
                    'order_unloading_time' => '1',
                    'package_unloading_time' => '1',
                ]
            ]
        ];

        if (!is_null($typeMap['fe_dropoff'])) {
            $data[0]['processData']['dropoff'] = $typeMap['fe_dropoff'];
        }

        foreach ($delivery->packages as $package) {
            $data[0]['processData']['item_array'][] = [
                'item_reference_number' => $package->tracking_number,
                'item_name' => $package->name,
                'item_code' => '',
                'item_length' => $package->dimension_uoms == Package::DIMENSION['CM'] ? (string)round($package->length * 0.3937) : $package->length,
                'item_width' => $package->dimension_uoms == Package::DIMENSION['CM'] ? (string)round($package->width * 0.3937) : $package->width,
                'item_height' => $package->dimension_uoms == Package::DIMENSION['CM'] ? (string)round($package->height * 0.3937) : $package->height,
                'item_weight' => $package->weight_uom == Package::WEIGHT['KG'] ? (string)round($package->weight * 2.205, 2) : $package->weight,
                'item_value' => (string)round($package->value),
                'item_special_instructions' => ''
            ];
        }

        return $data;
    }

    /**
     * Time transformation rules
     *
     * @param Delivery $delivery
     * @return array
     */
    protected function timeTransformation(Delivery $delivery): array
    {
        $offset = config('app.fareye_time_offset', 1);
        $operational_start = config('app.operational_start_time', 11);
        $operational_end = config('app.operational_end_time', 23);

        //solve EST and UTC time difference
        $today = new \DateTime();
        $today->setTimezone(new \DateTimeZone('America/New_York'));
        $today = $today->format('Y-m-d');

        $origin_end_time = null;
        if ($delivery->speed_service == SpeedService::SPEED['NEXT_DAY']) {
            //Default to marketing start/end time
            $origin_start_time = date("Y-m-d {$operational_start}:00:00", strtotime("+1 day", strtotime($today)));
            $origin_end_time = date("Y-m-d {$operational_end}:00:00", strtotime("+1 day", strtotime($today)));
        } elseif ($delivery->speed_service == SpeedService::SPEED['SCHEDULED']) {
            //Default to marketing start/end time
            $origin_start_time = date("Y-m-d {$operational_start}:00:00", strtotime($delivery->delivery_date));
            $origin_end_time = date("Y-m-d {$operational_end}:00:00", strtotime($delivery->delivery_date));
        } elseif ($delivery->speed_service == SpeedService::SPEED['SAME_DAY']) {
            //Default to marketing start/end time
            $origin_start_time = date("Y-m-d {$operational_start}:00:00") >
                date('Y-m-d H:i:s') ?
                date("Y-m-d {$operational_start}:00:00") :
                date('Y-m-d H:i:s');
            $origin_end_time = date("Y-m-d {$operational_end}:00:00");
        } else {
            $origin_start_time = date('Y-m-d H:i:s');
        }

        if ($delivery->pickup_address->store) {
            $day_of_week = date('D', strtotime($origin_start_time));
            $open_hours = $delivery->pickup_address->store->open_hours()->where('day_of_week', $day_of_week)->first();

            $store_start_time = $open_hours->pickup_start ? $open_hours->pickup_start : $open_hours->start_time;
            $store_end_time = $open_hours->pickup_end ? $open_hours->pickup_end : $open_hours->end_time;

            if ($delivery->speed_service == SpeedService::SPEED['NEXT_DAY']) {
                //Next Day Store Open hours
                $origin_start_time = $origin_start_time > date('Y-m-d ' . $store_start_time, strtotime('+1 day', strtotime($today)))
                    ? $origin_start_time : date('Y-m-d ' . $store_start_time, strtotime('+1 day', strtotime($today)));
                $origin_end_time = $origin_end_time < date('Y-m-d ' . $store_end_time, strtotime('+1 day', strtotime($today)))
                    ? $origin_end_time : date('Y-m-d ' . $store_end_time, strtotime('+1 day', strtotime($today)));
            } elseif ($delivery->speed_service == SpeedService::SPEED['SCHEDULED']) {
                //Store open hour or business day start
                $origin_start_time = date('Y-m-d ' . $store_start_time, strtotime($delivery->delivery_date)) > $origin_start_time
                    ? date('Y-m-d ' . $store_start_time, strtotime($delivery->delivery_date)) : $origin_start_time;

                //Store open hour or business day end
                $origin_end_time = date('Y-m-d ' . $store_end_time, strtotime($delivery->delivery_date)) < date('Y-m-d 23:00:00', strtotime($delivery->delivery_date))
                    ? date('Y-m-d ' . $store_end_time, strtotime($delivery->delivery_date)) : date('Y-m-d 23:00:00', strtotime($delivery->delivery_date));
            } else {
                //Store open hour today or current datetime + 5mins
                $origin_start_time = date('Y-m-d ' . $store_start_time) > $origin_start_time
                    ? date('Y-m-d ' . $store_start_time) : $origin_start_time;

                if ($delivery->speed_service == SpeedService::SPEED['SAME_DAY']) {
                    $origin_end_time = date('Y-m-d ' . $store_end_time) < $origin_end_time
                        ? date('Y-m-d ' . $store_end_time) : $origin_end_time;
                }
            }
        }

        if (!$origin_end_time) {
            //origin start time plus time offset (by default 1 hour)
            $origin_end_time = date('Y-m-d H:i:s', strtotime("+{$offset} hours", strtotime($origin_start_time)));
        }

        if ($delivery->speed_service == SpeedService::SPEED['NEXT_DAY']) {
            $destination_start_time = $origin_start_time;
            $destination_end_time = date("Y-m-d {$operational_end}:00:00", strtotime("+1 day", strtotime($today)));
        } elseif ($delivery->speed_service == SpeedService::SPEED['SCHEDULED'] || $delivery->speed_service == SpeedService::SPEED['SAME_DAY']) {
            $destination_start_time = $origin_start_time;
        } else {
            //delivery start time window or origin end time plus time offset
            $destination_start_time = strtotime($delivery->delivery_windows[0]->start_datetime) > strtotime("+{$offset} hours", strtotime($origin_end_time))
                ? date('Y-m-d H:i:s', strtotime($delivery->delivery_windows[0]->start_datetime))
                : date('Y-m-d H:i:s', strtotime("+{$offset} hours", strtotime($origin_end_time)));
        }

        if ($delivery->speed_service == SpeedService::SPEED['NEXT_DAY']) {
            $end_time = date("Y-m-d {$operational_end}:00:00", strtotime('+1 day', strtotime($today)));

            $destination_end_time = $end_time;
        } elseif ($delivery->speed_service == SpeedService::SPEED['SCHEDULED']) {
            $destination_end_time = date("Y-m-d {$operational_end}:00:00", strtotime($delivery->delivery_date));
        } elseif ($delivery->speed_service == SpeedService::SPEED['SAME_DAY']) {
            $destination_end_time = date("Y-m-d {$operational_end}:00:00");
        } else {
            //delivery end time window or delivery start time plus time offset
            $destination_end_time = isset($delivery->delivery_windows[0]->end_datetime) && strtotime($delivery->delivery_windows[0]->end_datetime) > strtotime("+{$offset} hours", strtotime($destination_start_time))
                ? date('Y-m-d H:i:s', strtotime($delivery->delivery_windows[0]->end_datetime))
                : date('Y-m-d H:i:s', strtotime("+{$offset} hours", strtotime($destination_start_time)));
        }

        if ($delivery->dropoff_address->store) {
            $day_of_week = date('D', strtotime($destination_end_time));
            $open_hours = $delivery->dropoff_address->store->open_hours()->where('day_of_week', $day_of_week)->first();

            if ($delivery->speed_service == SpeedService::SPEED['NEXT_DAY']) {
                $destination_end_time = $destination_end_time < date('Y-m-d ' . $open_hours->end_time, strtotime('+1 day', strtotime($today)))
                    ? $destination_end_time : date('Y-m-d ' . $open_hours->end_time, strtotime('+1 day', strtotime($today)));
            } elseif ($delivery->speed_service == SpeedService::SPEED['SCHEDULED']) {
                $destination_end_time = $destination_end_time < date('Y-m-d ' . $open_hours->end_time, strtotime($delivery->delivery_date))
                    ? $destination_end_time : date('Y-m-d ' . $open_hours->end_time, strtotime($delivery->delivery_date));
            } elseif ($delivery->speed_service == SpeedService::SPEED['SAME_DAY']) {
                $destination_end_time = $destination_end_time < date('Y-m-d ' . $open_hours->end_time)
                    ? $destination_end_time : date('Y-m-d ' . $open_hours->end_time);
            }
        }

        return [
            'origin_start_time' => $origin_start_time,
            'origin_end_time' => $origin_end_time,
            'destination_start_time' => $destination_start_time,
            'destination_end_time' => $destination_end_time,
        ];
    }

    /**
     * @param Delivery $delivery
     * @throws CreateException
     */
    public function validateOrder(Delivery $delivery)
    {
        $data = $this->mapDelivery($delivery);

        $response = Http::withToken(config('app.fareye_bearer'))
            ->withHeaders(['Accept' => 'application/json'])
            ->post(
                config('app.fareye_url') . '/order-validation',
                $data
            );

        $body = json_decode($response->body(), true);

        Log::debug('Order Validation FarEye payload: ' . PHP_EOL . json_encode($data));

        if (data_get($body, 'responseList.0.status') != 'success') {
            Log::debug('Order Validation FarEye FAILED response: ' . PHP_EOL . $response->body());

            $reason = $this->errorsMap(data_get($body, 'responseList.0.failCode'));
            $reason = $reason ? $reason : data_get($body, 'responseList.0.failReason');
            $error = data_get($body, 'failreason') ? data_get($body, 'failreason') : $reason;
            throw new CreateException($error);
        }

        $this->validated_data = $data;

        Log::debug('Order Validation FarEye SUCCESS response: ' . PHP_EOL . $response->body());
    }

    /**
     * @throws CreateException
     */
    public function createOrder(): void
    {
        $data = $this->validated_data;

        $response = Http::withToken(config('app.fareye_bearer'))
            ->withHeaders(['Accept' => 'application/json'])
            ->post(
                config('app.fareye_url') . '/orders',
                $data
            );

        $body = json_decode($response->body(), true);

        Log::debug('Create order FarEye payload: ' . PHP_EOL . json_encode($data));

        if (data_get($body, 'responseList.0.status') != 'success') {
            Log::debug('Create order FarEye FAILED response: ' . PHP_EOL . $response->body());
        } else {
            Log::debug('Create order FarEye SUCCESS response: ' . PHP_EOL . $response->body());
        }
    }

    /**
     * @param Delivery $delivery
     * @throws CreateException
     */
    public function updateOrder(Delivery $delivery): void
    {
        $data = $this->mapDelivery($delivery, 'Update');

        $response = Http::withToken(config('app.fareye_bearer'))
            ->withHeaders(['Accept' => 'application/json'])
            ->post(
                config('app.fareye_url') . '/orders',
                $data
            );

        $body = json_decode($response->body(), true);

        Log::debug('Update order FarEye payload: ' . PHP_EOL . json_encode($data));

        if (data_get($body, 'responseList')) {
            Log::debug('Update order FarEye FAILED response: ' . PHP_EOL . $response->body());

            $reason = $this->errorsMap(data_get($body, 'responseList.0.failCode'));
            $error = data_get($body, 'responseList.0.failReason', $reason);
            throw new CreateException($error);
        }

        Log::debug('Update order FarEye SUCCESS response: ' . PHP_EOL . $response->body());
    }

    /**
     * @param Delivery $delivery
     * @throws CreateException
     */
    public function cancelOrder(Delivery $delivery): void
    {
        $data = [
            'order_number' => $delivery->delivery_id,
            'reason' => 'Not Required Anymore',
        ];

        $response = Http::withToken(config('app.fareye_bearer'))
            ->withHeaders(['Accept' => 'application/json'])
            ->post(
                config('app.fareye_url') . '/cancel-order',
                $data
            );

        $body = json_decode($response->body(), true);

        Log::debug('Cancel order FarEye payload: ' . PHP_EOL . json_encode($data));

        if (!data_get($body, 'successList')) {
            Log::debug('Cancel order FarEye FAILED response: ' . PHP_EOL . $response->body());

            $reason = $this->errorsMap(data_get($body, 'failureList.0.failCode'));
            $error = data_get($body, 'failureList.0.failReason', $reason);
            throw new CreateException($error);
        }

        Log::debug('Cancel order FarEye SUCCESS response: ' . PHP_EOL . $response->body());
    }

    /**
     * Mapping errors code to user friendly messages
     *
     * @param string $code
     * @return
     */
    private function errorsMap(string $code = null)
    {
        $errors = [
            'TOPC' => 'Invalid order type. Check your contact details for available products and services',
            'TOSE' => 'Invalid service level. The service level has to be any of Express, Same Day, Next Day, or Scheduled',
            'OLFR' => 'The order cannot be updated or cancelled: order locked for routing',
            'OPCE' => 'Pick up postal code not allowed for customer’s FSA',
            'DPCE' => 'Drop off postal code not allowed for customer’s FSA',
            'TWGE' => 'Total weight of packages cannot be greater than 1000 lbs',
            'ODSE' => 'Pick up and drop off postal codes must belong to same city marketplace',
            'AATD' => 'The order cannot be updated or cancelled: order assigned to driver',
            'OCIR' => 'Pickup Store ID is mandatory.',
            'RPCE' => 'Return postal code not allowed for customer’s FSA',
            'RPFE' => 'Internal system error.',
            'OCDE' => 'Pickup Store ID not allowed for customer’s FSA',
            'DMDE' => 'Default Master must have the entry of CX-Cross Dock Code for identifying the cross-dock service timings for FM delivery & LM Pickup.',
            'NMDE' => 'Network Master must have the entry of OriginPostalCode_DestinationPostalCode for identifying the cross-dock that will service both the FSAs.',
        ];

        return data_get($errors, $code);
    }

    /**
     * Mapping of the types of orders
     *
     * @param string $code
     * @return array
     */
    private function typeOrderMap(string $type = null): array
    {
        $configuration = [
            'PP' => [
                'type' => 'PointToPoint',
            ],
            'LM' => [
                'type' => 'cross_dock_consolidated',
                'dropoff' => 'Yes',
            ],
            'CD' => [
                'type' => 'cross_dock_consolidated',
                'dropoff' => 'No',
            ],
            'FX' => [
                'type' => 'Fedex',
                'dropoff' => 'Yes',
            ],
            'CC' => [
                'type' => 'customer_consolidated',
                'dropoff' => 'Yes',
            ]
        ];

        return [
            'fe_type' => data_get($configuration, $type . '.type'),
            'fe_dropoff' => data_get($configuration, $type . '.dropoff'),
        ];
    }
}

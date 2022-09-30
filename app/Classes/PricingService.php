<?php


namespace App\Classes;


use App\Models\Address;
use App\Models\CustomerCharge;
use App\Models\Delivery;
use App\Models\DeliveryPrice;
use App\Models\DeliveryStatus;
use App\Models\FSADriverPay;
use App\Models\Package;
use App\Models\PackageStatus;
use App\Models\SpeedService;
use App\Repositories\PackageRepository;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Class PricingService
 * @package App\Classes
 */
class PricingService
{
    /**
     * @var Delivery
     */
    private $delivery;

    /**
     * PricingService constructor.
     * @param Delivery $delivery
     */
    public function __construct(Delivery $delivery)
    {
        $this->delivery = $delivery;
    }

    /**
     * Estimating Customer Charge and calculate all necessary data to do this
     */
    public function estimate(): void
    {
        $this->getDistance();

        $this->calculateSize();

        $this->getCustomerChargeEstimate();
    }

    /**
     * Calculate distance for delivery
     */
    private function getDistance(): void
    {
        $start_lat = null;
        $start_lng = null;
        $end_lat = null;
        $end_lng = null;
        $place_ids = [];

        $pickup = $this->delivery->pickup_address;
        $dropoff = $this->delivery->dropoff_address;
        $address1 = trim($pickup->line1.' '.$pickup->city.' '.$pickup->province_state->code);
        $address2 = trim($dropoff->line1.' '.$dropoff->city.' '.$dropoff->province_state->code);

        $responses = Http::pool(fn (Pool $pool) => [
            $pool->get(config('app.google_geocode_api'), ['address' => $address1, 'key' => config('app.google_maps_key')]),
            $pool->get(config('app.google_geocode_api'), ['address' => $address2, 'key' => config('app.google_maps_key')])
        ]);

        foreach ($responses as $i => $response) {
            $body = json_decode($response->body(), true);

            Log::debug('Distance Estimation Google Geocode response: ' . PHP_EOL . $response->body());

            if (data_get($body, 'results.0.place_id')) {
                $place_ids[] = data_get($body, 'results.0.place_id');
            } else {
                Log::debug('Distance Estimation Google Fail: ' . PHP_EOL . data_get($body, 'error_message'));

                throw new \Exception('We could not estimate your delivery distance, please check the address and try again. If the distance is less than 1 mile/km please contact our support team to complete the order.');
            }
        }

        if (count($place_ids) == 2) {
            $payload = [
                'origins' => 'place_id:' . $place_ids[0],
                'destinations' => 'place_id:' . $place_ids[1],
                'units' => 'imperial',
                'key' => config('app.google_maps_key')
            ];
            $log_payload = $payload;
            unset($log_payload['key']);
            Log::debug('Distance Estimation Google Distancematrix payload: ' . PHP_EOL . json_encode($log_payload));

            $response = Http::get(config('app.google_distancematrix_api'), $payload);

            $body = json_decode($response->body(), true);

            Log::debug('Distance Estimation Google Distancematrix response: ' . PHP_EOL . $response->body());

            if ($distance = data_get($body, 'rows.0.elements.0.distance.value')) {
                $this->delivery->distance = $distance;
                $this->delivery->save();
            } else {
                Log::debug('Distance Estimation Google Fail: ' . PHP_EOL . data_get($body, 'error_message'));

                throw new \Exception('We could not estimate your delivery distance, please check the address and try again. If the distance is less than 1 mile/km please contact our support team to complete the order.');
            }
        }
    }

    /**
     * Calculating size for all packages
     */
    private function calculateSize(): void
    {
        foreach ($this->delivery->packages as $package) {
            $weight = $package->weight_uom == Package::WEIGHT['KG'] ? (string)round($package->weight * 2.205, 2) : $package->weight;
            $length = $package->dimension_uoms == Package::DIMENSION['CM'] ? (string)round($package->length * 0.3937) : $package->length;
            $width = $package->dimension_uoms == Package::DIMENSION['CM'] ? (string)round($package->width * 0.3937) : $package->width;
            $height = $package->dimension_uoms == Package::DIMENSION['CM'] ? (string)round($package->height * 0.3937) : $package->height;

            $package->size = self::getSize($weight, $length, $width, $height);
            $package->save();
        }
    }

    /**
     * Getting customer's charge estimation
     */
    private function getCustomerChargeEstimate(): void
    {
        foreach ($this->delivery->packages as $package) {
            $data = [
                'servicelevel' => strtolower(SpeedService::farEyeMapping($this->delivery->speed_service)),
                'country' => strtolower($this->delivery->pickup_address->country->name),
                'distance' => $this->delivery->distance,
                'size' => $package->size,
                'customercode' => strtolower($this->delivery->account->customer->code),
                'esign' => (boolean) $this->delivery->esignature,
                'packagecount' => 1
            ];

            Log::debug('Pricing Service Customer Charge Estimate payload: ' . PHP_EOL . json_encode($data));
            $response = Http::post(config('app.pricing_service_url').'/api/pricing/customerprice', $data);

            Log::debug('Pricing Service Customer Charge Estimate response: ' . PHP_EOL . $response->body());

            if ($response->status() == 200) {
                try {
                    $body = json_decode($response->body(), true);
                    if ($body['inputandoutput'] === []) {
                        throw new \Exception('We could not calculate a price based on your package details, please try again or contact support.');
                    } else {
                        $estimate = CustomerCharge::firstOrNew(['package_id' => $package->id]);
                        $estimate->base_cost = data_get($body, 'inputandoutput.basecost');
                        $estimate->order_base_cost = data_get($body, 'inputandoutput.orderbasecost');
                        $estimate->margin = data_get($body, 'inputandoutput.margin');
                        $estimate->base_volume_discount = data_get($body, 'inputandoutput.basevolumedensity');
                        $estimate->fuel_sub_charge = data_get($body, 'inputandoutput.fuelsubcharge');
                        $estimate->carbon_sub_charge = data_get($body, 'inputandoutput.carbonsubcharge');
                        $estimate->total_base_price = data_get($body, 'inputandoutput.totalbaseprice');
                        $estimate->delivery_option_price = data_get($body, 'inputandoutput.deliveryoptionprice');
                        $estimate->charge_status = CustomerCharge::CHARGE_STATUS['Estimated'];
                        $estimate->json_data = $response->body();
                        $estimate->save();
                    }

                } catch (\Throwable $e) {
                    Log::debug('Customer Charge Estimate Service FAIL: ' . PHP_EOL . $e->getMessage());

                    throw new \Exception('We could not calculate a price based on your package details, please try again or contact support.');
                }
            } else {
                Log::debug('Customer Charge Estimate Service FAIL: ' . PHP_EOL . $response->body());

                throw new \Exception('We could not calculate a price based on your package details, please try again or contact support.');
            }
        }
    }

    /**
     * Function to get size from size matrix
     *
     * @param float $weight
     * @param float $length
     * @param float $width
     * @param float $height
     * @return string
     */
    public static function getSize(float $weight, float $length, float $width, float $height): string
    {
        $size_matrix = [
            'small' => [
                'weight' => 5,
                'length' => 12,
                'width' => 12,
                'height' => 12
            ],
            'medium' => [
                'weight' => 30,
                'length' => 18,
                'width' => 18,
                'height' => 18
            ],
            'large' => [
                'weight' => 50,
                'length' => 24,
                'width' => 24,
                'height' => 24
            ],
            'extra_large' => [
                'weight' => 150,
                'length' => 48,
                'width' => 48,
                'height' => 72
            ],
            'skid' => [
                'weight' => 2000,
                'length' => 48,
                'width' => 48,
                'height' => 48
            ],
            'special' => [
                'weight' => 2000,
                'length' => 48,
                'width' => 48,
                'height' => 90
            ]
        ];

        foreach ($size_matrix as $size => $matrix) {
            if ($matrix['weight'] >= $weight && $matrix['length'] >= $length && $matrix['width'] >= $width && $matrix['height'] >= $height) {
                return $size;
            }
        }

        //If doesn't fit anything
        throw new \Exception('That package size does not exist, please choose an existing size in system.');
    }

    /**
     * Get Driver pay by FSA
     *
     * @param FSADriverPay $pay
     */
    public function getDriverPayByFsa(FSADriverPay $pay): void
    {
        $data = [
            'market' => $pay->driver_pay_input->market,
            'vehicletype' => $pay->driver_pay_input->vehicle_type,
            'noofpackages' => $pay->no_of_packages,
            'fsa' => $pay->fsa,
            'statuscode' => $pay->status
        ];

        Log::debug('Pricing Service Driver Pay by FSA payload: ' . PHP_EOL . json_encode($data));

        $response = Http::post(config('app.pricing_service_url').'/api/pricing/driverpaybyfsa', $data);

        Log::debug('Pricing Service Driver Pay by FSA response: ' . PHP_EOL . $response->body());
        if ($response->status() == 200) {
            try {
                $body = json_decode($response->body(), true);
                $pay->fsaprice = data_get($body, 'fsaPrice', 0);
                $pay->total_pay = data_get($body, 'totalPay', 0);
                $pay->save();
            } catch (\Throwable $e) {
                Log::debug('Driver Pay by FSA Service FAIL: ' . PHP_EOL . $e->getMessage());
            }
        } else {
            Log::debug('Driver Pay by FSA Service FAIL: ' . PHP_EOL . $response->body());
        }
    }

    /**
     * Get final customer charge
     *
     * @param array $input
     */
    public function finalCustomerCharge(array $input): void
    {
        $base_cost = 0;

        $package_repo = new PackageRepository();
        if (data_get($input, 'fareye_status_code') == DeliveryStatus::WEBHOOK_STATUSES['UNDELIVERED']) {
            $tracking_numbers = data_get($input, 'undelivered_items.*.tracking_id');
        } else {
            $tracking_numbers = data_get($input, 'delivered_items.*.tracking_id');
        }
        $packages = $package_repo->getByTrackingNumbers($tracking_numbers);
        foreach ($packages as $package) {
            if (isset($package->customer_charge->total_base_price)) {
                $base_cost += $package->customer_charge->total_base_price;
            }
        }

        $data = [
            'country' => strtolower($this->delivery->pickup_address->country->name),
            'customercode' => strtolower($this->delivery->account->customer->code),
            'basecost' => $base_cost,
            'attemptno' => (int) data_get($input, 'attempt_no'),
            'attempttype' => (string) data_get($input, 'attempt_type'),
            'esign' => (bool) data_get($input, 'signature'),
            'statuscode' => data_get($input, 'fareye_status_code')
        ];

        Log::debug('Pricing Service Additional Price payload: ' . PHP_EOL . json_encode($data));
        $response = Http::post(config('app.pricing_service_url').'/api/pricing/additionalprice', $data);
        Log::debug('Pricing Service Additional Price response: ' . PHP_EOL . $response->body());

        if ($response->status() == 200) {
            try {
                $body = json_decode($response->body(), true);

                $delivery_price = DeliveryPrice::firstOrNew(['delivery_id' => $this->delivery->id, 'route_id' => data_get($input, 'route_id')]);
                $delivery_price->delivery_status_id = data_get($input, 'delivery_status_id');
                $delivery_price->esign_cost = data_get($body, 'inputandoutput.signcost');
                $delivery_price->attempt_no = data_get($input, 'attempt_no');
                $delivery_price->attempt_cost = data_get($body, 'inputandoutput.attemptcost');
                $delivery_price->total_cost = data_get($body, 'totalprice');
                $delivery_price->json_data = $response->body();
                $delivery_price->save();
            } catch (\Throwable $e) {
                Log::debug('Final Customer Charge Service FAIL: ' . PHP_EOL . $e->getMessage());
            }
        } else {
            Log::debug('Final Customer Charge Service FAIL: ' . PHP_EOL . $response->body());
        }
    }
}

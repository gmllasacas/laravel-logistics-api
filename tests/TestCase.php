<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.fareye_url' => 'https://fareye.test',
            'app.fareye_bearer' => 'fake-bearer',
            'app.pricing_service_url' => 'https://pricing.test',
            'app.google_maps_key' => 'fake-google-key',
        ]);

        Queue::fake();
        Storage::fake('azure');
        Http::fake([
            'maps.googleapis.com/maps/api/geocode/*' => Http::response([
                'results' => [['place_id' => 'fake_place_id']],
            ], 200),
            'maps.googleapis.com/maps/api/distancematrix/*' => Http::response([
                'rows' => [['elements' => [['distance' => ['value' => 5000]]]]],
            ], 200),
            '*/order-validation' => Http::response([
                'responseList' => [['status' => 'success']],
            ], 200),
            '*/api/pricing/customerprice' => Http::response([
                'inputandoutput' => [
                    'basecost' => 10.0,
                    'orderbasecost' => 10.0,
                    'margin' => 2.0,
                    'basevolumedensity' => 0.0,
                    'fuelsubcharge' => 1.0,
                    'carbonsubcharge' => 0.5,
                    'totalbaseprice' => 13.5,
                    'deliveryoptionprice' => 0.0,
                ],
            ], 200),
            '*' => Http::response(['status' => 'Success'], 200),
        ]);
    }
}

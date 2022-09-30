<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('login', [
    'as' => 'api_login',
    'uses' => 'App\Http\Controllers\AuthController@getToken'
]);

Route::group(['prefix' => 'password', 'as' => 'password.'], function () {
    Route::post('forgot', [
        'as' => 'forgot',
        'uses' => 'App\Http\Controllers\AuthController@forgotPassword'
    ]);

    Route::post('reset', [
        'as' => 'reset',
        'uses' => 'App\Http\Controllers\AuthController@resetPassword'
    ]);

    Route::put('update', [
        'as' => 'update',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\ProfileController@updatePassword'
    ]);
});

Route::any('test', [
    'as' => 'api_test',
    'middleware' => 'auth:jwt',
    'uses' => 'App\Http\Controllers\AuthController@test'
]);

Route::any('test_fareye_webhook_header', [
    'middleware' => 'fareye.webhook',
    'uses' => 'App\Http\Controllers\WebhookController@testFareyeWebhookHeader'
]);

Route::group(['prefix' => 'profile', 'as' => 'profile.'], function () {
    Route::get('', [
        'as' => 'get',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\ProfileController@get'
    ]);

    Route::get('notification_preferences', [
        'as' => 'get_notification_preferences',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\ProfileController@getNotificationPreferences'
    ]);

    Route::put('notification_preferences', [
        'as' => 'update_notification_preferences',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\ProfileController@updateNotificationPreferences'
    ]);

    Route::get('speed_services', [
        'as' => 'list_speed_services',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\ProfileController@listSpeedServices'
    ]);

    Route::get('enterprise_settings', [
        'as' => 'get_enterprise_settings',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\ProfileController@getEnterpriseSettings'
    ]);

    Route::put('enterprise_settings', [
        'as' => 'update_enterprise_settings',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\ProfileController@updateEnterpriseSettings'
    ]);

    Route::post('order_type_settings', [
        'as' => 'create_order_type_settings',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\ProfileController@createOrderTypeSettings'
    ]);

    Route::get('order_type_settings', [
        'as' => 'get_order_type_settings',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\ProfileController@getOrderTypeSettings'
    ]);

    Route::put('order_type_settings', [
        'as' => 'update_order_type_settings',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\ProfileController@updateOrderTypeSettings'
    ]);
});

Route::post('pointtopoint/deliveries', [
    'as' => 'delivery.create_deliveries',
    'middleware' => 'auth:jwt',
    'uses' => 'App\Http\Controllers\DeliveryController@create'
]);

Route::post('consolidated/deliveries', [
    'as' => 'delivery.create_consolidated_deliveries',
    'middleware' => 'auth:jwt',
    'uses' => 'App\Http\Controllers\ConsolidatedDelivery\ConsolidatedDeliveryController@create',
]);

Route::group(['prefix' => 'deliveries', 'as' => 'deliveries.'], function () {
    Route::get('{delivery_id}', [
        'as' => 'get_delivery',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\DeliveryController@get'
    ]);

    Route::get('', [
        'as' => 'list_deliveries',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\DeliveryController@list'
    ]);

    Route::put('{delivery_id}', [
        'as' => 'update_delivery',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\DeliveryController@update'
    ]);

    Route::put('bulk/ready_for_pickup', [
        'as' => 'bulk_ready_for_pickup',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\DeliveryController@bulkUpdateReadyForPickup'
    ]);

    Route::delete('{delivery_id}', [
        'as' => 'cancel_delivery',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\DeliveryController@cancel'
    ]);

    Route::get('status/{tracking_number}', [
        'as' => 'get_delivery_status',
        'uses' => 'App\Http\Controllers\DeliveryController@getStatus'
    ]);

    Route::get('{delivery_id}/labels', [
        'as' => 'list_deliveries_labels',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\DeliveryController@listLabels'
    ]);

    Route::get('{delivery_id}/labels/{tracking_number}', [
        'as' => 'get_delivery_label',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\DeliveryController@getLabel'
    ]);

    Route::get('{delivery_id}/pods', [
        'as' => 'list_pods',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\DeliveryController@listPODs'
    ]);

    Route::get('{delivery_id}/updates/{tracking_number}', [
        'as' => 'list_updates',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\DeliveryController@listUpdates'
    ]);

    Route::post('{delivery_id}/print_labels', [
        'as' => 'print_labels',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\DeliveryController@printLabels'
    ]);

    Route::get('{delivery_id}/check_if_editable', [
        'as' => 'check_if_editable',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\DeliveryController@checkIfEditable'
    ]);
});

Route::group(['prefix' => 'stores', 'as' => 'stores.'], function () {
    Route::get('', [
        'as' => 'list',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\StoreController@list'
    ]);

    Route::post('', [
        'as' => 'add',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\StoreController@add'
    ]);

    Route::get('{store_id}', [
        'as' => 'get',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\StoreController@get'
    ]);

    Route::put('{store_id}', [
        'as' => 'edit',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\StoreController@edit'
    ]);

    Route::delete('{store_id}', [
        'as' => 'delete',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\StoreController@delete'
    ]);
});

Route::group(['prefix' => 'packages', 'as' => 'packages.'], function () {
    Route::get('list_samples', [
        'as' => 'list_samples',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\PackageController@listSamples'
    ]);

    Route::post('create_sample', [
        'as' => 'create_sample',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\PackageController@createSample'
    ]);

    Route::get('get_package_size', [
        'as' => 'get_package_size',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\PackageController@getPackageSize'
    ]);

    Route::get('{package_id}', [
        'as' => 'get_sample',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\PackageController@getSample'
    ]);

    Route::put('{package_id}', [
        'as' => 'update_sample',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\PackageController@updateSample'
    ]);

    Route::delete('{package_id}', [
        'as' => 'delete_sample',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\PackageController@deleteSample'
    ]);
});

Route::group(['prefix' => 'report', 'as' => 'report.'], function () {
    Route::get('p2_finance', [
        'as' => 'p2_finance',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\ReportController@p2Finance'
    ]);

    Route::get('customer_charge_and_driver_pay', [
        'as' => 'customer_charge_and_driver_pay',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\ReportController@customerChargeAndDriverPay'
    ]);

    Route::get('driver_pay_based_on_job_planned_and_completed', [
        'as' => 'driver_pay_based_on_job_planned_and_completed',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\ReportController@driverPayBasedOnJobPlannedAndCompleted'
    ]);

    Route::get('customer_price_report_package_level', [
        'as' => 'customer_price_report_package_level',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\ReportController@customerPriceReportPackageLevel'
    ]);

    Route::get('route_summary', [
        'as' => 'route_summary',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\ReportController@routeSummary'
    ]);
});

Route::group(['prefix' => 'webhook/fareye', 'as' => 'webhook.'], function () {
    Route::any('', function () {
        return response()->json(['status' => 'Success'], 201);
    });

    Route::post('deliveries', [
        'as' => 'delivery_status',
        'middleware' => 'fareye.webhook',
        'uses' => 'App\Http\Controllers\WebhookController@deliveryStatusWebhook'
    ]);

    Route::post('packages', [
        'as' => 'package_status',
        'middleware' => 'fareye.webhook',
        'uses' => 'App\Http\Controllers\WebhookController@packageStatusWebhook'
    ]);

    Route::post('labels', [
        'as' => 'delivery_labels',
        'middleware' => 'fareye.webhook',
        'uses' => 'App\Http\Controllers\WebhookController@deliveryLabelWebhook'
    ]);

    Route::post('pods', [
        'as' => 'pods',
        'middleware' => 'fareye.webhook',
        'uses' => 'App\Http\Controllers\WebhookController@podWebhook'
    ]);

    Route::post('routes', [
        'as' => 'routes',
        'middleware' => 'fareye.webhook',
        'uses' => 'App\Http\Controllers\WebhookController@routesWebhook'
    ]);

    Route::post('geolocations', [
        'as' => 'geolocations',
        'middleware' => 'fareye.webhook',
        'uses' => 'App\Http\Controllers\WebhookController@deliveryGeolocationWebhook'
    ]);
});

Route::group(['prefix' => 'misc', 'as' => 'misc.'], function () {
    Route::get('state_provinces', [
        'as' => 'state_provinces',
        'middleware' => 'auth:jwt',
        'uses' => 'App\Http\Controllers\MiscellaneousController@getStateProvinces'
    ]);
});

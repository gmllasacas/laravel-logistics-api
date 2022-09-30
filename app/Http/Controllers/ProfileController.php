<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateEnterpriseSettingsRequest;
use App\Http\Requests\UpdateNotificationPreferencesRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\OrderTypeSettingsRequest;
use App\Http\Resources\EnterpriseSettingsResource;
use App\Http\Resources\OrderTypeSettingsResource;
use App\Http\Resources\NotificationPreferencesResource;
use App\Http\Resources\ProfileResource;
use App\Http\Resources\ProfileSpeedServicesCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\OrderTypeSettings;

class ProfileController extends Controller
{
    /**
     * Get current user profile
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function get(Request $request): JsonResponse
    {
        $user = $request->user();

        return (new ProfileResource($user))->response()->setStatusCode(200);
    }

    /**
     * Get current user profile
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function updatePassword(UpdatePasswordRequest $request): JsonResponse
    {
        $user = $request->user();
        $current_pass = $request->input('current_password');
        $new_pass = $request->input('new_password');
        if (!password_verify($current_pass, $user->password)) {
            return response()->json('Current password is wrong.', 400);
        }

        $user->password = Hash::make($new_pass);
        $user->save();

        return response()->json(['message' => 'Success'], 200);
    }

    /**
     * Get account notification preferences
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getNotificationPreferences(Request $request): JsonResponse
    {
        $preferences = $request->user()->account->notification_preferences;

        return (new NotificationPreferencesResource($preferences))->response()->setStatusCode(200);
    }

    /**
     * Update account notification preferences
     *
     * @param UpdateNotificationPreferencesRequest $request
     * @return JsonResponse
     */
    public function updateNotificationPreferences(UpdateNotificationPreferencesRequest $request): JsonResponse
    {
        $preferences = $request->user()->account->notification_preferences;
        $preferences->fill($request->input());
        $preferences->save();
        $preferences->refresh();

        return (new NotificationPreferencesResource($preferences))->response()->setStatusCode(200);
    }

    /**
     * List subscribed speed services
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function listSpeedServices(Request $request): JsonResponse
    {
        $items = $request->user()->account->speed_services;

        return (new ProfileSpeedServicesCollection($items))->response()->setStatusCode(200);
    }

    /**
     * Get account enterprise settings
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getEnterpriseSettings(Request $request): JsonResponse
    {
        $settings = $request->user()->account->customer->enterprise_settings;

        return (new EnterpriseSettingsResource($settings))->response()->setStatusCode(200);
    }

    /**
     * Update account enterprise settings
     *
     * @param UpdateEnterpriseSettingsRequest $request
     * @return JsonResponse
     */
    public function updateEnterpriseSettings(UpdateEnterpriseSettingsRequest $request): JsonResponse
    {
        $settings = $request->user()->account->customer->enterprise_settings;
        $settings->fill($request->input());
        $settings->save();
        $settings->refresh();

        return (new EnterpriseSettingsResource($settings))->response()->setStatusCode(200);
    }

    /**
     * Create account order type settings
     *
     * @param OrderTypeSettingsRequest $request
     * @return JsonResponse
     */
    public function createOrderTypeSettings(OrderTypeSettingsRequest $request): JsonResponse
    {
        $data = $request->input();
        $customer_id = $request->user()->account->customer->id;

        if ($types = data_get($data, 'types')) {
            foreach ($types as $type) {
                OrderTypeSettings::firstOrCreate(
                    ['type' => $type],
                    ['customer_id' => $customer_id]
                );
            }
        }
        $settings = $request->user()->account->customer->orderTypeSettings;

        return (new OrderTypeSettingsResource($settings))->response()->setStatusCode(200);
    }

    /**
     * Get account order type settings
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getOrderTypeSettings(Request $request): JsonResponse
    {
        $settings = $request->user()->account->customer->orderTypeSettings;

        return (new OrderTypeSettingsResource($settings))->response()->setStatusCode(200);
    }

    /**
     * Update account order type settings
     *
     * @param OrderTypeSettingsRequest $request
     * @return JsonResponse
     */
    public function updateOrderTypeSettings(OrderTypeSettingsRequest $request): JsonResponse
    {
        $data = $request->input();
        $customer_id = $request->user()->account->customer->id;
        OrderTypeSettings::where('customer_id', $customer_id)->delete();

        if ($types = data_get($data, 'types')) {
            foreach ($types as $type) {
                $setting['customer_id'] = $customer_id;
                $setting['type'] = $type;
                OrderTypeSettings::create($setting);
            }
        }
        $settings = $request->user()->account->customer->orderTypeSettings;

        return (new OrderTypeSettingsResource($settings))->response()->setStatusCode(200);
    }
}

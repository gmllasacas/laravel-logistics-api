<?php

namespace App\Repositories;

use App\Models\Address;
use App\Models\Country;
use App\Models\ProvinceState;
use App\Models\ServiceSubscription;

class AccountRepository
{
    /**
     * Check if Speed Service available for account
     *
     * @param string $account_id
     * @param string $service
     * @return bool
     */
    public static function checkSpeedService(string $account_id, string $service): bool
    {
        $query = ServiceSubscription::query()
            ->leftJoin('speed_services as ss', 'ss.id', '=', 'service_subscriptions.speed_service_id')
            ->where('service_subscriptions.account_id', $account_id)
            ->where('ss.delivery_speed', $service)
            ->get();

        return count($query) ? true : false;
    }

    /**
     * Get Speed Service subscription for account
     *
     * @param string $account_id
     * @param string $service
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|object|null
     */
    public static function getSpeedServiceSubscription(string $account_id, string $service)
    {
        $query = ServiceSubscription::query()
            ->leftJoin('speed_services as ss', 'ss.id', '=', 'service_subscriptions.speed_service_id')
            ->where('service_subscriptions.account_id', $account_id)
            ->where('ss.delivery_speed', $service)
            ->first();

        return $query;
    }
}


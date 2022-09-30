<?php

namespace App\Repositories;

use App\Models\CustomerCharge;
use App\Models\Delivery;
use App\Models\DeliveryStatus;
use App\Models\DriverPayInputs;
use App\Models\PackageStatus;
use DB;

class ReportRepository
{
    /**
     * @param array $inputs
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function p2Finance(array $inputs)
    {
        $query = Delivery::on('mysql_readonly')
            ->select([
                DB::raw('customers.name as customer'),
                DB::raw("CONCAT(pickup.name, ', ', pickup.line1, ', ', pickup.city,  ', ', pickup_province.name,  ', ', pickup.postal_code, ', ', pickup_country.name) as 'pickup_location'"),
                DB::raw("CONCAT(dropoff.name, ', ', dropoff.line1, ', ', dropoff.city,  ', ', dropoff_province.name,  ', ', dropoff.postal_code, ', ', dropoff_country.name) as delivery_location"),
                'packages.description',
                'packages.tracking_number',
                'deliveries.delivery_id',
                DB::raw('delivery_statuses.status_code as delivery_status'),
                DB::raw('delivery_statuses.status_received_at as delivery_completed_date')
            ])
            ->leftJoin('addresses as dropoff', 'dropoff.id', '=', 'deliveries.dropoff_address_id')
            ->leftJoin('addresses as pickup', 'pickup.id', '=', 'deliveries.pickup_address_id')
            ->leftJoin('province_states as dropoff_province', 'dropoff_province.id', '=', 'dropoff.province_state_id')
            ->leftJoin('countries as dropoff_country', 'dropoff_country.id', '=', 'dropoff.country_id')
            ->leftJoin('province_states as pickup_province', 'pickup_province.id', '=', 'pickup.province_state_id')
            ->leftJoin('countries as pickup_country', 'pickup_country.id', '=', 'pickup.country_id')
            ->leftJoin('packages', 'deliveries.id', '=', 'packages.delivery_id')
            ->leftJoin('delivery_statuses', 'delivery_statuses.delivery_id', '=', 'deliveries.id')
            ->leftJoin('accounts', 'accounts.id', '=', 'deliveries.account_id')
            ->leftJoin('customers', 'accounts.id', '=', 'customers.account_id')
            ->where('delivery_statuses.status_code', DeliveryStatus::WEBHOOK_STATUSES['DELIVERY_SUCCESS'])
            ->where('deliveries.account_id', $inputs['account_id']);

        if ($date_start = data_get($inputs, 'date_start')) {
            $query->where('delivery_statuses.status_received_at', '>=', $date_start . ' 00:00:00');
        }

        if ($date_end = data_get($inputs, 'date_end')) {
            $query->where('delivery_statuses.status_received_at', '<=', $date_end . ' 23:59:59');
        }

        $query->orderBy('delivery_statuses.status_received_at', 'DESC');

        return $query->get();
    }

    /**
     * @param array $inputs
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function customerChargeAndDriverPay(array $inputs)
    {
        $query = Delivery::on('mysql_readonly')
            ->select([
                'deliveries.id',
                'deliveries.delivery_id',
                'deliveries.delivery_date',
                'deliveries.last_status',
                'deliveries.updated_at',
                'deliveries.speed_service',
                'deliveries.distance',
                'pc.base_cost',
                'pc.order_base_cost',
                'pc.margin',
                'pc.base_volume_discount',
                'pc.fuel_sub_charge',
                'pc.carbon_sub_charge',
                'pc.total_base_price',
                'dp.attempt_no',
                'dp.total_cost',
                'fd.total_pay'
            ])
            ->join(DB::raw("(
     select sum(cc.base_cost) as base_cost
      ,sum(cc.order_base_cost) as order_base_cost
      ,sum(cc.margin) as margin
      ,sum(cc.base_volume_discount) as base_volume_discount
      ,sum(cc.fuel_sub_charge) as fuel_sub_charge
      ,sum(cc.carbon_sub_charge) as carbon_sub_charge
      ,sum(cc.total_base_price) as total_base_price
      ,pa.delivery_id
     From packages as pa
     inner join customer_charges as cc on pa.id = cc.package_id
               group by  pa.delivery_id) as pc"),
                function ($join) {
                    $join->on('deliveries.id', '=', 'pc.delivery_id');
                })
            ->leftJoin(DB::raw("(
            select  delivery_prices.delivery_id
					,sum(total_cost) as total_cost
                    ,max(attempt_no) as attempt_no
            From delivery_prices
            group by delivery_prices.delivery_id)
     as dp"), function ($join) {
                $join->on('deliveries.id', '=', 'dp.delivery_id');
            })
            ->leftJoin(DB::raw("(
            select
                 sum(fdp.total_pay) as total_pay
                 ,fdp.delivery_id
            from fsa_driver_pays as fdp
            where fdp.status is not null
            group by fdp.delivery_id
    ) as fd"), function ($join) {
                $join->on('deliveries.id', '=', 'fd.delivery_id');
            })
            ->where('deliveries.account_id', $inputs['account_id'])
            ->whereIn('deliveries.last_status', [
                DeliveryStatus::WEBHOOK_STATUSES['DELIVERY_SUCCESS'],
                DeliveryStatus::WEBHOOK_STATUSES['UNDELIVERED'],
                DeliveryStatus::WEBHOOK_STATUSES['PARTIAL_DELIVERY']
            ]);

        if (data_get($inputs, 'date_start') && data_get($inputs, 'date_end')) {
            $date_start = data_get($inputs, 'date_start') . ' 00:00:00';
            $date_end = data_get($inputs, 'date_end') . ' 23:59:59';
            $query->whereBetween('deliveries.updated_at', [$date_start, $date_end]);
        }

        $query->orderBy('deliveries.created_at', 'DESC');

        return $query->get();
    }

    /**
     * @param array $inputs
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function driverPayBasedOnJobPlannedAndCompleted(array $inputs)
    {
        $query = DriverPayInputs::on('mysql_readonly')
            ->select([
                'driver_pay_inputs.route_id',
                'driver_pay_inputs.driver_id',
                'driver_pay_inputs.driver_name',
                'driver_pay_inputs.market',
                'driver_pay_inputs.vehicle_type',
                'driver_pay_inputs.travel_time',
                'driver_pay_inputs.distance',
                'driver_pay',
                'driver_pay_inputs.status'
            ])
            ->join(DB::raw('(
        select sum(fd.total_pay) as driver_pay
               ,fd.driver_pay_input_id
        from fsa_driver_pays as fd
        group by fd.driver_pay_input_id
  ) as dd
            '), function($join)
            {
                $join->on('driver_pay_inputs.id', '=', 'dd.driver_pay_input_id');
            })
            ->whereExists(function ($sub) use ($inputs) {
                $sub->select(DB::raw(1))
                    ->from('fsa_driver_pays as fdp')
                    ->join('deliveries as dl', 'fdp.delivery_id', '=', 'dl.id')
                    ->whereColumn('fdp.driver_pay_input_id', 'driver_pay_inputs.id')
                    ->where('dl.account_id', $inputs['account_id']);
            });

        return $query->get();
    }

    /**
     * @param array $inputs
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function customerPriceReportPackageLevel(array $inputs)
    {
        $query = DB::select("with packageprice as(
SELECT dl.id
      ,dl.delivery_id
      ,cc.json_data->>'$.inputandoutput[0].customertype' as customer_type
      ,cc.json_data->>'$.inputandoutput[0].customerdiscount' as customer_margin
      ,cc.json_data->>'$.inputandoutput[0].density' as density
      ,cc.json_data->>'$.inputandoutput[0].volumedensity' as volume_discount
      ,cc.json_data->>'$.inputandoutput[0].fuelcharge' as fuel_value
     ,cc.json_data->>'$.inputandoutput[0].carboncharge' as carbon_value
      ,dl.distance
      ,if(cc.json_data->>'$.inputandoutput[0].zone1' = 'true', '0-10',
        if(cc.json_data->>'$.inputandoutput[0].zone2' = 'true','10-20',
        if(cc.json_data->>'$.inputandoutput[0].zone3' = 'true','20-30',
        if(cc.json_data->>'$.inputandoutput[0].zone4' = 'true','30-50','')))) as base_tariff
      ,dl.speed_service
      ,case dl.speed_service
                           WHEN 'express' Then
                                cc.json_data->>'$.inputandoutput[0].express'
                           WHEN 'SAME_DAY' Then
                                cc.json_data->'$.inputandoutput[0].sameday'
                           WHEN 'NEXT_DAY' Then
                                cc.json_data->>'$.inputandoutput[0].nextdaycost'
                           WHEN 'SCHEDULED' Then
                                cc.json_data->>'$.inputandoutput[0].scheduled'
                           Else
                               0
                        END as service_value
      ,p.size
      ,case p.size
                           WHEN 'small' Then
                                cc.json_data->>'$.inputandoutput[0].smallsize'
                           WHEN 'medium' Then
                                cc.json_data->'$.inputandoutput[0].mediumsize'
                           WHEN 'large' Then
                                cc.json_data->>'$.inputandoutput[0].largesize'
                           WHEN 'extra_large' Then
                                cc.json_data->>'$.inputandoutput[0].extralarge'
                           Else
                               0
                        END as size_value
      ,Count((p.order_number)) as no_packages

      ,sum(cc.base_cost) as base_cost
      ,sum(cc.order_base_cost) as order_base_cost
      ,sum(cc.margin) as margin
      ,sum(cc.base_volume_discount) as base_volume_discount
      ,sum(cc.fuel_sub_charge) as fuel_sub_charge
      ,sum(cc.carbon_sub_charge) as carbon_sub_charge
      ,sum(cc.total_base_price) as total_base_price
      ,dl.created_at
FROM customer_charges cc
     inner join packages p on p.id = cc.package_id
     inner join deliveries dl on p.delivery_id = dl.id
     where dl.account_id = ?
     group by service_value, dl.delivery_id, p.size, size_value, dl.distance,dl.speed_service
    ,dl.created_at,carbon_value,fuel_value,base_tariff,customer_type,customer_margin
    ,volume_discount,density)
    select pa.*
          ,dp.attempt_no
          ,dp.attempt_cost
          ,dp.esign_cost
          ,dp.total_cost
          ,ds.status_code
          ,ds.updated_at
    from packageprice pa
    left join delivery_prices dp on pa.id = dp.delivery_id
    left join delivery_statuses ds on dp.delivery_status_id = ds.id;", [$inputs['account_id']]);

        return $query;
    }

    /**
     * Route summary report
     *
     * @param array $inputs
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function routeSummary(array $inputs)
    {
        $query = DriverPayInputs::on('mysql_readonly')
            ->select([
                'route_id',
                'driver_name',
                'market',
                'vehicle_type',
                DB::raw('driver_pay_inputs.status as route_status'),
                'dl.delivery_id',
                DB::raw('fd.status as status'),
                'no_of_packages',
                'fsa',
                'fsaprice',
                'total_pay',
                DB::raw("if(attempted = 1,'yes','no') as attempted"),
                'driver_pay_inputs.created_at'
            ])
            ->join('fsa_driver_pays as fd', 'driver_pay_inputs.id', '=', 'fd.driver_pay_input_id')
            ->join('deliveries as dl', 'fd.delivery_id', '=', 'dl.id');

        if ($route_id = data_get($inputs, 'route_id')) {
            $query->where('driver_pay_inputs.route_id', $route_id);
        }

        if ($account_id = data_get($inputs, 'account_id')) {
            $query->where('dl.account_id', $account_id);
        }

        return $query->get();
    }
}


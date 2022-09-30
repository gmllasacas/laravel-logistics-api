<?php

namespace App\Repositories;

use App\Exceptions\CreateException;
use App\Models\DeliveryStatus;
use App\Models\Package;
use App\Models\PackageSample;
use App\Models\PackageSampleSpecialInstruction;
use App\Models\PackageSpecialInstruction;
use App\Models\PackageStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use DB;

class PackageRepository
{
    /**
     * Storing packages data
     *
     * @param array $data
     * @return Package
     */
    public static function create(array $data): Package
    {
        $item = new Package();
        $item->fill($data);
        $item->length = data_get($data, 'dimensions.length');
        $item->width = data_get($data, 'dimensions.width');
        $item->height = data_get($data, 'dimensions.height');
        $item->dimension_uoms = data_get($data, 'dimensions.uom');
        $item->generateTrackingNumber();
        $item->save();

        if (data_get($data, 'special_instructions.fragile')) {
            PackageSpecialInstruction::create([
                'package_id' => $item->id,
                'instruction' => 'FRAGILE'
            ]);
        }
        if (data_get($data, 'special_instructions.hazardous')) {
            PackageSpecialInstruction::create([
                'package_id' => $item->id,
                'instruction' => 'HAZARDOUS'
            ]);
        }
        if (data_get($data, 'special_instructions.stackable')) {
            PackageSpecialInstruction::create([
                'package_id' => $item->id,
                'instruction' => 'STACKABLE'
            ]);
        }

        return $item;
    }

    /**
     * Getting package by pair of delivery id and tracking number
     *
     * @param string $delivery_id
     * @param string $tracking_number
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|object|null
     */
    public static function getByDeliveryIdAndTrackingNumber(string $delivery_id, string $tracking_number)
    {
        $item = Package::query()
            ->where('delivery_id', $delivery_id)
            ->where('tracking_number', $tracking_number)
            ->first();

        return $item;
    }

    /**
     * List saved Package samples per customer
     *
     * @param $inputs
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function listPackageSamples($inputs)
    {
        $query = PackageSample::query()
            ->where('customer_id', $inputs['customer_id']);

        if ($search = data_get($inputs, 'search')) {
            $query->where('name', 'LIKE', '%'.$search.'%');
        }

        return $query->get();
    }

    /**
     * Create saved package
     *
     * @param array $data
     * @return PackageSample
     * @throws CreateException
     */
    public function createSample(array $data): PackageSample
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $item = new PackageSample();
            $item->fill($data);
            $item->save();

            foreach ($data['special_instructions'] as $instruction) {
                PackageSampleSpecialInstruction::create([
                    'package_sample_id' => $item->id,
                    'instruction' => $instruction
                ]);
            }

            DB::connection()->getPdo()->commit();
        } catch (\Exception $e) {
            DB::connection()->getPdo()->rollBack();

            throw new CreateException($e->getMessage());
        }

        return $item;
    }

    /**
     * @param PackageSample $package
     * @param array $data
     * @return PackageSample
     * @throws CreateException
     */
    public function updateSample(PackageSample $package, array $data): PackageSample
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $package->fill($data);
            $package->save();

            $package->special_instructions()->delete();
            foreach ($data['special_instructions'] as $instruction) {
                PackageSampleSpecialInstruction::create([
                    'package_sample_id' => $package->id,
                    'instruction' => $instruction
                ]);
            }

            DB::connection()->getPdo()->commit();
        } catch (\Exception $e) {
            DB::connection()->getPdo()->rollBack();

            throw new CreateException($e->getMessage());
        }

        return $package;
    }

    /**
     * Getting delivery packages which has some status
     *
     * @param int $delivery_id
     * @param string $status
     */
    public function getPackagesWithStatus(int $delivery_id, string $status)
    {
        $items = Package::query()
            ->select('packages.*')
            ->leftJoin('package_statuses as ps', 'ps.package_id', '=', 'packages.id')
            ->where('packages.delivery_id', $delivery_id)
            ->where('ps.delivery_status_codes', $status)
            ->groupBy('packages.id')
            ->get();

        return $items;
    }

    /**
     * @param int $delivery_id
     * @param string $status
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getPackagesForFinalCharge(int $delivery_id, string $status)
    {
        $query = Package::query()
            ->select('packages.*')
            ->leftJoin('package_statuses as ps1', function ($join) {
                $join->on('ps1.package_id', '=', 'packages.id')
                    ->on('ps1.delivery_status_codes', '=', DB::raw("'".PackageStatus::WEBHOOK_STATUSES['ITEM_PICKED']."'"));
            });

        if ($status != DeliveryStatus::WEBHOOK_STATUSES['UNDELIVERED']) {
            $query->leftJoin('package_statuses as ps2', function ($join) {
                $join->on('ps2.package_id', '=', 'packages.id')
                    ->on('ps2.delivery_status_codes', '=', DB::raw("'".PackageStatus::WEBHOOK_STATUSES['DELIVERED']."'"));
            })
                ->whereNotNull('ps2.id');
        }

        $query->where('packages.delivery_id', $delivery_id)
            ->whereNotNull('ps1.id')
            ->groupBy('packages.id');

        return $query->get();
    }

    /**
     * Getting packages by list of tracking numbers
     *
     * @param array $tracking_numbers
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getByTrackingNumbers(array $tracking_numbers)
    {
        $query = Package::query()
            ->whereIn('tracking_number', $tracking_numbers);

        return $query->get();
    }
}


<?php

namespace App\Http\Controllers;

use App\Http\Requests\P2FinanceReportRequest;
use App\Http\Requests\RouteSummaryReportRequest;
use App\Repositories\ReportRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Storage;
use File;

class ReportController extends Controller
{
    /**
     * @var ReportRepository
     */
    protected $report_repository;

    /**
     * ReportController constructor.
     * @param ReportRepository $report_repository
     */
    public function __construct(ReportRepository $report_repository)
    {
        $this->report_repository = $report_repository;
    }

    /**
     * Piano Piano Finance Report
     *
     * @param P2FinanceReportRequest $request
     * @return JsonResponse
     */
    public function p2Finance(P2FinanceReportRequest $request): JsonResponse
    {
        $user = $request->user();

        $inputs = $request->input();
        $inputs['account_id'] = $request->user()->account_id;

        $data = $this->report_repository->p2Finance($inputs);

        $csv = tmpfile();
        $path = stream_get_meta_data($csv)['uri'];
        $fd = fopen($path, 'w');

        $columns = [
            'customer',
            'pickup location',
            'delivery location',
            'package description',
            'package tracking_number',
            'delivery status',
            'delivery completed date'
        ];
        fputcsv($fd, $columns);

        foreach ($data as $item) {
            $data = [
                $item->customer,
                $item->pickup_location,
                $item->delivery_location,
                $item->description,
                $item->tracking_number,
                $item->delivery_status,
                $item->delivery_completed_date
            ];

            fputcsv($fd, $data);
        }

        fclose($fd);

        $storage = \Storage::disk('azure');
        $storage_folder = config('app.azure_storage_folder', 'dev_local');
        $file_path = $storage_folder.'/p2_finance_report_'.time().'.csv';

        $storage->putFileAs('', $path, $file_path);

        File::delete($path);

        return response()->json(['data' => ['file_path' => $storage->temporaryUrl($file_path, new \DateTime('+15 mins'))]], 200);
    }

    /**
     * Customer Charge and Driver Pay Billing Report
     *
     * @param P2FinanceReportRequest $request
     * @return JsonResponse
     */
    public function customerChargeAndDriverPay(P2FinanceReportRequest $request): JsonResponse
    {
        $user = $request->user();

        $inputs = $request->input();
        $inputs['account_id'] = $user->account_id;

        $data = $this->report_repository->customerChargeAndDriverPay($inputs);

        $csv = tmpfile();
        $path = stream_get_meta_data($csv)['uri'];
        $fd = fopen($path, 'w');

        $columns = [
            'id',
            'delivery_id',
            'delivery_date',
            'last_status',
            'updated_at',
            'speed_service',
            'distance',
            'base_cost',
            'order_base_cost',
            'margin',
            'base_volume_discount',
            'fuel_sub_charge',
            'carbon_sub_charge',
            'total_base_price',
            'total_no_attempts',
            'total_cost',
            'driver_pay'
        ];
        fputcsv($fd, $columns);

        foreach ($data as $item) {
            $data = $item->getAttributes();

            fputcsv($fd, $data);
        }

        fclose($fd);

        $storage = \Storage::disk('azure');
        $storage_folder = config('app.azure_storage_folder', 'dev_local');
        $file_path = $storage_folder.'/customer_charge_driver_pay_report_'.time().'.csv';

        $storage->putFileAs('', $path, $file_path);

        File::delete($path);

        return response()->json(['data' => ['file_path' => $storage->temporaryUrl($file_path, new \DateTime('+15 mins'))]], 200);
    }

    /**
     * Driver pay report based on Job planned and completed
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function driverPayBasedOnJobPlannedAndCompleted(Request $request): JsonResponse
    {
        $user = $request->user();

        $inputs = $request->input();
        $inputs['account_id'] = $user->account_id;

        $data = $this->report_repository->driverPayBasedOnJobPlannedAndCompleted($inputs);

        $csv = tmpfile();
        $path = stream_get_meta_data($csv)['uri'];
        $fd = fopen($path, 'w');

        $columns = [
            'route_id',
            'driver_id',
            'driver_name',
            'market',
            'vehicle_type',
            'travel_time',
            'distance',
            'driver_pay',
            'status'
        ];
        fputcsv($fd, $columns);

        foreach ($data as $item) {
            $data = $item->getAttributes();

            fputcsv($fd, $data);
        }

        fclose($fd);

        $storage = \Storage::disk('azure');
        $storage_folder = config('app.azure_storage_folder', 'dev_local');
        $file_path = $storage_folder.'/driver_pay_based_on_job_planned_and_completed_'.time().'.csv';

        $storage->putFileAs('', $path, $file_path);

        File::delete($path);

        return response()->json(['data' => ['file_path' => $storage->temporaryUrl($file_path, new \DateTime('+15 mins'))]], 200);
    }

    /**
     * Customer price report package level
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function customerPriceReportPackageLevel(Request $request): JsonResponse
    {
        $user = $request->user();

        $inputs = $request->input();
        $inputs['account_id'] = $user->account_id;

        $data = $this->report_repository->customerPriceReportPackageLevel($inputs);

        $csv = tmpfile();
        $path = stream_get_meta_data($csv)['uri'];
        $fd = fopen($path, 'w');

        $columns = [
            'id',
            'delivery_id',
            'customer_type',
            'customer_margin',
            'density',
            'volume_discount',
            'fuel_value',
            'carbon_value',
            'distance',
            'base_tariff',
            'speed_service',
            'service_value',
            'size',
            'size_value',
            'no_packages',
            'base_cost',
            'order_base_cost',
            'margin',
            'base_volume_discount',
            'fuel_sub_charge',
            'carbon_sub_charge',
            'total_base_price',
            'created_at',
            'attempt_no',
            'attempt_cost',
            'esign_cost',
            'total_cost',
            'status_code',
            'updated_at'
        ];
        fputcsv($fd, $columns);

        foreach ($data as $item) {
            fputcsv($fd, get_object_vars($item));
        }

        fclose($fd);

        $storage = \Storage::disk('azure');
        $storage_folder = config('app.azure_storage_folder', 'dev_local');
        $file_path = $storage_folder.'/customer_price_report_package_level_'.time().'.csv';

        $storage->putFileAs('', $path, $file_path);

        File::delete($path);

        return response()->json(['data' => ['file_path' => $storage->temporaryUrl($file_path, new \DateTime('+15 mins'))]], 200);
    }

    /**
     * Route summary report
     *
     * @param RouteSummaryReportRequest $request
     * @return JsonResponse
     */
    public function routeSummary(RouteSummaryReportRequest $request): JsonResponse
    {
        $inputs = $request->input();
        $inputs['account_id'] = $request->user()->account_id;

        $data = $this->report_repository->routeSummary($inputs);

        $csv = tmpfile();
        $path = stream_get_meta_data($csv)['uri'];
        $fd = fopen($path, 'w');

        $columns = [
            'route_id',
            'driver_name',
            'market',
            'vehicle_type',
            'route_status',
            'dl.delivery_id',
            'status',
            'no_of_packages',
            'fsa',
            'fsaprice',
            'total_pay',
            'attempted',
            'created_at'
        ];
        fputcsv($fd, $columns);

        foreach ($data as $item) {
            $data = $item->getAttributes();

            fputcsv($fd, $data);
        }

        fclose($fd);

        $storage = \Storage::disk('azure');
        $storage_folder = config('app.azure_storage_folder', 'dev_local');
        $file_path = $storage_folder.'/route_summary_'.time().'.csv';

        $storage->putFileAs('', $path, $file_path);

        File::delete($path);

        return response()->json(['data' => ['file_path' => $storage->temporaryUrl($file_path, new \DateTime('+15 mins'))]], 200);
    }
}

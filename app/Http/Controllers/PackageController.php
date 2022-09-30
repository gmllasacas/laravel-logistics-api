<?php

namespace App\Http\Controllers;

use App\Classes\PricingService;
use App\Http\Requests\CreatePackageSampleRequest;
use App\Http\Requests\GetPackageSizeRequest;
use App\Http\Requests\ListPackageSamplesRequest;
use App\Http\Resources\PackageSampleResource;
use App\Http\Resources\PackageSamplesCollection;
use App\Models\Package;
use App\Models\PackageSample;
use App\Repositories\PackageRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /**
     * @var PackageRepository
     */
    protected $package_repository;

    /**
     * StoreController constructor.
     * @param PackageRepository $package_repository
     */
    public function __construct(PackageRepository $package_repository)
    {
        $this->package_repository = $package_repository;
    }

    /**
     * List saved packages
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function listSamples(ListPackageSamplesRequest $request): JsonResponse
    {
        $inputs = $request->input();
        $inputs['customer_id'] = $request->user()->account->customer->id;

        $items = $this->package_repository->listPackageSamples($inputs);

        return (new PackageSamplesCollection($items))->response()->setStatusCode(200);
    }

    /**
     * Get single saved package
     *
     * @param Request $request
     * @param integer $package_id
     * @return JsonResponse
     */
    public function getSample(Request $request, int $package_id): JsonResponse
    {
        $package = PackageSample::find($package_id);
        if (!$package) {
            return response()->json('Saved package not found', 404);
        }
        if ($request->user()->cannot('view', $package)) {
            return response()->json('Permission denied', 403);
        }

        return (new PackageSampleResource($package))->response()->setStatusCode(200);
    }

    /**
     * Create saved package
     *
     * @param CreatePackageSampleRequest $request
     * @return JsonResponse
     */
    public function createSample(CreatePackageSampleRequest $request): JsonResponse
    {
        try {
            $inputs = $request->input();
            $inputs['customer_id'] = $request->user()->account->customer->id;

            $package = $this->package_repository->createSample($inputs);

            return (new PackageSampleResource($package))->response()->setStatusCode(200);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Package controller error: ' . $e->getMessage());
            return response()->json('Unable to process request', 400);
        }
    }

    /**
     * Update saved package
     *
     * @param CreatePackageSampleRequest $request
     * @param integer $package_id
     * @return JsonResponse
     */
    public function updateSample(CreatePackageSampleRequest $request, int $package_id): JsonResponse
    {
        try {
            $package = PackageSample::find($package_id);
            if (!$package) {
                return response()->json('Saved package not found', 404);
            }
            if ($request->user()->cannot('update', $package)) {
                return response()->json('Permission denied', 403);
            }

            $inputs = $request->input();
            $package = $this->package_repository->updateSample($package, $inputs);

            return (new PackageSampleResource($package))->response()->setStatusCode(200);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Package controller error: ' . $e->getMessage());
            return response()->json('Unable to process request', 400);
        }
    }

    /**
     * Delete saved package
     *
     * @param Request $request
     * @param integer $package_id
     * @return JsonResponse
     */
    public function deleteSample(Request $request, int $package_id): JsonResponse
    {
        $package = PackageSample::find($package_id);
        if (!$package) {
            return response()->json('Saved package not found', 404);
        }
        if ($request->user()->cannot('delete', $package)) {
            return response()->json('Permission denied', 403);
        }

        $package->delete();

        return response()->json('Success', 200);
    }

    public function getPackageSize(GetPackageSizeRequest $request): JsonResponse
    {
        $inputs = $request->input();
        $weight = $inputs['weight_uom'] == Package::WEIGHT['KG'] ? (string)round($inputs['weight'] * 2.205, 2) : $inputs['weight'];
        $length = $inputs['dimensions']['uom'] == Package::DIMENSION['CM'] ? (string)round($inputs['dimensions']['length'] * 0.3937) : $inputs['dimensions']['length'];
        $width = $inputs['dimensions']['uom'] == Package::DIMENSION['CM'] ? (string)round($inputs['dimensions']['width'] * 0.3937) : $inputs['dimensions']['width'];
        $height = $inputs['dimensions']['uom'] == Package::DIMENSION['CM'] ? (string)round($inputs['dimensions']['height'] * 0.3937) : $inputs['dimensions']['height'];

        $size = PricingService::getSize($weight, $length, $width, $height);

        return response()->json(['data' => $size], 200);
    }
}

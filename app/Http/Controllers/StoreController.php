<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddStoreRequest;
use App\Http\Requests\EditStoreRequest;
use App\Http\Requests\ListStoresRequest;
use App\Http\Resources\StoreResource;
use App\Http\Resources\StoresCollection;
use App\Models\Address;
use App\Models\Store;
use App\Repositories\StoreRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    /**
     * @var StoreRepository
     */
    protected $store_repository;

    /**
     * StoreController constructor.
     * @param StoreRepository $store_repository
     */
    public function __construct(StoreRepository $store_repository)
    {
        $this->store_repository = $store_repository;
    }

    /**
     * @param Request $request
     * @param string $store_id
     * @return JsonResponse
     */
    public function get(Request $request, string $store_id): JsonResponse
    {
        $store = Store::query()->where('store_id', $store_id)->first();

        if (!$store) {
            return response()->json('Store not found', 404);
        }

        if ($request->user()->cannot('view', $store)) {
            return response()->json('Permission denied', 403);
        }

        return (new StoreResource($store))->response()->setStatusCode(200);
    }

    /**
     * @param ListStoresRequest $request
     * @return JsonResponse
     */
    public function list(ListStoresRequest $request): JsonResponse
    {
        $inputs = $request->input();
        $inputs['customer_id'] = $request->user()->account->customer->id;

        $items = $this->store_repository->list($inputs);

        return (new StoresCollection($items))->response()->setStatusCode(200);
    }

    /**
     * @param AddStoreRequest $request
     * @return JsonResponse
     */
    public function add(AddStoreRequest $request): JsonResponse
    {
        try {
            $inputs = $request->input();
            $inputs['customer_id'] = $request->user()->account->customer->id;

            $store = $this->store_repository->add($inputs);

            return (new StoreResource($store))->response()->setStatusCode(200);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Store controller error: ' . $e->getMessage());
            return response()->json('Unable to process request', 400);
        }
    }

    /**
     * @param AddStoreRequest $request
     * @param string $store_id
     * @return JsonResponse
     */
    public function edit(EditStoreRequest $request, string $store_id): JsonResponse
    {
        try {
            $store = Store::query()->where('store_id', $store_id)->first();

            if (!$store) {
                return response()->json('Store not found', 404);
            }

            if ($request->user()->cannot('view', $store)) {
                return response()->json('Permission denied', 403);
            }

            $inputs = $request->validated();

            $store = $this->store_repository->edit($store, $inputs);

            return (new StoreResource($store))->response()->setStatusCode(200);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Store controller error: ' . $e->getMessage());
            return response()->json('Unable to process request', 400);
        }
    }

    /**
     * @param Request $request
     * @param string $store_id
     * @return JsonResponse
     */
    public function delete(Request $request, string $store_id): JsonResponse
    {
        try {
            $store = Store::query()->where('store_id', $store_id)->first();

            if (!$store) {
                return response()->json('Store not found', 404);
            }

            if ($request->user()->cannot('view', $store)) {
                return response()->json('Permission denied', 403);
            }

            $addresses = Address::query()->where('store_id', $store->id)->count();
            if ($addresses > 1) {
                return response()->json("This store can't be deleted, because it's assigned to some delivery.", 400);
            }

            $this->store_repository->delete($store);

            return response()->json('Success', 200);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Store controller error: ' . $e->getMessage());
            return response()->json('Unable to process request', 400);
        }
    }
}

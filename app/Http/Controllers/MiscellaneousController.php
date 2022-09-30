<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetStateProvinceRequest;
use App\Http\Resources\StateProvincesCollection;
use App\Repositories\AddressRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MiscellaneousController extends Controller
{
    /**
     * Get current user profile
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getStateProvinces(GetStateProvinceRequest $request): JsonResponse
    {
        $states = AddressRepository::getStateProvinces($request->input('country_code'), $request->input('search'));

        return (new StateProvincesCollection($states))->response()->setStatusCode(200);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::with('province')
            ->orderBy('code')
            ->paginate(10);

        return CityResource::collection($cities);
    }

    public function byProvince(string $provinceId)
    {
        $province = Province::find($provinceId);

        if (!$province) {
            abort(404, 'Data not found.');
        }

        $cities = $province->cities()
            ->with('province')
            ->orderBy('code')
            ->paginate(10);

        return CityResource::collection($cities);
    }

    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        return (new CityResource($city->load('province')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $id)
    {
        $city = City::with('province')->find($id);

        if (!$city) {
            abort(404, 'Data not found.');
        }

        return new CityResource($city);
    }

    public function update(CityRequest $request, string $id)
    {
        $city = City::find($id);

        if (!$city) {
            abort(404, 'Data not found.');
        }

        $city->update($request->validated());

        return new CityResource($city->load('province'));
    }

    public function destroy(string $id)
    {
        $city = City::find($id);

        if (!$city) {
            abort(404, 'Data not found.');
        }

        // Periksa apakah City masih memiliki District.
        if ($city->districts()->exists()) {
            return response()->json([
                'message' => 'City masih memiliki District.'
            ], 409);
        }

        $city->delete();

        return response()->noContent();
    }
}

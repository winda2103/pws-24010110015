<?php

namespace App\Http\Controllers;

use App\Http\Requests\DistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\City;
use App\Models\District;

class DistrictController extends Controller
{
    public function index()
    {
        $districts = District::with('city')
            ->orderBy('code')
            ->paginate(10);

        return DistrictResource::collection($districts);
    }

    public function byCity(string $cityId)
    {
        $city = City::find($cityId);

        if (!$city) {
            abort(404, 'Data not found.');
        }

        $districts = $city->districts()
            ->with('city')
            ->orderBy('code')
            ->paginate(10);

        return DistrictResource::collection($districts);
    }

    public function store(DistrictRequest $request)
    {
        $district = District::create($request->validated());

        return (new DistrictResource($district->load('city')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $id)
    {
        $district = District::with('city')->find($id);

        if (!$district) {
            abort(404, 'Data not found.');
        }

        return new DistrictResource($district);
    }

    public function update(DistrictRequest $request, string $id)
    {
        $district = District::find($id);

        if (!$district) {
            abort(404, 'Data not found.');
        }

        $district->update($request->validated());

        return new DistrictResource($district->load('city'));
    }

    public function destroy(string $id)
    {
        $district = District::find($id);

        if (!$district) {
            abort(404, 'Data not found.');
        }

        $district->delete();

        return response()->noContent();
    }
}
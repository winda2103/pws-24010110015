<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProvinceRequest;
use App\Http\Resources\ProvinceResource;
use App\Models\Province;
use Dedoc\Scramble\Attributes\QueryParameter;

class ProvinceController extends Controller
{
    /**
     * Daftar Province
     * 
     * Mengembalikan Province per halaman (10 data) diurutkan berdasarkan id.
     */
    #[QueryParameter('page', description: 'Nomor Halaman', type: 'int', default: 1)]
    public function index()
    {
        return ProvinceResource::collection(Province::orderBy('id')->paginate(10));
    }

    public function store(ProvinceRequest $request)
    {
        $province = Province::create($request->validated());

        return (new ProvinceResource($province))->response()->setStatusCode(201);
    }

    public function show(Province $province)
    {
        return new ProvinceResource($province);
    }

    public function update(ProvinceRequest $request, Province $province)
    {
        $province->update($request->validated());

        return new ProvinceResource($province);
    }

    public function destroy(Province $province)
    {
        // Tugas 1: province yang masih punya city tidak boleh dihapus
        abort_if($province->cities()->exists(), 409, 'Province still has cities.');

        $province->delete();

        return response()->noContent();
    }
}
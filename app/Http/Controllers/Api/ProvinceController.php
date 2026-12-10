<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProvinceRequest;
use App\Http\Resources\ProvinceResource;
use App\Models\Province;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProvinceController extends Controller
{
    /**
     * Menampilkan semua data Province.
     */
    public function index(): AnonymousResourceCollection
    {
        $provinces = Province::orderBy('id')->get();

        return ProvinceResource::collection($provinces);
    }

    /**
     * Menambahkan data Province.
     */
    public function store(ProvinceRequest $request): ProvinceResource
    {
        $province = Province::create($request->validated());

        return new ProvinceResource($province);
    }

    /**
     * Menampilkan satu data Province.
     */
    public function show(Province $province): ProvinceResource
    {
        return new ProvinceResource($province);
    }

    /**
     * Mengubah data Province.
     */
    public function update(
        ProvinceRequest $request,
        Province $province
    ): ProvinceResource {
        $province->update($request->validated());

        return new ProvinceResource($province);
    }

    /**
     * Menghapus data Province.
     */
    public function destroy(Province $province): JsonResponse
    {
        // Memeriksa apakah Province masih memiliki City.
        if ($province->cities()->exists()) {
            return response()->json([
                'message' => 'Province masih memiliki City.'
            ], 409);
        }

        // Menghapus Province jika tidak memiliki City.
        $province->delete();

        return response()->json([
            'message' => 'Province berhasil dihapus.'
        ], 200);
    }
}

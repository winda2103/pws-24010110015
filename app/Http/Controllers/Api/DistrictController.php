<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\City;
use App\Models\District;
use Dedoc\Scramble\Attributes\QueryParameter;
use Dedoc\Scramble\Attributes\Response as ScrambleResponse;

class DistrictController extends Controller
{
    /**
     * Menampilkan daftar seluruh kecamatan.
     *
     * Hak akses: Semua pengguna yang sudah login.
     */
    #[QueryParameter(
        'page',
        description: 'Nomor halaman data yang ingin ditampilkan.',
        type: 'integer',
        example: 1
    )]
    public function index()
    {
        return DistrictResource::collection(
            District::orderBy('code')->paginate(10)
        );
    }

    /**
     * Menampilkan daftar kecamatan berdasarkan kota.
     *
     * Hak akses: Semua pengguna yang sudah login.
     */
    #[QueryParameter(
        'page',
        description: 'Nomor halaman data yang ingin ditampilkan.',
        type: 'integer',
        example: 1
    )]
    public function byCity(City $city)
    {
        return DistrictResource::collection(
            $city->districts()->orderBy('code')->paginate(10)
        );
    }

    /**
     * Menambahkan data kecamatan baru.
     *
     * Hak akses: Admin dan Operator dengan izin manage-regions.
     *
     * @return DistrictResource
     */
    public function store(DistrictRequest $request)
    {
        $district = District::create($request->validated());

        return (new DistrictResource($district))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Menampilkan detail satu kecamatan.
     *
     * Hak akses: Semua pengguna yang sudah login.
     */
    public function show(District $district)
    {
        return new DistrictResource($district->load('city'));
    }

    /**
     * Memperbarui data kecamatan.
     *
     * Hak akses: Admin dan Operator dengan izin manage-regions.
     */
    public function update(DistrictRequest $request, District $district)
    {
        $district->update($request->validated());

        return new DistrictResource($district);
    }

    /**
     * Menghapus data kecamatan.
     *
     * Hak akses: Admin dan Operator dengan izin manage-regions.
     */
    public function destroy(District $district)
    {
        $district->delete();

        return response()->noContent();
    }

    /**
     * Memulihkan data kecamatan yang sudah dihapus.
     *
     * Kota induk harus dalam keadaan aktif.
     *
     * Hak akses: Pengguna dengan izin restore-regions.
     */
    #[ScrambleResponse(
        404,
        'Data kecamatan yang akan dipulihkan tidak ditemukan.',
        type: 'array{message:string}'
    )]
    #[ScrambleResponse(
        409,
        'Kecamatan tidak dapat dipulihkan karena kota induknya masih terhapus.',
        type: 'array{message:string}'
    )]
    public function restore(int $id)
    {
        $district = District::onlyTrashed()->findOrFail($id);

        abort_if(
            City::onlyTrashed()
                ->whereKey($district->city_id)
                ->exists(),
            409,
            'City is deleted.'
        );

        $district->restore();

        return new DistrictResource($district);
    }
}

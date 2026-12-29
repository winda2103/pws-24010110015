<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;
use Dedoc\Scramble\Attributes\QueryParameter;
use Dedoc\Scramble\Attributes\Response as ScrambleResponse;

class CityController extends Controller
{
    /**
     * Menampilkan daftar seluruh kota.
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
        return CityResource::collection(
            City::orderBy('code')->paginate(10)
        );
    }

    /**
     * Menampilkan daftar kota berdasarkan provinsi.
     *
     * Hak akses: Semua pengguna yang sudah login.
     */
    #[QueryParameter(
        'page',
        description: 'Nomor halaman data yang ingin ditampilkan.',
        type: 'integer',
        example: 1
    )]
    #[ScrambleResponse(
        404,
        'Provinsi tidak ditemukan.',
        type: 'array{message:string}'
    )]
    public function byProvince(Province $province)
    {
        return CityResource::collection(
            $province->cities()->orderBy('code')->paginate(10)
        );
    }

    /**
     * Menambahkan data kota baru.
     *
     * Hak akses: Admin dan Operator dengan izin manage-regions.
     *
     * @return CityResource
     */
    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        return (new CityResource($city))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Menampilkan detail satu kota.
     *
     * Hak akses: Semua pengguna yang sudah login.
     */
    #[ScrambleResponse(
        404,
        'Data kota tidak ditemukan.',
        type: 'array{message:string}'
    )]
    public function show(City $city)
    {
        return new CityResource($city->load('province'));
    }

    /**
     * Memperbarui data kota.
     *
     * Hak akses: Admin dan Operator dengan izin manage-regions.
     */
    #[ScrambleResponse(
        404,
        'Data kota yang akan diperbarui tidak ditemukan.',
        type: 'array{message:string}'
    )]
    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        return new CityResource($city);
    }

    /**
     * Menghapus data kota.
     *
     * Penghapusan ditolak jika kota masih memiliki kecamatan aktif.
     *
     * Hak akses: Admin dan Operator dengan izin manage-regions.
     */
    #[ScrambleResponse(
        404,
        'Data kota yang akan dihapus tidak ditemukan.',
        type: 'array{message:string}'
    )]
    #[ScrambleResponse(
        409,
        'Kota tidak dapat dihapus karena masih memiliki kecamatan.',
        type: 'array{message:string}'
    )]
    public function destroy(City $city)
    {
        abort_if(
            $city->districts()->exists(),
            409,
            'City still has districts.'
        );

        $city->delete();

        return response()->noContent();
    }

    /**
     * Memulihkan data kota yang sudah dihapus.
     *
     * Provinsi induk harus dalam keadaan aktif.
     *
     * Hak akses: Pengguna dengan izin restore-regions.
     */
    #[ScrambleResponse(
        404,
        'Data kota yang akan dipulihkan tidak ditemukan.',
        type: 'array{message:string}'
    )]
    #[ScrambleResponse(
        409,
        'Kota tidak dapat dipulihkan karena provinsi induknya masih terhapus.',
        type: 'array{message:string}'
    )]
    public function restore(int $id)
    {
        $city = City::onlyTrashed()->findOrFail($id);

        abort_if(
            Province::onlyTrashed()
                ->whereKey($city->province_id)
                ->exists(),
            409,
            'Province is deleted.'
        );

        $city->restore();

        return new CityResource($city);
    }
}

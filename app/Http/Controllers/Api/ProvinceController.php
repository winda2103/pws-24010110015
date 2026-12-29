<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProvinceRequest;
use App\Http\Resources\ProvinceResource;
use App\Models\Province;
use Dedoc\Scramble\Attributes\QueryParameter;
use Dedoc\Scramble\Attributes\Response as ScrambleResponse;

class ProvinceController extends Controller
{
    /**
     * Menampilkan daftar seluruh provinsi.
     *
     * Data ditampilkan sebanyak 10 data per halaman
     * dan diurutkan berdasarkan ID.
     *
     * Hak akses: Semua pengguna yang sudah login.
     */
    #[QueryParameter(
        'page',
        description: 'Nomor halaman data yang ingin ditampilkan.',
        type: 'integer',
        default: 1,
        example: 1
    )]
    public function index()
    {
        return ProvinceResource::collection(
            Province::orderBy('id')->paginate(10)
        );
    }

    /**
     * Menambahkan data provinsi baru.
     *
     * Hak akses: Admin dengan izin manage-provinces.
     */
    public function store(ProvinceRequest $request)
    {
        $province = Province::create($request->validated());

        return (new ProvinceResource($province))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Menampilkan detail satu provinsi.
     *
     * Hak akses: Semua pengguna yang sudah login.
     */
    #[ScrambleResponse(
        404,
        'Data provinsi tidak ditemukan.',
        type: 'array{message:string}'
    )]
    public function show(Province $province)
    {
        return new ProvinceResource($province);
    }

    /**
     * Memperbarui data provinsi.
     *
     * Hak akses: Admin dengan izin manage-provinces.
     */
    #[ScrambleResponse(
        404,
        'Data provinsi yang akan diperbarui tidak ditemukan.',
        type: 'array{message:string}'
    )]
    public function update(
        ProvinceRequest $request,
        Province $province
    ) {
        $province->update($request->validated());

        return new ProvinceResource($province);
    }

    /**
     * Menghapus data provinsi.
     *
     * Penghapusan ditolak apabila provinsi masih memiliki kota aktif.
     *
     * Hak akses: Admin dengan izin manage-provinces.
     */
    #[ScrambleResponse(
        404,
        'Data provinsi yang akan dihapus tidak ditemukan.',
        type: 'array{message:string}'
    )]
    #[ScrambleResponse(
        409,
        'Provinsi tidak dapat dihapus karena masih memiliki kota.',
        type: 'array{message:string}'
    )]
    public function destroy(Province $province)
    {
        abort_if(
            $province->cities()->exists(),
            409,
            'Province still has cities.'
        );

        $province->delete();

        return response()->noContent();
    }
}

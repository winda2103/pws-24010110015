<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MutationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $operator;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->operator = User::factory()->create([
            'role' => 'operator',
        ]);

        $this->user = User::factory()->create([
            'role' => 'user',
        ]);
    }

    private function createProvince(): Province
    {
        return Province::create([
            'code' => 'NTB',
            'name' => 'Nusa Tenggara Barat',
        ]);
    }

    private function createCity(Province $province): City
    {
        return City::create([
            'province_id' => $province->id,
            'code' => '5271',
            'name' => 'Mataram',
        ]);
    }

    private function createDistrict(City $city): District
    {
        return District::create([
            'city_id' => $city->id,
            'code' => '527101',
            'name' => 'Ampenan',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | M1 - can:manage-regions
    |--------------------------------------------------------------------------
    */

    public function test_user_biasa_tidak_boleh_menulis_city_dan_district(): void
    {
        $province = $this->createProvince();
        $city = $this->createCity($province);
        $district = $this->createDistrict($city);

        $this->actingAs($this->user, 'api')
            ->patchJson("/api/cities/{$city->id}", [
                'name' => 'Kota Mataram Baru',
            ])
            ->assertForbidden();

        $this->actingAs($this->user, 'api')
            ->patchJson("/api/districts/{$district->id}", [
                'name' => 'Ampenan Baru',
            ])
            ->assertForbidden();
    }

    /*
    |--------------------------------------------------------------------------
    | M2 - can:restore-regions
    |--------------------------------------------------------------------------
    */

    public function test_user_biasa_tidak_boleh_restore_city_dan_district(): void
    {
        $province = $this->createProvince();

        $city = $this->createCity($province);
        $city->delete();

        $activeCity = City::create([
            'province_id' => $province->id,
            'code' => '5272',
            'name' => 'Bima',
        ]);

        $district = $this->createDistrict($activeCity);
        $district->delete();

        $this->actingAs($this->user, 'api')
            ->postJson("/api/cities/{$city->id}/restore")
            ->assertForbidden();

        $this->actingAs($this->user, 'api')
            ->postJson("/api/districts/{$district->id}/restore")
            ->assertForbidden();
    }

    /*
    |--------------------------------------------------------------------------
    | M3 - HTTP 409 tidak boleh berubah menjadi 400
    |--------------------------------------------------------------------------
    */

    public function test_hapus_province_dengan_city_mengembalikan_409(): void
    {
        $province = $this->createProvince();
        $this->createCity($province);

        $this->actingAs($this->admin, 'api')
            ->deleteJson("/api/provinces/{$province->id}")
            ->assertStatus(409);
    }

    public function test_hapus_city_dengan_district_mengembalikan_409(): void
    {
        $province = $this->createProvince();
        $city = $this->createCity($province);
        $this->createDistrict($city);

        $this->actingAs($this->admin, 'api')
            ->deleteJson("/api/cities/{$city->id}")
            ->assertStatus(409);
    }

    /*
    |--------------------------------------------------------------------------
    | M4 - auth:api harus melindungi endpoint wilayah
    |--------------------------------------------------------------------------
    */

    public function test_semua_endpoint_daftar_wilayah_mewajibkan_login(): void
    {
        $this->getJson('/api/provinces')
            ->assertUnauthorized();

        $this->getJson('/api/cities')
            ->assertUnauthorized();

        $this->getJson('/api/districts')
            ->assertUnauthorized();
    }

    public function test_endpoint_wilayah_berjenjang_mewajibkan_login(): void
    {
        $this->getJson('/api/provinces/1/cities')
            ->assertUnauthorized();

        $this->getJson('/api/cities/1/districts')
            ->assertUnauthorized();
    }
}


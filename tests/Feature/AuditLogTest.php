<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $operator;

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

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->operator = User::factory()->create([
            'role' => 'operator',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TEST UPDATED
    |--------------------------------------------------------------------------
    */

    public function test_perubahan_province_tercatat_di_audit_log(): void
    {
        $province = $this->createProvince();
        $log = $this->captureLog('audit');

        $this->actingAs($this->admin, 'api')
            ->patchJson("/api/provinces/{$province->id}", [
                'name' => 'NTB Baru',
            ])
            ->assertOk();

        $lines = $this->logLines($log);

        $this->assertCount(1, $lines);
        $this->assertSame('province.updated', $lines[0]['message']);
        $this->assertSame($this->admin->id, $lines[0]['context']['user_id']);
        $this->assertSame($province->id, $lines[0]['context']['id']);
        $this->assertSame(
            'Nusa Tenggara Barat',
            $lines[0]['context']['changes']['name']['old']
        );
        $this->assertSame(
            'NTB Baru',
            $lines[0]['context']['changes']['name']['new']
        );
    }

    public function test_perubahan_city_tercatat_di_audit_log(): void
    {
        $province = $this->createProvince();
        $city = $this->createCity($province);
        $log = $this->captureLog('audit');

        $this->actingAs($this->operator, 'api')
            ->patchJson("/api/cities/{$city->id}", [
                'name' => 'Kota Mataram',
            ])
            ->assertOk();

        $lines = $this->logLines($log);

        $this->assertCount(1, $lines);
        $this->assertSame('city.updated', $lines[0]['message']);
        $this->assertSame($this->operator->id, $lines[0]['context']['user_id']);
        $this->assertSame($city->id, $lines[0]['context']['id']);
        $this->assertSame(
            'Mataram',
            $lines[0]['context']['changes']['name']['old']
        );
        $this->assertSame(
            'Kota Mataram',
            $lines[0]['context']['changes']['name']['new']
        );
    }

    public function test_perubahan_district_tercatat_di_audit_log(): void
    {
        $province = $this->createProvince();
        $city = $this->createCity($province);
        $district = $this->createDistrict($city);
        $log = $this->captureLog('audit');

        $this->actingAs($this->operator, 'api')
            ->patchJson("/api/districts/{$district->id}", [
                'name' => 'Ampenan Baru',
            ])
            ->assertOk();

        $lines = $this->logLines($log);

        $this->assertCount(1, $lines);
        $this->assertSame('district.updated', $lines[0]['message']);
        $this->assertSame($this->operator->id, $lines[0]['context']['user_id']);
        $this->assertSame($district->id, $lines[0]['context']['id']);
        $this->assertSame(
            'Ampenan',
            $lines[0]['context']['changes']['name']['old']
        );
        $this->assertSame(
            'Ampenan Baru',
            $lines[0]['context']['changes']['name']['new']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | TEST CREATED
    |--------------------------------------------------------------------------
    */

    public function test_pembuatan_province_tercatat_di_audit_log(): void
    {
        $log = $this->captureLog('audit');
        $province = $this->createProvince();
        $lines = $this->logLines($log);

        $this->assertCount(1, $lines);
        $this->assertSame('province.created', $lines[0]['message']);
        $this->assertNull($lines[0]['context']['user_id']);
        $this->assertSame($province->id, $lines[0]['context']['id']);
        $this->assertNull($lines[0]['context']['changes']['code']['old']);
        $this->assertSame('NTB', $lines[0]['context']['changes']['code']['new']);
        $this->assertNull($lines[0]['context']['changes']['name']['old']);
        $this->assertSame(
            'Nusa Tenggara Barat',
            $lines[0]['context']['changes']['name']['new']
        );
    }

    public function test_pembuatan_city_tercatat_di_audit_log(): void
    {
        $province = $this->createProvince();
        $log = $this->captureLog('audit');
        $city = $this->createCity($province);
        $lines = $this->logLines($log);

        $this->assertCount(1, $lines);
        $this->assertSame('city.created', $lines[0]['message']);
        $this->assertNull($lines[0]['context']['user_id']);
        $this->assertSame($city->id, $lines[0]['context']['id']);
        $this->assertNull($lines[0]['context']['changes']['province_id']['old']);
        $this->assertSame(
            $province->id,
            $lines[0]['context']['changes']['province_id']['new']
        );
        $this->assertNull($lines[0]['context']['changes']['code']['old']);
        $this->assertSame('5271', $lines[0]['context']['changes']['code']['new']);
        $this->assertNull($lines[0]['context']['changes']['name']['old']);
        $this->assertSame(
            'Mataram',
            $lines[0]['context']['changes']['name']['new']
        );
    }

    public function test_pembuatan_district_tercatat_di_audit_log(): void
    {
        $province = $this->createProvince();
        $city = $this->createCity($province);
        $log = $this->captureLog('audit');
        $district = $this->createDistrict($city);
        $lines = $this->logLines($log);

        $this->assertCount(1, $lines);
        $this->assertSame('district.created', $lines[0]['message']);
        $this->assertNull($lines[0]['context']['user_id']);
        $this->assertSame($district->id, $lines[0]['context']['id']);
        $this->assertNull($lines[0]['context']['changes']['city_id']['old']);
        $this->assertSame(
            $city->id,
            $lines[0]['context']['changes']['city_id']['new']
        );
        $this->assertNull($lines[0]['context']['changes']['code']['old']);
        $this->assertSame('527101', $lines[0]['context']['changes']['code']['new']);
        $this->assertNull($lines[0]['context']['changes']['name']['old']);
        $this->assertSame(
            'Ampenan',
            $lines[0]['context']['changes']['name']['new']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | TEST DELETED
    |--------------------------------------------------------------------------
    */

    public function test_penghapusan_province_tercatat_di_audit_log(): void
    {
        $province = $this->createProvince();
        $log = $this->captureLog('audit');

        $this->actingAs($this->admin, 'api')
            ->deleteJson("/api/provinces/{$province->id}")
            ->assertNoContent();

        $lines = $this->logLines($log);

        $this->assertCount(1, $lines);
        $this->assertSame('province.deleted', $lines[0]['message']);
        $this->assertSame($this->admin->id, $lines[0]['context']['user_id']);
        $this->assertSame($province->id, $lines[0]['context']['id']);
        $this->assertSame('NTB', $lines[0]['context']['changes']['code']['old']);
        $this->assertNull($lines[0]['context']['changes']['code']['new']);
        $this->assertSame(
            'Nusa Tenggara Barat',
            $lines[0]['context']['changes']['name']['old']
        );
        $this->assertNull($lines[0]['context']['changes']['name']['new']);
    }

    public function test_penghapusan_city_tercatat_di_audit_log(): void
    {
        $province = $this->createProvince();
        $city = $this->createCity($province);
        $log = $this->captureLog('audit');

        $this->actingAs($this->admin, 'api')
            ->deleteJson("/api/cities/{$city->id}")
            ->assertNoContent();

        $lines = $this->logLines($log);

        $this->assertCount(1, $lines);
        $this->assertSame('city.deleted', $lines[0]['message']);
        $this->assertSame($this->admin->id, $lines[0]['context']['user_id']);
        $this->assertSame($city->id, $lines[0]['context']['id']);
        $this->assertSame(
            'Mataram',
            $lines[0]['context']['changes']['name']['old']
        );
        $this->assertNull($lines[0]['context']['changes']['name']['new']);
    }

    public function test_penghapusan_district_tercatat_di_audit_log(): void
    {
        $province = $this->createProvince();
        $city = $this->createCity($province);
        $district = $this->createDistrict($city);
        $log = $this->captureLog('audit');

        $this->actingAs($this->admin, 'api')
            ->deleteJson("/api/districts/{$district->id}")
            ->assertNoContent();

        $lines = $this->logLines($log);

        $this->assertCount(1, $lines);
        $this->assertSame('district.deleted', $lines[0]['message']);
        $this->assertSame($this->admin->id, $lines[0]['context']['user_id']);
        $this->assertSame($district->id, $lines[0]['context']['id']);
        $this->assertSame(
            'Ampenan',
            $lines[0]['context']['changes']['name']['old']
        );
        $this->assertNull($lines[0]['context']['changes']['name']['new']);
    }

    /*
    |--------------------------------------------------------------------------
    | TEST RESTORED
    |--------------------------------------------------------------------------
    */

    public function test_restore_city_mencatat_tepat_satu_baris_audit_log(): void
    {
        $province = $this->createProvince();
        $city = $this->createCity($province);

        $city->delete();

        $log = $this->captureLog('audit');

        $this->actingAs($this->admin, 'api')
            ->postJson("/api/cities/{$city->id}/restore")
            ->assertOk();

        $lines = $this->logLines($log);

        $this->assertCount(1, $lines);
        $this->assertSame('city.restored', $lines[0]['message']);
        $this->assertSame($this->admin->id, $lines[0]['context']['user_id']);
        $this->assertSame($city->id, $lines[0]['context']['id']);
        $this->assertNull($lines[0]['context']['changes']['code']['old']);
        $this->assertSame(
            '5271',
            $lines[0]['context']['changes']['code']['new']
        );
        $this->assertNull($lines[0]['context']['changes']['name']['old']);
        $this->assertSame(
            'Mataram',
            $lines[0]['context']['changes']['name']['new']
        );
    }

    public function test_restore_district_mencatat_tepat_satu_baris_audit_log(): void
    {
        $province = $this->createProvince();
        $city = $this->createCity($province);
        $district = $this->createDistrict($city);

        $district->delete();

        $log = $this->captureLog('audit');

        $this->actingAs($this->admin, 'api')
            ->postJson("/api/districts/{$district->id}/restore")
            ->assertOk();

        $lines = $this->logLines($log);

        $this->assertCount(1, $lines);
        $this->assertSame('district.restored', $lines[0]['message']);
        $this->assertSame($this->admin->id, $lines[0]['context']['user_id']);
        $this->assertSame($district->id, $lines[0]['context']['id']);
        $this->assertNull($lines[0]['context']['changes']['code']['old']);
        $this->assertSame(
            '527101',
            $lines[0]['context']['changes']['code']['new']
        );
        $this->assertNull($lines[0]['context']['changes']['name']['old']);
        $this->assertSame(
            'Ampenan',
            $lines[0]['context']['changes']['name']['new']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | TEST AUTHENTICATION
    |--------------------------------------------------------------------------
    */

    public function test_request_tanpa_autentikasi_ditolak_dan_tidak_mencatat_audit_log(): void
    {
        $this->createProvince();
        $log = $this->captureLog('audit');

        $this->getJson('/api/provinces')
            ->assertUnauthorized();

        $lines = $this->logLines($log);

        $this->assertCount(0, $lines);
    }
}

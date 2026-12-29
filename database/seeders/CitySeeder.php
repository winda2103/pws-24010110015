<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $province = Province::where('code', 'BANTEN')->firstOrFail();

        City::updateOrCreate(
            ['code' => '3671'],
            [
                'province_id' => $province->id,
                'name' => 'Kota Tangerang',
            ]
        );

        City::updateOrCreate(
            ['code' => '3672'],
            [
                'province_id' => $province->id,
                'name' => 'Kota Cilegon',
            ]
        );

        City::updateOrCreate(
            ['code' => '3673'],
            [
                'province_id' => $province->id,
                'name' => 'Kota Serang',
            ]
        );

        City::updateOrCreate(
            ['code' => '3674'],
            [
                'province_id' => $province->id,
                'name' => 'Kota Tangerang Selatan',
            ]
        );
    }
}
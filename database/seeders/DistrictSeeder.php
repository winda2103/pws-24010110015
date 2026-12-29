<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $districts = [
            [
                'city_code' => '3671',
                'data' => [
                    ['code' => '367101', 'name' => 'Tangerang'],
                    ['code' => '367102', 'name' => 'Cipondoh'],
                ],
            ],
            [
                'city_code' => '3672',
                'data' => [
                    ['code' => '367201', 'name' => 'Cilegon'],
                    ['code' => '367202', 'name' => 'Citangkil'],
                ],
            ],
            [
                'city_code' => '3673',
                'data' => [
                    ['code' => '367301', 'name' => 'Serang'],
                    ['code' => '367302', 'name' => 'Kasemen'],
                ],
            ],
            [
                'city_code' => '3674',
                'data' => [
                    ['code' => '367401', 'name' => 'Serpong'],
                    ['code' => '367402', 'name' => 'Ciputat'],
                ],
            ],
        ];

        foreach ($districts as $item) {
            $city = City::where('code', $item['city_code'])->first();

            if (! $city) {
                continue;
            }

            foreach ($item['data'] as $district) {
                District::updateOrCreate(
                    ['code' => $district['code']],
                    [
                        'city_id' => $city->id,
                        'name' => $district['name'],
                    ]
                );
            }
        }
    }
}
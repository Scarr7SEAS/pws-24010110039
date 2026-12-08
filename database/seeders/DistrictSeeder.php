<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            '12.71' => [
                ['code' => '12.71.01', 'name' => 'Medan Kota'],
                ['code' => '12.71.02', 'name' => 'Medan Sunggal'],
            ],
            '12.75' => [
                ['code' => '12.75.01', 'name' => 'Binjai Utara'],
                ['code' => '12.75.02', 'name' => 'Binjai Kota'],
            ],
            '12.07' => [
                ['code' => '12.07.01', 'name' => 'Gunung Meriah'],
                ['code' => '12.07.02', 'name' => 'Tanjung Morawa'],
            ],
            '12.01' => [
                ['code' => '12.01.01', 'name' => 'Barus'],
                ['code' => '12.01.02', 'name' => 'Sorkam'],
            ],
        ];

        foreach ($data as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($districts as $district) {
                District::create([
                    'city_id' => $city->id,
                    'code' => $district['code'],
                    'name' => $district['name'],
                ]);
            }
        }
    }
}

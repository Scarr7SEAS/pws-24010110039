<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'SUMUT')->firstOrFail();

        $cities = [
            ['code' => '12.71', 'name' => 'Kota Medan'],
            ['code' => '12.75', 'name' => 'Kota Binjai'],
            ['code' => '12.07', 'name' => 'Kabupaten Deli Serdang'],
            ['code' => '12.01', 'name' => 'Kabupaten Tapanuli Tengah'],
        ];

        foreach ($cities as $city) {
            City::create([
                'province_id' => $province->id,
                'code' => $city['code'],
                'name' => $city['name'],
            ]);
        }
    }
}

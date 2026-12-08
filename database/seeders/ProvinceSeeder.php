<?php

namespace Database\Seeders;

use App\Models\Province;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Province::create(['code' => 'NTB', 'name' => 'Nusa Tenggara Barat']);
        Province::create(['code' => 'NTT', 'name' => 'Nusa Tenggara Timur']);
        Province::create(['code' => 'SUMUT', 'name' => 'Sumatera Utara']);

    }
}

<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $district = District::firstOrCreate(['name' => 'Khulna']);
        City::firstOrCreate(['name' => 'Khulna', 'district_id' => $district->id]);
    }
}

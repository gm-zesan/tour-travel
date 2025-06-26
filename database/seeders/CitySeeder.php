<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cityjson = File::get("database/data/cities.json");
        $citiesData = json_decode($cityjson, true);

        foreach ($citiesData['data'] as $city) {
            DB::table('cities')->insert([
                'country_id' => $city['country_id'],
                'name' => $city['name'],
                'state_name' => $city['state_name'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

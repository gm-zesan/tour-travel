<?php

namespace Database\Seeders;

use App\Models\Place;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $places = array(
            array('id' => '1','name' => 'Makkah','country_id' => '682','city_id' => '266','created_at' => '2024-04-06 08:23:29','updated_at' => '2024-04-06 08:23:29'),
            array('id' => '2','name' => 'Madinah','country_id' => '682','city_id' => '85','created_at' => '2024-04-06 08:23:29','updated_at' => '2024-04-06 08:23:29'),
            array('id' => '3','name' => 'Dhaka','country_id' => '50','city_id' => '52','created_at' => '2024-04-06 08:23:29','updated_at' => '2024-04-06 08:23:29'),
            array('id' => '4','name' => 'Oman Future City','country_id' => '512','city_id' => '466','created_at' => '2024-07-25 08:55:59','updated_at' => '2024-07-25 08:55:59'),
            array('id' => '5','name' => 'Muscat','country_id' => '512','city_id' => '476','created_at' => '2024-07-25 08:56:26','updated_at' => '2024-07-25 08:56:26')
        );

        foreach ($places as $place) {
            Place::create($place);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Airport;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AirportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $airports = array(
            array('id' => '1','name' => 'DAC - Hazrat Shahjalal Int Airport - Dhaka','country_id' => '50','created_at' => '2024-04-06 08:50:22','updated_at' => '2024-07-25 08:47:22'),
            array('id' => '2','name' => 'JED - King Abdulaziz Int Airport - Jeddah','country_id' => '682','created_at' => '2024-04-06 08:50:33','updated_at' => '2024-07-25 08:47:32'),
            array('id' => '3','name' => 'RUH - King Khalid Int Airport - Riyadh','country_id' => '682','created_at' => '2024-04-06 08:50:46','updated_at' => '2024-07-25 08:47:41'),
            array('id' => '4','name' => 'MND - Prince Mohammed Bin Abdulaziz Int Airport - Medina','country_id' => '682','created_at' => '2024-07-25 08:38:05','updated_at' => '2024-07-25 08:47:52'),
            array('id' => '5','name' => 'CGP - Shah Amanat Int Airport - Chattogram','country_id' => '50','created_at' => '2024-07-25 08:45:09','updated_at' => '2024-07-25 08:48:02')
        );

        foreach ($airports as $airport) {
            Airport::create($airport);
        }
    }
}

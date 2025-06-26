<?php

namespace Database\Seeders;

use App\Models\TransportType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransportTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
    */
    public function run(): void
    {
        $transport_types = array(
            array('id' => '1','name' => 'Bus (52 Seat, AC)','number' => '1234','capacity' => '52', 'extra_seat' => '2', 'no_of_column' => '4','description' => 'This is a extra-large size Bus','created_at' => '2024-07-25 08:03:03','updated_at' => '2024-07-26 14:03:20'),
            array('id' => '2','name' => 'Bus (42 Seat, AC)','number' => '1235','capacity' => '40', 'extra_seat' => '2', 'no_of_column' => '4','description' => 'This is a large size Bus','created_at' => '2024-07-25 08:03:03','updated_at' => '2024-07-26 14:03:54'),
            array('id' => '3','name' => 'Bus (36 Seat, Non-AC)','number' => '1236','capacity' => '36', 'extra_seat' => '0', 'no_of_column' => '4','description' => 'This is a medium size Bus','created_at' => '2024-07-25 08:03:03','updated_at' => '2024-07-26 14:04:07'),
            array('id' => '4','name' => 'MiniBus (28 Seat)','number' => '5432','capacity' => '24', 'extra_seat' => '2', 'no_of_column' => '4','description' => 'This is a Minibus','created_at' => '2024-07-25 08:03:03','updated_at' => '2024-07-26 14:04:27'),
            array('id' => '5','name' => 'MicroBus (16 Seat, AC)','number' => '4321','capacity' => '15', 'extra_seat' => '1', 'no_of_column' => '3','description' => 'This is a Microbus','created_at' => '2024-07-25 08:03:03','updated_at' => '2024-07-26 14:04:52'),
            array('id' => '6','name' => 'Van','number' => '9876','capacity' => '14', 'extra_seat' => '1', 'no_of_column' => '2','description' => 'This is a van','created_at' => '2024-07-25 08:03:03','updated_at' => '2024-07-25 08:03:03'),
            array('id' => '7','name' => 'Private Car','number' => '5678','capacity' => '4', 'extra_seat' => '1', 'no_of_column' => '2','description' => 'This is a Private Car','created_at' => '2024-07-25 08:03:03','updated_at' => '2024-07-25 08:03:03'),
            array('id' => '8','name' => 'MiniBus (12 Seat, Non-AC)','number' => 'SAD325132','capacity' => '12', 'extra_seat' => '1', 'no_of_column' => '3','description' => 'MiniBus','created_at' => '2024-07-25 09:04:03','updated_at' => '2024-07-26 14:05:18')
        );

        foreach ($transport_types as $transport_type) {
            TransportType::create($transport_type);
        }
    }
}

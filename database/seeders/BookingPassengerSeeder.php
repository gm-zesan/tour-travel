<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookingPassengerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $booking_passenger = array(
            array('id' => '1','booking_id' => '1','passenger_id' => '5','created_at' => '2024-07-25 14:43:21','updated_at' => '2024-07-25 14:43:21'),
            array('id' => '2','booking_id' => '2','passenger_id' => '6','created_at' => '2024-07-25 18:19:28','updated_at' => '2024-07-25 18:19:28'),
            array('id' => '3','booking_id' => '2','passenger_id' => '3','created_at' => '2024-07-25 18:19:28','updated_at' => '2024-07-25 18:19:28'),
            array('id' => '4','booking_id' => '3','passenger_id' => '4','created_at' => '2024-07-25 18:27:29','updated_at' => '2024-07-25 18:27:29'),
            array('id' => '5','booking_id' => '4','passenger_id' => '1','created_at' => '2024-07-25 18:51:17','updated_at' => '2024-07-25 18:51:17'),
            array('id' => '6','booking_id' => '4','passenger_id' => '5','created_at' => '2024-07-25 18:51:17','updated_at' => '2024-07-25 18:51:17'),
            array('id' => '7','booking_id' => '5','passenger_id' => '2','created_at' => '2024-07-25 19:03:20','updated_at' => '2024-07-25 19:03:20'),
            array('id' => '8','booking_id' => '6','passenger_id' => '1','created_at' => '2024-07-26 10:51:27','updated_at' => '2024-07-26 10:51:27'),
            array('id' => '9','booking_id' => '6','passenger_id' => '2','created_at' => '2024-07-26 10:51:27','updated_at' => '2024-07-26 10:51:27'),
            array('id' => '10','booking_id' => '6','passenger_id' => '3','created_at' => '2024-07-26 10:51:27','updated_at' => '2024-07-26 10:51:27'),
            array('id' => '11','booking_id' => '7','passenger_id' => '1','created_at' => '2024-07-26 12:14:06','updated_at' => '2024-07-26 12:14:06'),
            array('id' => '12','booking_id' => '7','passenger_id' => '2','created_at' => '2024-07-26 12:14:06','updated_at' => '2024-07-26 12:14:06')
        );

        foreach ($booking_passenger as $passenger) {
            DB::table('booking_passenger')->insert($passenger);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookingAirlineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $booking_airline = array(
            array('id' => '1', 'booking_id' => '8', 'airline_id' => '2', 'airline_type' => 'departure', 'created_at' => '2024-08-14 10:13:08', 'updated_at' => '2024-08-14 10:13:08'),
            array('id' => '2', 'booking_id' => '8', 'airline_id' => '5', 'airline_type' => 'departure', 'created_at' => '2024-08-14 10:13:08', 'updated_at' => '2024-08-14 10:13:08'),
            array('id' => '3', 'booking_id' => '8', 'airline_id' => '3', 'airline_type' => 'arrival', 'created_at' => '2024-08-14 10:13:08', 'updated_at' => '2024-08-14 10:13:08'),
            array('id' => '4', 'booking_id' => '8', 'airline_id' => '6', 'airline_type' => 'arrival', 'created_at' => '2024-08-14 10:13:08', 'updated_at' => '2024-08-14 10:13:08')
        );

        foreach ($booking_airline as $booking_airline) {
            DB::table('booking_airline')->insert($booking_airline);
        }
    }
}

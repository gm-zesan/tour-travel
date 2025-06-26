<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookingHotelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $booking_hotel = array(
            array('id' => '1', 'booking_id' => '8', 'hotel_id' => '2', 'location_id' => '1', 'room_type_id' => '4', 'room_no' => '502', 'person_per_room' => '1', 'hotel_cost' => '3000.00', 'hotel_person_count' => NULL, 'hotel_description' => 'DtvO2DPArk', 'created_at' => '2024-08-14 10:13:08', 'updated_at' => '2024-08-14 10:13:08'),
            array('id' => '2', 'booking_id' => '8', 'hotel_id' => '3', 'location_id' => '2', 'room_type_id' => '3', 'room_no' => '256', 'person_per_room' => '1', 'hotel_cost' => '2000.00', 'hotel_person_count' => NULL, 'hotel_description' => 'kjbji', 'created_at' => '2024-08-14 10:13:08', 'updated_at' => '2024-08-14 10:13:08')
        );

        foreach ($booking_hotel as $booking) {
            DB::table('booking_hotel')->insert($booking);
        }
    }
}

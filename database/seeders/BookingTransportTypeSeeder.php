<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookingTransportTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $booking_transport_type = array(
            array('id' => '1', 'booking_id' => '1', 'transport_type_id' => '2', 'transport_title' => NULL, 'transport_from' => NULL, 'transport_to' => NULL, 'seat_number' => 'A1, A2, A3, D4', 'transport_cost' => NULL, 'transport_person_count' => NULL, 'transport_description' => NULL, 'created_at' => '2024-07-25 18:52:40', 'updated_at' => '2024-07-25 18:52:40'),
            array('id' => '2', 'booking_id' => '1', 'transport_type_id' => '3', 'transport_title' => NULL, 'transport_from' => NULL, 'transport_to' => NULL, 'seat_number' => 'B1, B2, B3', 'transport_cost' => NULL, 'transport_person_count' => NULL, 'transport_description' => NULL, 'created_at' => '2024-07-26 08:25:20', 'updated_at' => '2024-07-26 08:25:20'),
            array('id' => '3', 'booking_id' => '1', 'transport_type_id' => '5', 'transport_title' => NULL, 'transport_from' => NULL, 'transport_to' => NULL, 'seat_number' => 'C1, C2, C3', 'transport_cost' => NULL, 'transport_person_count' => NULL, 'transport_description' => NULL, 'created_at' => '2024-07-26 09:28:10', 'updated_at' => '2024-07-26 09:28:10'),
            array('id' => '4', 'booking_id' => '7', 'transport_type_id' => '2', 'transport_title' => NULL, 'transport_from' => NULL, 'transport_to' => NULL, 'seat_number' => 'D2, D3, E3, F3, G2, H2, H3, I3', 'transport_cost' => NULL, 'transport_person_count' => NULL, 'transport_description' => NULL, 'created_at' => '2024-07-27 12:03:52', 'updated_at' => '2024-07-27 12:03:52'),
            array('id' => '5', 'booking_id' => '7', 'transport_type_id' => '3', 'transport_title' => NULL, 'transport_from' => NULL, 'transport_to' => NULL, 'seat_number' => 'C2, D2, E2', 'transport_cost' => NULL, 'transport_person_count' => NULL, 'transport_description' => NULL, 'created_at' => '2024-07-27 12:03:52', 'updated_at' => '2024-07-27 12:03:52'),
            array('id' => '6', 'booking_id' => '7', 'transport_type_id' => '5', 'transport_title' => NULL, 'transport_from' => NULL, 'transport_to' => NULL, 'seat_number' => 'D2, E1, E3', 'transport_cost' => NULL, 'transport_person_count' => NULL, 'transport_description' => NULL, 'created_at' => '2024-07-27 12:03:52', 'updated_at' => '2024-07-27 12:03:52'),
            array('id' => '7', 'booking_id' => '8', 'transport_type_id' => '2', 'transport_title' => 'Makkah', 'transport_from' => '1', 'transport_to' => '2', 'seat_number' => 'A3', 'transport_cost' => '2000.00', 'transport_person_count' => NULL, 'transport_description' => 'In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before the final copy is available.', 'created_at' => '2024-08-14 10:13:08', 'updated_at' => '2024-08-14 10:13:08'),
            array('id' => '8', 'booking_id' => '8', 'transport_type_id' => '5', 'transport_title' => 'Madinah', 'transport_from' => '2', 'transport_to' => '1', 'seat_number' => 'S2', 'transport_cost' => '4500.00', 'transport_person_count' => NULL, 'transport_description' => 'njnhu', 'created_at' => '2024-08-14 10:13:08', 'updated_at' => '2024-08-14 10:13:08')
        );

        foreach ($booking_transport_type as $data) {
            DB::table('booking_transport_type')->insert([
                'id' => $data['id'],
                'booking_id' => $data['booking_id'],
                'transport_type_id' => $data['transport_type_id'],
                'seat_number' => $data['seat_number'],
                'created_at' => $data['created_at'],
                'updated_at' => $data['updated_at'],
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HotelRoomTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hotel_room_type = array(
            array('hotel_id' => '1','room_type_id' => '1'),
            array('hotel_id' => '1','room_type_id' => '2'),
            array('hotel_id' => '1','room_type_id' => '3'),
            array('hotel_id' => '1','room_type_id' => '4'),
            array('hotel_id' => '1','room_type_id' => '5'),
            array('hotel_id' => '1','room_type_id' => '6'),
            array('hotel_id' => '1','room_type_id' => '7'),
            array('hotel_id' => '1','room_type_id' => '8'),
            array('hotel_id' => '1','room_type_id' => '9'),
            array('hotel_id' => '1','room_type_id' => '10'),
            array('hotel_id' => '1','room_type_id' => '11'),
            array('hotel_id' => '1','room_type_id' => '12'),
            array('hotel_id' => '1','room_type_id' => '13'),
            array('hotel_id' => '1','room_type_id' => '14'),
            array('hotel_id' => '1','room_type_id' => '15'),
            array('hotel_id' => '1','room_type_id' => '16'),
            array('hotel_id' => '1','room_type_id' => '17'),
            array('hotel_id' => '1','room_type_id' => '18'),
            array('hotel_id' => '1','room_type_id' => '19'),
            array('hotel_id' => '1','room_type_id' => '20'),

            array('hotel_id' => '2','room_type_id' => '1'),
            array('hotel_id' => '2','room_type_id' => '2'),
            array('hotel_id' => '2','room_type_id' => '3'),
            array('hotel_id' => '2','room_type_id' => '4'),
            array('hotel_id' => '2','room_type_id' => '5'),
            array('hotel_id' => '2','room_type_id' => '6'),
            array('hotel_id' => '2','room_type_id' => '7'),
            array('hotel_id' => '2','room_type_id' => '8'),
            array('hotel_id' => '2','room_type_id' => '9'),
            array('hotel_id' => '2','room_type_id' => '10'),
            array('hotel_id' => '2','room_type_id' => '11'),
            array('hotel_id' => '2','room_type_id' => '12'),
            array('hotel_id' => '2','room_type_id' => '13'),
            array('hotel_id' => '2','room_type_id' => '14'),
            array('hotel_id' => '2','room_type_id' => '15'),
            array('hotel_id' => '2','room_type_id' => '16'),
            array('hotel_id' => '2','room_type_id' => '17'),
            array('hotel_id' => '2','room_type_id' => '18'),
            array('hotel_id' => '2','room_type_id' => '19'),
            array('hotel_id' => '2','room_type_id' => '20'),

            array('hotel_id' => '3','room_type_id' => '1'),
            array('hotel_id' => '3','room_type_id' => '2'),
            array('hotel_id' => '3','room_type_id' => '3'),
            array('hotel_id' => '3','room_type_id' => '4'),
            array('hotel_id' => '3','room_type_id' => '5'),
            array('hotel_id' => '3','room_type_id' => '6'),
            array('hotel_id' => '3','room_type_id' => '7'),
            array('hotel_id' => '3','room_type_id' => '8'),
            array('hotel_id' => '3','room_type_id' => '9'),
            array('hotel_id' => '3','room_type_id' => '10'),
            array('hotel_id' => '3','room_type_id' => '11'),
            array('hotel_id' => '3','room_type_id' => '12'),
            array('hotel_id' => '3','room_type_id' => '13'),
            array('hotel_id' => '3','room_type_id' => '14'),
            array('hotel_id' => '3','room_type_id' => '15'),
            array('hotel_id' => '3','room_type_id' => '16'),
            array('hotel_id' => '3','room_type_id' => '17'),
            array('hotel_id' => '3','room_type_id' => '18'),
            array('hotel_id' => '3','room_type_id' => '19'),
            array('hotel_id' => '3','room_type_id' => '20'),

            array('hotel_id' => '4','room_type_id' => '1'),
            array('hotel_id' => '4','room_type_id' => '2'),
            array('hotel_id' => '4','room_type_id' => '3'),
            array('hotel_id' => '4','room_type_id' => '4'),
        );

        foreach ($hotel_room_type as $room_type) {
            DB::table('hotel_room_type')->insert($room_type);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Passenger;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PassengerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $passengers = array(
            array('id' => 1, 'reference' => 1, 'contact_book_id' => 15, 'type' => 'adult', 'passport_no' => 'A1234567', 'nid_front_image' => NULL, 'nid_back_image' => NULL),
            array('id' => 2, 'reference' => 3, 'contact_book_id' => 16, 'type' => 'child', 'passport_no' => 'B2345678', 'nid_front_image' => NULL, 'nid_back_image' => NULL),
            array('id' => 3, 'reference' => 5, 'contact_book_id' => 17, 'type' => 'infant', 'passport_no' => 'C3456789', 'nid_front_image' => NULL, 'nid_back_image' => NULL),
            array('id' => 4, 'reference' => 7, 'contact_book_id' => 18, 'type' => 'adult', 'passport_no' => 'D4567890', 'nid_front_image' => NULL, 'nid_back_image' => NULL),
            array('id' => 5, 'reference' => 9, 'contact_book_id' => 19, 'type' => 'child', 'passport_no' => 'E5678901', 'nid_front_image' => NULL, 'nid_back_image' => NULL),
            array('id' => 6, 'reference' => 11, 'contact_book_id' => 20, 'type' => 'infant', 'passport_no' => 'F6789012', 'nid_front_image' => NULL, 'nid_back_image' => NULL),
            array('id' => 7, 'reference' => 13, 'contact_book_id' => 21, 'type' => 'adult', 'passport_no' => 'G7890123', 'nid_front_image' => NULL, 'nid_back_image' => NULL),
            array('id' => 8, 'reference' => 15, 'contact_book_id' => 22, 'type' => 'child', 'passport_no' => 'H8901234', 'nid_front_image' => NULL, 'nid_back_image' => NULL),
            array('id' => 9, 'reference' => 17, 'contact_book_id' => 23, 'type' => 'infant', 'passport_no' => 'I9012345', 'nid_front_image' => NULL, 'nid_back_image' => NULL),
            array('id' => 10, 'reference' => 19, 'contact_book_id' => 24, 'type' => 'adult', 'passport_no' => 'J0123456', 'nid_front_image' => NULL, 'nid_back_image' => NULL),
            array('id' => 11, 'reference' => 21, 'contact_book_id' => 25, 'type' => 'child', 'passport_no' => 'K1234567', 'nid_front_image' => NULL, 'nid_back_image' => NULL)

        );

        foreach ($passengers as $passenger) {
            Passenger::create($passenger);
        }
    }
}

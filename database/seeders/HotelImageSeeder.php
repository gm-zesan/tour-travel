<?php

namespace Database\Seeders;

use App\Models\HotelImage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HotelImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hotel_images = array(
            array('id' => '1','hotel_id' => '1','image' => 'upload/hotel/other-image/7432920240129095838.jpg','created_at' => '2024-01-29 09:58:38','updated_at' => '2024-01-29 09:58:38'),
            array('id' => '2','hotel_id' => '1','image' => 'upload/hotel/other-image/7734220240129095838.jpg','created_at' => '2024-01-29 09:58:38','updated_at' => '2024-01-29 09:58:38'),
            array('id' => '3','hotel_id' => '1','image' => 'upload/hotel/other-image/4174020240129095838.jpg','created_at' => '2024-01-29 09:58:38','updated_at' => '2024-01-29 09:58:38'),
            array('id' => '4','hotel_id' => '2','image' => 'upload/hotel/other-image/3094420240129095921.jpg','created_at' => '2024-01-29 09:59:21','updated_at' => '2024-01-29 09:59:21'),
            array('id' => '5','hotel_id' => '2','image' => 'upload/hotel/other-image/8573720240129095921.jpg','created_at' => '2024-01-29 09:59:21','updated_at' => '2024-01-29 09:59:21'),
            array('id' => '6','hotel_id' => '2','image' => 'upload/hotel/other-image/5752620240129095921.jpg','created_at' => '2024-01-29 09:59:21','updated_at' => '2024-01-29 09:59:21'),
            array('id' => '7','hotel_id' => '2','image' => 'upload/hotel/other-image/7691020240129095921.jpg','created_at' => '2024-01-29 09:59:21','updated_at' => '2024-01-29 09:59:21'),
            array('id' => '8','hotel_id' => '2','image' => 'upload/hotel/other-image/3144020240129095921.jpg','created_at' => '2024-01-29 09:59:21','updated_at' => '2024-01-29 09:59:21'),
            array('id' => '9','hotel_id' => '3','image' => 'upload/hotel/other-image/6726720240129100015.jpg','created_at' => '2024-01-29 10:00:15','updated_at' => '2024-01-29 10:00:15'),
            array('id' => '10','hotel_id' => '3','image' => 'upload/hotel/other-image/3126020240129100015.jpg','created_at' => '2024-01-29 10:00:15','updated_at' => '2024-01-29 10:00:15'),
            array('id' => '11','hotel_id' => '3','image' => 'upload/hotel/other-image/4349020240129100015.jpg','created_at' => '2024-01-29 10:00:15','updated_at' => '2024-01-29 10:00:15'),
            array('id' => '12','hotel_id' => '3','image' => 'upload/hotel/other-image/7459920240129100015.jpg','created_at' => '2024-01-29 10:00:15','updated_at' => '2024-01-29 10:00:15')
        );

        foreach ($hotel_images as $hotel_image) {
            HotelImage::create($hotel_image);
        }
    }
}

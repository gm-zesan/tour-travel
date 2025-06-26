<?php

namespace Database\Seeders;

use App\Models\TourPackageImage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TourPackageImagesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = array(
            [
                'tour_package_id' => 1,
                'image' => 'image1.jpg',
            ],
            [
                'tour_package_id' => 1,
                'image' => 'image2.jpg',
            ],
            [
                'tour_package_id' => 2,
                'image' => 'image3.jpg',
            ]
        );

        foreach ($datas as $data) {
            TourPackageImage::create($data);
        }
    }
}

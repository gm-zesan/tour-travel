<?php

namespace Database\Seeders;

use App\Models\TourPackage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TourPackagesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packages = [
            [
                'tour_package_category_id' => 1, // Replace with existing category_id
                'type' => 'internal',
                'title' => 'Adventure in the Wilderness',
                'sub_title' => 'An exciting journey into the heart of nature',
                'country' => 'India',
                'location' => 'Himachal Pradesh',
                'duration_date' => '2024-01-15',
                'price' => 1500.00,
                'description' => 'Embark on a thrilling adventure amidst untouched landscapes.',
                'thumbnail' => 'upload/tour-packages/20240121045924.jpg',
                'is_show_in_home_page' => 1,
            ],
            [
                'tour_package_category_id' => 2, // Replace with existing category_id
                'type' => 'third-party',
                'title' => 'Historical Marvels Tour',
                'sub_title' => 'Explore the rich history of our ancestors',
                'country' => 'India',
                'location' => 'Rajasthan',
                'duration_date' => '2024-02-07',
                'price' => 1200.00,
                'description' => 'Visit ancient landmarks and immerse yourself in history.',
                'thumbnail' => 'upload/tour-packages/20240121045824.jpg',
                'iframe_url' => 'https://example.com/embed/historical_marvels',
            ],
            [
                'tour_package_category_id' => 3, // Replace with existing category_id
                'type' => 'internal',
                'title' => 'Cultural Tour',
                'sub_title' => 'Experience the rich culture of our country',
                'price' => 1000.00,
                'country' => 'Bangladesh',
                'location' => 'Dhaka',
                'duration_date' => '2024-02-25',
                'description' => 'Immerse yourself in the culture of our country.',
                'thumbnail' => 'upload/tour-packages/20240121050443.jpg',
                'is_show_in_home_page' => 1,
            ],
            [
                'tour_package_category_id' => 4, // Replace with existing category_id
                'type' => 'third-party',
                'title' => 'Culinary Tour',
                'sub_title' => 'A gastronomic journey through the country',
                'country' => 'United States',
                'location' => 'New York',
                'duration_date' => '2024-03-15',
                'price' => 800.00,
                'description' => 'Taste the best of our country\'s cuisine.',
                'thumbnail' => 'upload/tour-packages/20240121050552.jpg',
                'iframe_url' => 'https://example.com/embed/culinary_tour',
                'is_show_in_home_page' => 1,
            ],
            [
                'tour_package_category_id' => 5, // Replace with existing category_id
                'type' => 'internal',
                'title' => 'Nature Tour',
                'sub_title' => 'A journey through the heart of nature',
                'country' => 'United States',
                'location' => 'Alaska',
                'duration_date' => '2024-03-25',
                'price' => 2000.00,
                'description' => 'Experience the beauty of nature the beautystick.',
                'thumbnail' => 'upload/tour-packages/20240121050609.jpg',
            ],
            [
                'tour_package_category_id' => 6, // Replace with existing category_id
                'type' => 'third-party',
                'title' => 'Wildlife Tour',
                'sub_title' => 'A journey through the heart of nature',
                'country' => 'Bhutan',
                'location' => 'Thimphu',
                'duration_date' => '2024-04-15',
                'price' => 2000.00,
                'description' => 'Experience the beauty of nature the beautystick.',
                'thumbnail' => 'upload/tour-packages/20240121050620.jpg',
                'iframe_url' => 'https://example.com/embed/wildlife_tour',
            ],
            [
                'tour_package_category_id' => 1, // Replace with existing category_id
                'type' => 'internal',
                'title' => 'Nature Tour',
                'sub_title' => 'A journey through the heart of nature',
                'country' => 'United States',
                'location' => 'Alaska',
                'duration_date' => '2024-03-25',
                'price' => 2000.00,
                'description' => 'Experience the beauty of nature the beautystick.',
                'thumbnail' => 'upload/tour-packages/20240121050609.jpg',
                'is_show_in_home_page' => 1,

            ],
            [
                'tour_package_category_id' => 1, // Replace with existing category_id
                'type' => 'internal',
                'title' => 'Beach Tour',
                'sub_title' => 'A journey through the heart of Beach',
                'country' => 'United States',
                'location' => 'Alaska',
                'duration_date' => '2024-03-25',
                'price' => 2000.00,
                'description' => 'Experience the beauty of nature the beautystick.',
                'thumbnail' => 'upload/tour-packages/20240121050609.jpg',
                'is_show_in_home_page' => 1,
            ],
            [
                'tour_package_category_id' => 3, // Replace with existing category_id
                'type' => 'internal',
                'title' => 'Pilgrimage Tour',
                'sub_title' => 'A journey through the heart of Pilgrimage',
                'country' => 'United States',
                'location' => 'Alaska',
                'duration_date' => '2024-03-25',
                'price' => 2000.00,
                'description' => 'Experience the beauty of nature the beautystick.',
                'thumbnail' => 'upload/tour-packages/20240121050609.jpg',
                'is_show_in_home_page' => 1,
            ],
            [
                'tour_package_category_id' => 4, // Replace with existing category_id
                'type' => 'internal',
                'title' => 'Family Tour',
                'sub_title' => 'A journey through the heart of Family',
                'country' => 'Thailand',
                'location' => 'Bangkok',
                'duration_date' => '2024-03-25',
                'price' => 2000.00,
                'description' => 'Experience the beauty of nature the beautystick.',
                'thumbnail' => 'upload/tour-packages/20240121050609.jpg',
                'is_show_in_home_page' => 1,
            ],
            [
                'tour_package_category_id' => 4, // Replace with existing category_id
                'type' => 'internal',
                'title' => 'Honeymoon Tour',
                'sub_title' => 'A journey through the heart of Honeymoon',
                'country' => 'Thailand',
                'location' => 'Bangkok',
                'duration_date' => '2024-03-25',
                'price' => 2000.00,
                'description' => 'Experience the beauty of nature the beautystick.',
                'thumbnail' => 'upload/tour-packages/20240121050609.jpg',
                'is_show_in_home_page' => 1,
            ],
            // [
            //     'tour_package_category_id' => 4, 
            //     'type' => 'internal',
            //     'title' => 'Group Tour',
            //     'sub_title' => 'A journey through the heart of Group',
            //     'country' => 'China',
            //     'location' => 'Beijing',
            //     'duration_date' => '2024-03-25',
            //     'price' => 2000.00,
            //     'description' => 'Experience the beauty of nature the beautystick.',
            //     'thumbnail' => 'upload/tour-packages/20240121050609.jpg',
            //     'is_show_in_home_page' => 1,
            // ]
        ];

        foreach ($packages as $package) {
            TourPackage::create($package);
        }
    }
}

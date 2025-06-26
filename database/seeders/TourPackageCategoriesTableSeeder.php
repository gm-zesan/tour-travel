<?php

namespace Database\Seeders;

use App\Models\TourPackageCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TourPackageCategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Travel', 'description' => 'Exciting and daring tours', 'is_show_in_home_page' => 1],
            ['name' => 'Omrah', 'description' => 'Calming and peaceful destinations'],
            ['name' => 'Hajj', 'description' => 'Immersive cultural experiences', 'is_show_in_home_page' => 1],
            ['name' => 'Visa', 'description' => 'Explore the wonders of wildlife', 'is_show_in_home_page' => 1],
            ['name' => 'Historical Tours', 'description' => 'Journey through historical landmarks'],
            ['name' => 'Beach Escapes', 'description' => 'Relax on beautiful sandy beaches'],
            ['name' => 'City Breaks', 'description' => 'Discover vibrant city life'],
            ['name' => 'Mountain Expeditions', 'description' => 'Challenge yourself with mountain treks'],
        ];

        foreach ($categories as $category) {
            TourPackageCategory::create($category);
        }
    }
}

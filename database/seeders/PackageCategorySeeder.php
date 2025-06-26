<?php

namespace Database\Seeders;

use App\Models\PackageCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PackageCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packageCategories = array(
            array('name' => 'Umrah', 'slug' => 'umrah'),
            array('name' => 'Hajj', 'slug' => 'hajj'),
            array('name' => 'Air Ticket', 'slug' => 'air-ticket'),
            array('name' => 'VISA', 'slug' => 'visa'),
            array('name' => 'Transport', 'slug' => 'transport'),
        );

        foreach ($packageCategories as $packageCategory) {
            PackageCategory::create($packageCategory);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blogCategories = array(
            array('name' => 'Umrah'),
            array('name' => 'Hajj'),
            array('name' => 'Air Ticket'),
            array('name' => 'VISA'),
        );

        foreach ($blogCategories as $blogCategory) {
            BlogCategory::create($blogCategory);
        }
    }
}

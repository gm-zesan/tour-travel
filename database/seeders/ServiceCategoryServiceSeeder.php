<?php

// database/seeders/ServiceCategoryServiceSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceCategoryServiceSeeder extends Seeder
{
    public function run()
    {
        $serviceCategoryServices = [
            ['id' => 1, 'service_category_id' => 1, 'service_id' => 1],
            ['id' => 2, 'service_category_id' => 1, 'service_id' => 2],
            ['id' => 3, 'service_category_id' => 1, 'service_id' => 3],
            // ['id' => 1, 'service_category_id' => 1, 'service_id' => 1],
            // ['id' => 2, 'service_category_id' => 2, 'service_id' => 2],
            // ['id' => 3, 'service_category_id' => 2, 'service_id' => 3],
            // ['id' => 4, 'service_category_id' => 2, 'service_id' => 16],
            // ['id' => 5, 'service_category_id' => 2, 'service_id' => 17],
            // ['id' => 6, 'service_category_id' => 2, 'service_id' => 18],
            // ['id' => 7, 'service_category_id' => 3, 'service_id' => 1],
            // ['id' => 8, 'service_category_id' => 3, 'service_id' => 2],
            // ['id' => 9, 'service_category_id' => 3, 'service_id' => 3],
            // ['id' => 10, 'service_category_id' => 3, 'service_id' => 4],
            // ['id' => 11, 'service_category_id' => 3, 'service_id' => 16],
            // ['id' => 12, 'service_category_id' => 3, 'service_id' => 17],
            // ['id' => 13, 'service_category_id' => 3, 'service_id' => 18],
            // ['id' => 14, 'service_category_id' => 3, 'service_id' => 25],
            // ['id' => 15, 'service_category_id' => 3, 'service_id' => 26],
            // ['id' => 16, 'service_category_id' => 4, 'service_id' => 1],
            // ['id' => 17, 'service_category_id' => 4, 'service_id' => 2],
            // ['id' => 18, 'service_category_id' => 4, 'service_id' => 3],
            // ['id' => 19, 'service_category_id' => 4, 'service_id' => 4],
            // ['id' => 20, 'service_category_id' => 4, 'service_id' => 16],
            // ['id' => 21, 'service_category_id' => 4, 'service_id' => 17],
            // ['id' => 22, 'service_category_id' => 4, 'service_id' => 18],
            // ['id' => 23, 'service_category_id' => 4, 'service_id' => 25],
            // ['id' => 24, 'service_category_id' => 4, 'service_id' => 26],
            // ['id' => 25, 'service_category_id' => 5, 'service_id' => 5],
            // ['id' => 26, 'service_category_id' => 5, 'service_id' => 6],
            // ['id' => 27, 'service_category_id' => 5, 'service_id' => 7],
            // ['id' => 28, 'service_category_id' => 5, 'service_id' => 8],
            // ['id' => 29, 'service_category_id' => 5, 'service_id' => 9],
            // ['id' => 30, 'service_category_id' => 5, 'service_id' => 10],
            // ['id' => 31, 'service_category_id' => 5, 'service_id' => 11],
            // ['id' => 32, 'service_category_id' => 5, 'service_id' => 12],
            // ['id' => 33, 'service_category_id' => 5, 'service_id' => 13],
            // ['id' => 34, 'service_category_id' => 5, 'service_id' => 14],
            // ['id' => 35, 'service_category_id' => 5, 'service_id' => 15],
            // ['id' => 36, 'service_category_id' => 6, 'service_id' => 16],
            // ['id' => 37, 'service_category_id' => 6, 'service_id' => 17],
            // ['id' => 38, 'service_category_id' => 6, 'service_id' => 18],
            // ['id' => 39, 'service_category_id' => 7, 'service_id' => 19],
            // ['id' => 40, 'service_category_id' => 7, 'service_id' => 20],
            // ['id' => 41, 'service_category_id' => 7, 'service_id' => 21],
            // ['id' => 42, 'service_category_id' => 7, 'service_id' => 22],
            // ['id' => 43, 'service_category_id' => 7, 'service_id' => 23],
            // ['id' => 44, 'service_category_id' => 7, 'service_id' => 24],
            // ['id' => 45, 'service_category_id' => 8, 'service_id' => 27],
            // ['id' => 46, 'service_category_id' => 8, 'service_id' => 28],
        ];

        DB::table('service_category_service')->insert($serviceCategoryServices);
    }
}


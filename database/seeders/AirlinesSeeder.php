<?php

namespace Database\Seeders;

use App\Models\Airlines;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AirlinesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $airlines = array(
            array('id' => '1','name' => 'Biman Bangladesh','airport_id' => '1','created_at' => '2024-04-06 08:54:24','updated_at' => '2024-07-25 08:50:19'),
            array('id' => '2','name' => 'Air Arabia','airport_id' => '2','created_at' => '2024-04-06 08:54:30','updated_at' => '2024-07-25 08:50:31'),
            array('id' => '3','name' => 'Saudi Airlines','airport_id' => '3','created_at' => '2024-04-06 08:54:36','updated_at' => '2024-07-25 08:50:48'),
            array('id' => '4','name' => 'United Airlines','airport_id' => '1','created_at' => '2024-04-06 08:54:41','updated_at' => '2024-07-25 08:51:39'),
            array('id' => '5','name' => 'Emirates','airport_id' => '2','created_at' => '2024-04-06 08:54:47','updated_at' => '2024-07-25 08:52:04'),
            array('id' => '6','name' => 'Oman Air','airport_id' => '3','created_at' => '2024-04-06 08:54:52','updated_at' => '2024-07-25 08:52:26')
        );

        foreach ($airlines as $airline) {
            Airlines::create($airline);
        }
    }
}

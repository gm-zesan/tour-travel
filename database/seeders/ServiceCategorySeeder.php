<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
    */
    public function run(): void
    {
        $datas = array(
            array('id' => '1','category_name' => 'Pilgrimage (Hajj & Umrah)','category_prefix' => 'PIGRIMAGE','created_at' => '2024-05-05 08:45:44','updated_at' => '2024-05-05 08:45:44'),
            // array('id' => '1','category_name' => 'Flight','category_prefix' => 'FLIGHTS','created_at' => '2024-05-05 08:45:44','updated_at' => '2024-05-05 08:45:44'),
            // array('id' => '2','category_name' => 'Hotel','category_prefix' => 'HOTELS','created_at' => '2024-05-05 08:45:44','updated_at' => '2024-05-05 08:45:44'),
            // array('id' => '3','category_name' => 'Pilgrimage (Hajj & Umrah)','category_prefix' => 'PIGRIMAGE','created_at' => '2024-05-05 08:45:44','updated_at' => '2024-05-05 08:45:44'),
            // array('id' => '4','category_name' => 'Holiday','category_prefix' => 'HOLIDAYS','created_at' => '2024-05-05 08:45:44','updated_at' => '2024-05-05 08:45:44'),
            // array('id' => '5','category_name' => 'Activity','category_prefix' => 'ACTIVITIES','created_at' => '2024-05-05 08:45:44','updated_at' => '2024-05-05 08:45:44'),
            // array('id' => '6','category_name' => 'Transport','category_prefix' => 'TRANSPORTS','created_at' => '2024-05-05 08:45:44','updated_at' => '2024-05-05 08:45:44'),
            // array('id' => '7','category_name' => 'Visa','category_prefix' => 'VISA','created_at' => '2024-05-05 08:45:44','updated_at' => '2024-05-05 08:45:44'),
            // array('id' => '8','category_name' => 'Other','category_prefix' => 'OTHERS','created_at' => '2024-05-05 08:45:44','updated_at' => '2024-05-05 08:45:44')
        );
        // $datas = array(
        //     array('category_name' => 'All-Services', 'category_prefix' => 'ALL'),
        //     array('category_name' => 'Air Ticket', 'category_prefix' => 'AIR'),
        //     array('category_name' => 'Hajj', 'category_prefix' => 'HAJJ'),
        //     array('category_name' => 'Others', 'category_prefix' => 'OTHER'),
        //     array('category_name' => 'Tour Package', 'category_prefix' => 'TOUR'),
        //     array('category_name' => 'Personal', 'category_prefix' => 'PERSONAL'),
        //     array('category_name' => 'Umrah', 'category_prefix' => 'UMRAH'),
        //     array('category_name' => 'Visa', 'category_prefix' => 'VISA'),
        //     array('category_name' => 'Passport Making', 'category_prefix' => 'PASS'),
        //     array('category_name' => 'Package', 'category_prefix' => 'PK'),
        //     array('category_name' => 'Notary', 'category_prefix' => 'NTRY'),
        //     array('category_name' => 'Hotel', 'category_prefix' => 'HTL'),
        //     array('category_name' => 'Loan', 'category_prefix' => 'LOAN'),
        //     array('category_name' => 'Saudi Manpower', 'category_prefix' => 'SWDI'),
        // );
        foreach($datas as $data){
            ServiceCategory::create($data);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\VendorService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VendorServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendor_products = array(
            array('id' => '1','vendor_id' => '1','service_id' => '1','created_at' => NULL,'updated_at' => NULL),
            array('id' => '2','vendor_id' => '1','service_id' => '5','created_at' => NULL,'updated_at' => NULL),
            array('id' => '3','vendor_id' => '1','service_id' => '6','created_at' => NULL,'updated_at' => NULL),
            array('id' => '4','vendor_id' => '1','service_id' => '8','created_at' => NULL,'updated_at' => NULL),
            array('id' => '5','vendor_id' => '1','service_id' => '9','created_at' => NULL,'updated_at' => NULL),
            array('id' => '6','vendor_id' => '1','service_id' => '10','created_at' => NULL,'updated_at' => NULL),
            array('id' => '8','vendor_id' => '2','service_id' => '1','created_at' => NULL,'updated_at' => NULL),
            array('id' => '9','vendor_id' => '2','service_id' => '5','created_at' => NULL,'updated_at' => NULL),
            array('id' => '10','vendor_id' => '2','service_id' => '9','created_at' => NULL,'updated_at' => NULL),
            array('id' => '11','vendor_id' => '2','service_id' => '11','created_at' => NULL,'updated_at' => NULL),
            array('id' => '12','vendor_id' => '2','service_id' => '14','created_at' => NULL,'updated_at' => NULL),
            array('id' => '13','vendor_id' => '2','service_id' => '16','created_at' => NULL,'updated_at' => NULL),
            array('id' => '14','vendor_id' => '2','service_id' => '3','created_at' => NULL,'updated_at' => NULL),
            array('id' => '15','vendor_id' => '2','service_id' => '7','created_at' => NULL,'updated_at' => NULL),
        );

        foreach ($vendor_products as $vendor_product) {
            VendorService::create($vendor_product);
        }
    }
}

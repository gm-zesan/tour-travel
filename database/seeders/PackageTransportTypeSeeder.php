<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageTransportTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $package_transport_type = array(
            array('id' => '1','package_id' => '2','transport_type_id' => '2','transport_title' => 'City Trip','transport_from' => '5','transport_to' => '1','transport_description' => 'hay1','created_at' => NULL,'updated_at' => NULL),
            array('id' => '2','package_id' => '2','transport_type_id' => '3','transport_title' => 'Ziarah','transport_from' => '1','transport_to' => '2','transport_description' => 'hay2','created_at' => '2024-07-25 18:45:12','updated_at' => '2024-07-25 18:45:12'),
            array('id' => '3','package_id' => '2','transport_type_id' => '5','transport_title' => 'Jeddah Trip','transport_from' => '5','transport_to' => '1','transport_description' => 'hay3','created_at' => NULL,'updated_at' => NULL),
            array('id' => '4','package_id' => '4','transport_type_id' => '2','transport_title' => 'City Trip','transport_from' => '5','transport_to' => '1','transport_description' => 'hay1','created_at' => NULL,'updated_at' => NULL),
            array('id' => '5','package_id' => '4','transport_type_id' => '5','transport_title' => 'Ziarah','transport_from' => '1','transport_to' => '2','transport_description' => 'hay2','created_at' => '2024-07-25 18:45:12','updated_at' => '2024-07-25 18:45:12'),
            array('id' => '6','package_id' => '4','transport_type_id' => '3','transport_title' => 'Jeddah Trip','transport_from' => '5','transport_to' => '1','transport_description' => 'hay3','created_at' => NULL,'updated_at' => NULL),
            array('id' => '7','package_id' => '5','transport_type_id' => '8','transport_title' => 'City','transport_from' => '5','transport_to' => '1','transport_description' => 'hay1','created_at' => NULL,'updated_at' => NULL),
            array('id' => '8','package_id' => '5','transport_type_id' => '7','transport_title' => 'Zeddah','transport_from' => '1','transport_to' => '2','transport_description' => 'hay2','created_at' => '2024-07-25 18:45:12','updated_at' => '2024-07-25 18:45:12'),
            array('id' => '9','package_id' => '5','transport_type_id' => '5','transport_title' => 'Zeddah','transport_from' => '5','transport_to' => '1','transport_description' => 'hay3','created_at' => NULL,'updated_at' => NULL),
            array('id' => '12','package_id' => '6','transport_type_id' => '1','transport_title' => 'Ziarah','transport_from' => '1','transport_to' => '2','transport_description' => 'Ziarah Makkah to Madinah','created_at' => NULL,'updated_at' => NULL),
            array('id' => '13','package_id' => '6','transport_type_id' => '3','transport_title' => 'Return','transport_from' => '2','transport_to' => '1','transport_description' => 'Return Madinah to Makkah','created_at' => NULL,'updated_at' => NULL),
            array('id' => '14','package_id' => '6','transport_type_id' => '4','transport_title' => 'City Trip','transport_from' => '1','transport_to' => '1','transport_description' => 'City Trip in Makkah','created_at' => NULL,'updated_at' => NULL),
            array('id' => '15','package_id' => '7','transport_type_id' => '1','transport_title' => 'Oman - KSA','transport_from' => '5','transport_to' => '1','transport_description' => 'Travel by bus from Oman to KSA','created_at' => NULL,'updated_at' => NULL),
            array('id' => '16','package_id' => '7','transport_type_id' => '4','transport_title' => 'Ziarah','transport_from' => '1','transport_to' => '2','transport_description' => 'Ziarah Service','created_at' => NULL,'updated_at' => NULL),
            array('id' => '17','package_id' => '7','transport_type_id' => '2','transport_title' => 'KSA - Oman','transport_from' => '2','transport_to' => '4','transport_description' => 'Return to Oman','created_at' => NULL,'updated_at' => NULL)
        );

        foreach ($package_transport_type as $data) {
            DB::table('package_transport_type')->insert([
                'id' => $data['id'],
                'package_id' => $data['package_id'],
                'transport_type_id' => $data['transport_type_id'],
                'transport_title' => $data['transport_title'],
                'transport_from' => $data['transport_from'],
                'transport_to' => $data['transport_to'],
                'transport_description' => $data['transport_description'],
                'created_at' => $data['created_at'],
                'updated_at' => $data['updated_at'],
            ]);
        }
    }
}

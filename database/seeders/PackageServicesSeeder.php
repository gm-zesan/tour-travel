<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageServicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $package_services = array(
            array('id' => '1','package_id' => '2','service_id' => '1'),
            array('id' => '2','package_id' => '2','service_id' => '2'),
            array('id' => '3','package_id' => '2','service_id' => '3'),
            array('id' => '4','package_id' => '3','service_id' => '2'),
            array('id' => '5','package_id' => '3','service_id' => '1'),
            array('id' => '6','package_id' => '3','service_id' => '3'),
            array('id' => '7','package_id' => '4','service_id' => '1'),
            array('id' => '8','package_id' => '4','service_id' => '2'),
            array('id' => '9','package_id' => '4','service_id' => '3'),
            array('id' => '10','package_id' => '5','service_id' => '1'),
            array('id' => '11','package_id' => '5','service_id' => '2'),
            array('id' => '12','package_id' => '5','service_id' => '3'),
            array('id' => '13','package_id' => '6','service_id' => '1'),
            array('id' => '14','package_id' => '6','service_id' => '2')
        );

        foreach ($package_services as $package_service) {
            DB::table('package_services')->insert($package_service);
        }
    }
}

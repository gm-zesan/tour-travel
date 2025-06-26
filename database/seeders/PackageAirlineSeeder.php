<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageAirlineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $package_airline = array(
            array('id' => '1','package_id' => '2','airline_type' => 'departure','airline_id' => '1','created_at' => NULL,'updated_at' => NULL),
            array('id' => '2','package_id' => '2','airline_type' => 'departure','airline_id' => '2','created_at' => NULL,'updated_at' => NULL),
            array('id' => '3','package_id' => '2','airline_type' => 'arrival','airline_id' => '2','created_at' => NULL,'updated_at' => NULL),
            array('id' => '4','package_id' => '2','airline_type' => 'arrival','airline_id' => '3','created_at' => NULL,'updated_at' => NULL),
            array('id' => '5','package_id' => '4','airline_type' => 'departure','airline_id' => '1','created_at' => NULL,'updated_at' => NULL),
            array('id' => '6','package_id' => '4','airline_type' => 'departure','airline_id' => '2','created_at' => NULL,'updated_at' => NULL),
            array('id' => '7','package_id' => '4','airline_type' => 'arrival','airline_id' => '2','created_at' => NULL,'updated_at' => NULL),
            array('id' => '8','package_id' => '4','airline_type' => 'arrival','airline_id' => '3','created_at' => NULL,'updated_at' => NULL)
        );

        foreach ($package_airline as $data) {
            DB::table('package_airline')->insert([
                'id' => $data['id'],
                'package_id' => $data['package_id'],
                'airline_type' => $data['airline_type'],
                'airline_id' => $data['airline_id'],
                'created_at' => $data['created_at'],
                'updated_at' => $data['updated_at'],
            ]);
        }
    }
}

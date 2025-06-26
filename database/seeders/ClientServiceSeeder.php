<?php

namespace Database\Seeders;

use App\Models\ClientService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClientServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $client_services = array(
            array('client_id' => '1','service_id' => '2','created_at' => NULL,'updated_at' => NULL),
            array('client_id' => '1','service_id' => '3','created_at' => NULL,'updated_at' => NULL),
            array('client_id' => '1','service_id' => '8','created_at' => NULL,'updated_at' => NULL),
            array('client_id' => '1','service_id' => '11','created_at' => NULL,'updated_at' => NULL),
            array('client_id' => '1','service_id' => '12','created_at' => NULL,'updated_at' => NULL),
            array('client_id' => '1','service_id' => '16','created_at' => NULL,'updated_at' => NULL),
            array('client_id' => '1','service_id' => '15','created_at' => NULL,'updated_at' => NULL)
        );

        foreach ($client_services as $client_service) {
            ClientService::create($client_service);
        }
          
    }
}

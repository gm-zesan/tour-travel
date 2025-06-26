<?php

namespace Database\Seeders;

use App\Models\ClientType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClientTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $client_types = array(
            array('id' => '1','name' => 'Indevidual','created_at' => '2024-04-06 08:20:39','updated_at' => '2024-04-06 08:20:39'),
            array('id' => '2','name' => 'Corporate','created_at' => '2024-04-06 08:20:49','updated_at' => '2024-04-06 08:20:49'),
        );

        foreach ($client_types as $client_type) {
            ClientType::create($client_type);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Vendor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendors = array(
            array('id' => '1','name' => 'vendor - 1','email' => 'vendor1@gmail.com','phone' => '01836548453','address' => 'Mirpur, Dhaka','status' => '1','created_at' => '2024-04-06 08:46:33','updated_at' => '2024-04-06 08:46:33'),
            array('id' => '2','name' => 'vendor - 2','email' => 'vendor2@gmail.com','phone' => '01965841236','address' => 'Uttara, Dhaka','status' => '1','created_at' => '2024-05-04 08:45:12','updated_at' => '2024-05-04 08:45:12')
          );

        foreach ($vendors as $vendor) {
            Vendor::create($vendor);
        }
    }
}

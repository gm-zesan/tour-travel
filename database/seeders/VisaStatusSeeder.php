<?php

namespace Database\Seeders;

use App\Models\VisaStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VisaStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $visa_statuses = array(
            array('id' => '1','visa_id' => '1','status' => 'Pending','note' => 'New Pending Note Data','created_at' => '2024-05-08 12:12:18','updated_at' => '2024-05-08 12:12:18'),
            array('id' => '2','visa_id' => '1','status' => 'Processing','note' => 'Hay dear, its Processing','created_at' => '2024-05-08 12:13:35','updated_at' => '2024-05-08 12:13:35'),
            array('id' => '3','visa_id' => '1','status' => 'Processing','note' => '2nd processing data','created_at' => '2024-05-09 04:07:57','updated_at' => '2024-05-09 04:07:57'),
            array('id' => '4','visa_id' => '1','status' => 'Approved','note' => 'Visa Approved. All Ok.','created_at' => '2024-05-09 05:40:31','updated_at' => '2024-05-09 05:40:31')
        );

        foreach ($visa_statuses as $visa_status) {
            VisaStatus::create($visa_status);
        }
    }
}

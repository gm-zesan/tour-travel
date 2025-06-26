<?php

namespace Database\Seeders;

use App\Models\VisaType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VisaTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            [
                'name' => 'Business Visa',
            ],
            [
                'name' => 'Diplomatic Visa',
            ],
            [
                'name' => 'Family Visa',
            ],
            [
                'name' => 'Permanent Residence Visa',
            ],
            [
                'name' => 'Refugee Visa',
            ],
            [
                'name' => 'Student Visa',
            ],
            [
                'name' => 'Temporary Work Visa',
            ],
            [
                'name' => 'Tourist Visa',
            ],
            [
                'name' => 'Transit Visa',
            ],
            [
                'name' => 'Visa on Arrival',
            ],
            [
                'name' => 'Work Visa',
            ],
        ];
        foreach ($datas as $data) {
            VisaType::create($data);
        }
    }
}

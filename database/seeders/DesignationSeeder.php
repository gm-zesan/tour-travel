<?php

namespace Database\Seeders;

use App\Models\Designation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DesignationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            [
                "name" => "Business Development Manager",
            ],
            [
                "name" => "Chief Executive",
            ],
            [
                "name" => "Customer Relationship Manager",
            ],
            [
                "name" => "IT Officer",
            ],
            [
                "name" => "Managing Director",
            ],
            [
                "name" => "Sales Man",
            ],
            [   
                "name" => "Tour Operation",
            ]
        ];
        foreach ($datas as $data) {
            Designation::create($data);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = array(
            array('name' => 'AL Bayan','contact_person' => 'Foychal Ahamed','designation_id' => '5','email' => 'albayanomn@gmail.com','phone' => '+968 9655 8360','address' => 'Barka, Muscat, Sultanate of Oman', 'website' => 'www.albayanservice.com')
        );

        foreach ($companies as $company) {
            Company::create($company);
        }
    }
}

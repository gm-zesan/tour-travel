<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            [
                'name' => 'Admin & HR',
            ],
            [
                'name' => 'Audit',
            ],
            [
                'name' => 'Customer Service',
            ],
            [
                'name' => 'Finance & Accounts',
            ],
            [
                'name' => 'Finance and Accounting',
            ],
            [
                'name' => 'Hajj & Umrah',
            ],
            [
                'name' => 'Human Resources (HR)',
            ],
            [
                'name' => 'Information Technology (IT)',
            ],
            [
                'name' => 'IT & Technology',
            ],
            [
                'name' => 'Management',
            ],
            [
                'name' => 'Office Assistance',
            ],
            [
                'name' => 'Operations',
            ],
            [
                'name' => 'Production or Manufacturing',
            ],
            [
                'name' => 'Quality Assurance (QA)',
            ],
            [
                'name' => 'Research and Development (R&D)',
            ],
            [
                'name' => 'Reservation & Ticket',
            ],
            [
                'name' => 'Sales & Marketing',
            ],
            [
                'name' => 'Sales and Marketing',
            ],
            [
                'name' => 'Ticketing',
            ],
            [
                'name' => 'Supply Chain or Logistics',
            ],
            [
                'name' => 'Visa Department',
            ],
        ];
        foreach ($datas as $data) {
            Department::create($data);
        }
    }
}

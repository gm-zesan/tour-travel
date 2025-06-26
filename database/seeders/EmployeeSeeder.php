<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            [
                'idcard_no' => '1111',
                'name' => 'Mr. X',
                'department_id' => 1,
                'designation_id' => 1,
                'phone' => '01700000000',
                'email' => 'example@gmail.com',
                'date_of_birth' => '1995-01-01',
                'blood_group' => 'A+',
                'salary' => '100000',
                'commission' => '10000',
                'address' => 'Dhaka, Bangladesh',
                'appointment_date' => '2020-01-01',
                'joining_date' => '2020-01-01',
                'status' => 1,
            ],
            [
                'idcard_no' => '1112',
                'name' => 'Mr. Y',
                'department_id' => 2,
                'designation_id' => 2,
                'phone' => '01700000001',
                'email' => 'example1@gmail.com',
                'date_of_birth' => '1997-01-01',
                'blood_group' => 'B+',
                'salary' => '42000',
                'commission' => '4000',
                'address' => 'Dhaka, Bangladesh',
                'appointment_date' => '2020-01-01',
                'joining_date' => '2020-01-01',
                'status' => 1,
            ],
            [
                'idcard_no' => '1113',
                'name' => 'Mr. Z',
                'department_id' => 6,
                'designation_id' => 4,
                'phone' => '01700000002',
                'email' => 'example2@gmail.com',
                'date_of_birth' => '2000-01-01',
                'blood_group' => 'O+',
                'salary' => '54000',
                'commission' => '5000',
                'address' => 'Dhaka, Bangladesh',
                'appointment_date' => '2020-01-01',
                'joining_date' => '2020-01-01',
                'status' => 1,
            ],
            [
                'idcard_no' => '1114',
                'name' => 'Mr. A',
                'department_id' => 3,
                'designation_id' => 3,
                'phone' => '01700000003',
                'email' => 'example3@gmail.com',
                'date_of_birth' => '1998-01-01',
                'blood_group' => 'AB+',
                'salary' => '32000',
                'commission' => '3000',
                'address' => 'Dhaka, Bangladesh',
                'appointment_date' => '2020-01-01',
                'joining_date' => '2020-01-01',
                'status' => 1,
            ],
        ]; 
        foreach ($datas as $data) {
            Employee::create($data);
        }
    }
}

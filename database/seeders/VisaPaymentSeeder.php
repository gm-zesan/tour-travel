<?php

namespace Database\Seeders;

use App\Models\VisaPayment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VisaPaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $visa_payments = array(
            array('id' => '1','visa_id' => '1','payment_method_id' => '2','payment_account_id' => '2','amount' => '20000.00','discount' => '3.00','payment_date' => '2024-04-17','money_receipt_no' => '000001','note' => 'first payment','created_at' => '2024-04-17 06:18:18','updated_at' => '2024-04-17 06:18:18'),
            array('id' => '2','visa_id' => '1','payment_method_id' => '3','payment_account_id' => '3','amount' => '5000.00','discount' => '5.00','payment_date' => '2024-04-17','money_receipt_no' => '000002','note' => 'second payment','created_at' => '2024-04-17 06:55:24','updated_at' => '2024-04-17 06:55:24'),
            array('id' => '3','visa_id' => '1','payment_method_id' => '3','payment_account_id' => '4','amount' => '5200.00','discount' => '5.00','payment_date' => '2024-04-17','money_receipt_no' => '000003','note' => 'third payment','created_at' => '2024-04-18 06:55:24','updated_at' => '2024-04-18 06:55:24')
        );

        foreach ($visa_payments as $visa_payment) {
            VisaPayment::create($visa_payment);
        }
    }
}

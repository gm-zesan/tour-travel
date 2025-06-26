<?php

namespace Database\Seeders;

use App\Models\PaymentAccount;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payment_accounts = array(
            array('id' => '1','payment_method_id' => '1','account_name' => 'Manna','account_number' => '014015','mobile_banking_type' => NULL,'bank_name' => NULL,'branch_name' => NULL,'routing_no' => NULL,'created_at' => '2024-04-29 11:37:19','updated_at' => '2024-04-29 11:37:19'),
            array('id' => '2','payment_method_id' => '2','account_name' => 'Misa','account_number' => '754527','mobile_banking_type' => NULL,'bank_name' => 'IBBL','branch_name' => 'Uttara','routing_no' => '123','created_at' => '2024-04-29 11:40:35','updated_at' => '2024-04-29 11:40:35'),
            array('id' => '3','payment_method_id' => '3','account_name' => 'Rubel','account_number' => '01921345467','mobile_banking_type' => 'Bkash(Personal)','bank_name' => NULL,'branch_name' => NULL,'routing_no' => NULL,'created_at' => '2024-04-29 11:41:11','updated_at' => '2024-04-30 05:03:52'),
            array('id' => '4','payment_method_id' => '3','account_name' => 'Rubel','account_number' => '019346544787','mobile_banking_type' => 'Rocket(Personal)','bank_name' => NULL,'branch_name' => NULL,'routing_no' => NULL,'created_at' => '2024-04-29 11:41:11','updated_at' => '2024-04-30 05:03:52'),
        );

        foreach ($payment_accounts as $payment_account) {
            PaymentAccount::create($payment_account);
        }
    }
}

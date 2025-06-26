<?php

namespace Database\Seeders;

use App\Models\Expense;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $expenses = array(
            array('id' => '1','expense_category_id' => '1','amount' => '20000.00','payment_method_id' => '2','payment_account_id' => '2','available_balance' => '55000.00','total_amount' => '20000.00','date' => '2023-11-16','voucher_image_1' => 'upload/expense/2095020240418082904.png','voucher_image_2' => 'upload/expense/4868620240418065132.png','note' => 'dev note','created_at' => '2024-04-18 06:51:32','updated_at' => '2024-04-18 08:29:56'),
            array('id' => '2','expense_category_id' => '2','amount' => '10000.00','payment_method_id' => '3','payment_account_id' => '3','available_balance' => '45000.00','total_amount' => '30000.00','date' => '2023-11-17','voucher_image_1' => 'upload/expense/8719120240418083105.jpg','voucher_image_2' => 'upload/expense/7052620240418083105.png','note' => 'dev note 2','created_at' => '2024-04-18 08:31:05','updated_at' => '2024-04-18 08:31:05'),
            array('id' => '3','expense_category_id' => '1','amount' => '10000.00','payment_method_id' => '3','payment_account_id' => '4','available_balance' => '5000.00','total_amount' => '30000.00','date' => '2023-11-17','voucher_image_1' => NULL,'voucher_image_2' => NULL,'note' => 'dev note 3','created_at' => '2024-04-18 08:31:08','updated_at' => '2024-04-18 08:31:08'),
        );

        foreach ($expenses as $expense) {
            Expense::create($expense);
        }
    }
}

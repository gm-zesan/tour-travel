<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExpenseCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $expense_categories = array(
            array('id' => '1','name' => 'Ex-cat-1','description' => 'Every month, we come together for a special meeting to share, discuss, and build a stronger educational journey for your child.90','created_at' => '2024-04-18 05:06:53','updated_at' => '2024-04-18 05:21:42'),
            array('id' => '2','name' => 'Ex-cat-2','description' => 'In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content.','created_at' => '2024-04-18 05:21:35','updated_at' => '2024-04-18 05:22:07')
        );

        foreach ($expense_categories as $expense_category) {
            ExpenseCategory::create($expense_category);
        }
    }
}

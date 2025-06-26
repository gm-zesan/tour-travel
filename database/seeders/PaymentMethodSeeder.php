<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payment_methods = array(
            array('id' => '1','ticket_id' => '1','payment_method' => 'Cash','account' => '01932459087','net_total' => '456789','paid' => '8765','due' => '5678','discount' => '5','date' => '2024-04-06','money_receipt_no' => 'jYcN2Hxavb','created_at' => '2024-04-06 09:00:24','updated_at' => '2024-04-06 09:00:24'),
            array('id' => '2','ticket_id' => '1','payment_method' => 'Bank','account' => '01932459087','net_total' => '456789','paid' => '8765','due' => '5678','discount' => '5','date' => '2024-04-06','money_receipt_no' => 'jYcN2Hxavb','created_at' => '2024-04-06 09:00:24','updated_at' => '2024-04-06 09:00:24'),
            array('id' => '3','ticket_id' => '1','payment_method' => 'Mobile banking','account' => '01932459087','net_total' => '456789','paid' => '8765','due' => '5678','discount' => '5','date' => '2024-04-06','money_receipt_no' => 'jYcN2Hxavb','created_at' => '2024-04-06 09:00:24','updated_at' => '2024-04-06 09:00:24'),
        );

        foreach ($payment_methods as $payment_method) {
            PaymentMethod::create($payment_method);
        }
    }
}

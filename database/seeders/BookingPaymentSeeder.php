<?php

namespace Database\Seeders;

use App\Models\BookingPayment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookingPaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $booking_payments = array(
            array('id' => '1','booking_id' => '1','amount' => '7500.00','transaction_no' => NULL,'payment_method' => 'Cash','note' => 'Cash','created_at' => '2024-07-25 18:52:40','updated_at' => '2024-07-25 18:52:40'),
            array('id' => '2','booking_id' => '2','amount' => '35600.00','transaction_no' => NULL,'payment_method' => 'Cash','note' => NULL,'created_at' => '2024-07-26 08:25:20','updated_at' => '2024-07-26 08:25:20'),
            array('id' => '4','booking_id' => '3','amount' => '95000.00','transaction_no' => NULL,'payment_method' => 'Cash','note' => '2nd Instalment','created_at' => '2024-07-26 09:28:10','updated_at' => '2024-07-26 09:28:10'),
            array('id' => '5','booking_id' => '3','amount' => '100000.00','transaction_no' => 'KGIOIH867587','payment_method' => 'Bank','note' => '3rd Instalment','created_at' => '2024-07-26 09:29:04','updated_at' => '2024-07-26 09:29:04'),
            array('id' => '6','booking_id' => '3','amount' => '100000.00','transaction_no' => 'IYJKKLJ798709','payment_method' => 'Mobile','note' => 'Final Instalment','created_at' => '2024-07-26 09:30:41','updated_at' => '2024-07-26 09:30:41'),
            array('id' => '7','booking_id' => '3','amount' => '5000.00','transaction_no' => NULL,'payment_method' => 'Cheque','note' => '1st Instalments','created_at' => '2024-07-26 09:45:22','updated_at' => '2024-07-26 09:45:22')
        );

        foreach ($booking_payments as $payment) {
            BookingPayment::create($payment);
        }
    }
}

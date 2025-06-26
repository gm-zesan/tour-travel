<?php

namespace Database\Seeders;

use App\Models\Visa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VisaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $visas = array(
            array('id' => '1','client_id' => '1','sales_by' => '3','agent_id' => '1','vendor_id' => '1','visa_type_id' => '3','passenger_id' => '1','country_id' => '60','service_id' => '9','payment_method_id' => '1','invoice_no' => '2000015','sale_date' => '2024-04-06','due_date' => '2024-04-09','cost_price' => '290418','profit' => '540','subtotal' => '11543','discount' => '5','service_charge' => '991','vat_tax' => '10','agent_commission' => '7','net_total' => '45678.00','note' => 'OqoYii1t3F','status' => 'Approved','created_at' => '2024-04-08 07:27:22','updated_at' => '2024-04-08 07:27:22'),
            array('id' => '2','client_id' => '1','sales_by' => '3','agent_id' => '1','vendor_id' => '1','visa_type_id' => '3','passenger_id' => '2','country_id' => '50','service_id' => '9','payment_method_id' => '1','invoice_no' => '1000021','sale_date' => '2024-04-06','due_date' => '2024-04-09','cost_price' => '290418','profit' => '540','subtotal' => '11543','discount' => '5','service_charge' => '991','vat_tax' => '10','agent_commission' => '7','net_total' => '45678.00','note' => 'OqoYii1t3F','status' => 'Processing','created_at' => '2024-04-08 07:27:22','updated_at' => '2024-04-08 07:27:22'),
            array('id' => '3','client_id' => '2','sales_by' => '3','agent_id' => '1','vendor_id' => '1','visa_type_id' => '3','passenger_id' => '3','country_id' => '50','service_id' => '9','payment_method_id' => '1','invoice_no' => '10058021','sale_date' => '2024-04-06','due_date' => '2024-04-09','cost_price' => '580418','profit' => '570','subtotal' => '11543','discount' => '5','service_charge' => '1000','vat_tax' => '10','agent_commission' => '7','net_total' => '45678.00','note' => 'OqoYii1t3F','status' => 'Pending','created_at' => '2024-04-08 07:27:22','updated_at' => '2024-04-08 07:27:22'),
        );

        foreach ($visas as $visa) {
            Visa::create($visa);
        }
    }
}

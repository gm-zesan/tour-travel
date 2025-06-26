<?php

namespace Database\Seeders;

use App\Models\AirTicket;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AirTicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $air_tickets = array(
            array('id' => '1','client_id' => '1','agent_id' => '1','vendor_id' => '1','airline_id' => '1','sales_by' => '3','invoice_no' => 'Z326whPD','sales_date' => '2024-04-06','due_date' => '2024-04-09','ticket_no' => 'kb0PNaJDQR','gross_fare' => 'kQAu0zzVp1','base_fare' => 'JSlxV5ldmi','commission_in_percentage' => 'rmM1IPc5w9','commission_amount' => 'h5HCEncMsQ','discount' => '5','bonus' => 'hzokny1IbL','extra_fee' => 'nGgZos3cXA','other_expense' => 'ThrV0AbyxL','vat' => '8aotnpXFNV','tax' => 'pKQXFfZYze','pnr_no' => 'P7JEWJn8Wx','gds' => 'I7GCpK3Wet','issue_date' => '2024-04-06','journey_date' => '2024-04-10','return_date' => '2024-04-12','airticket_class' => '1BqEgVNrPr','airticket_type' => '5QXURpgiWD','client_price' => 'FXdqACtqO4','profit' => '540','created_at' => '2024-04-06 08:57:06','updated_at' => '2024-04-06 08:57:06')
        );

        foreach ($air_tickets as $air_ticket) {
            AirTicket::create($air_ticket);
        }
    }
}

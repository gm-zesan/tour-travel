<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = array(
            array('id' => 1,'agent_id' => 1,'client_type_id' => 1,'contact_book_id' => 9,'source' => 'Online','trade_license' => NULL,
            ),
            array('id' => 2,'agent_id' => 2,'client_type_id' => 2,'contact_book_id' => 10,'source' => 'Referral','trade_license' => 'TL654321',
            ),
            array('id' => 3,'agent_id' => 3,'client_type_id' => 1,'contact_book_id' => 11,'source' => 'Direct','trade_license' => NULL,
            ),
            array('id' => 4,'agent_id' => 4,'client_type_id' => 2,'contact_book_id' => 12,'source' => 'Event','trade_license' => 'TL456789',
            ),
            array('id' => 5,'agent_id' => 1,'client_type_id' => 2,'contact_book_id' => 13,'source' => 'Advertisement','trade_license' => 'TL321654',
            ),
            array('id' => 6,'agent_id' => 2,'client_type_id' => 1,'contact_book_id' => 14,'source' => 'Social Media','trade_license' => NULL,
            )
        );

        foreach ($clients as $client) {
            Client::create($client);
        }
    }
}

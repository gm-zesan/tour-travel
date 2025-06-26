<?php

namespace Database\Seeders;

use App\Models\Agent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AgentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agents = array(
            array('id' => 1,'place_id' => 1,'contact_book_id' => 5,'commission_rate' => 5.5,'id_card_front_image' => NULL,'id_card_back_image' => NULL),
            array('id' => 2,'place_id' => 2,'contact_book_id' => 6,'commission_rate' => 4.0,'id_card_front_image' => NULL,'id_card_back_image' => NULL),
            array('id' => 3,'place_id' => 3,'contact_book_id' => 7,'commission_rate' => 6.2,'id_card_front_image' => NULL,'id_card_back_image' => NULL),
            array('id' => 4,'place_id' => 4,'contact_book_id' => 8,'commission_rate' => 3.8,'id_card_front_image' => NULL,'id_card_back_image' => NULL)
        );

        foreach ($agents as $agent) {
            Agent::create($agent);
        }
    }
}

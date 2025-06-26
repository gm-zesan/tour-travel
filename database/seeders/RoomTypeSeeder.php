<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            [
                "name" => "Lanai Room",
            ],
            [
                "name" => "Penthouse Room",
                
            ],
            [
                "name" => "Hospitality Room",
                
            ],
            [
                "name" => "Efficiency Room",
                
            ],
            [
                "name" => "Duplex Room",
                
            ],
            [
                "name" => "Suite Room",
                
            ],
            [
                "name" => "Cabana Room",
                
            ],
            [
                "name" => "Studio Room",
                
            ],
            [
                "name" => "Parlour Room",
                
            ],
            [
                "name" => "Adjacent Room",
                
            ],
            [
                "name" => "Adjoining Room",
                
            ],
            [
                "name" => "Interconnecting Room",
                
            ],
            [
                "name" => "Queen Room",
                
            ],
            [
                "name" => "King Room",
                
            ],
            [
                "name" => "Double-Double Room",
                
            ],
            [
                "name" => "Hollywood Twin Room",
                
            ],
            [
                "name" => "Quad Room",
                
            ],
            [
                "name" => "Triple Room",
                
            ],
            [
                "name" => "Double Room",
                
            ],
            [
                "name" => "Twin Room",
                
            ],
        ];
        foreach ($datas as $data) {
            RoomType::create($data);
        }
    }
}

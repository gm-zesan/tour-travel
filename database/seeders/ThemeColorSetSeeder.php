<?php

namespace Database\Seeders;

use App\Models\ThemeColorSet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ThemeColorSetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $colorSets = [
            [
                'name' => 'Ocean Blue',
                'primary_color' => '#0092d7',
                'secondary_color' => '#b5d9e7',
                'border_color' => '#d3d3d3',
                'dark_color' => '#000000',
                'light_color' => '#ffffff',
            ],
            [
                'name' => 'Sunset Glow',
                'primary_color' => '#e74c3c',
                'secondary_color' => '#f5b7b1',
                'border_color' => '#f0f3f4',
                'dark_color' => '#2c3e50',
                'light_color' => '#ffffff',
            ],
            [
                'name' => 'Fresh Mint',
                'primary_color' => '#2ecc71',
                'secondary_color' => '#a2d9a4',
                'border_color' => '#d5dbdb',
                'dark_color' => '#1e281f',
                'light_color' => '#ffffff',
            ],
            [
                'name' => 'Golden Harvest',
                'primary_color' => '#f39c12',
                'secondary_color' => '#fad7a0',
                'border_color' => '#f0f3f4',
                'dark_color' => '#6e2c00',
                'light_color' => '#ffffff',
            ],
            [
                'name' => 'Lavender Dream',
                'primary_color' => '#9b59b6',
                'secondary_color' => '#d2b4de',
                'border_color' => '#e5e8e8',
                'dark_color' => '#4a235a',
                'light_color' => '#ffffff',
            ],
            [
                'name' => 'Golden Sunshine',
                'primary_color' => '#f1c40f',
                'secondary_color' => '#f9e79f',
                'border_color' => '#d5dbdb',
                'dark_color' => '#f39c12',
                'light_color' => '#ffffff',
            ],
            [
                'name' => 'Teal Breeze',
                'primary_color' => '#16a085',
                'secondary_color' => '#a3e4d7',
                'border_color' => '#d5dbdb',
                'dark_color' => '#0e6655',
                'light_color' => '#ffffff',
            ],
            [
                'name' => 'Carrot Punch',
                'primary_color' => '#e67e22',
                'secondary_color' => '#f7c6c7',
                'border_color' => '#f0f3f4',
                'dark_color' => '#b03a2e',
                'light_color' => '#ffffff',
            ],
            [
                'name' => 'Steel Blue',
                'primary_color' => '#34495e',
                'secondary_color' => '#aab7b8',
                'border_color' => '#d5dbdb',
                'dark_color' => '#1a252f',
                'light_color' => '#ffffff',
            ],
            [
                'name' => 'Vivid Violet',
                'primary_color' => '#6c5ce7',
                'secondary_color' => '#a29bfe',
                'border_color' => '#dfe6e9',
                'dark_color' => '#2d3436',
                'light_color' => '#ffffff',
            ],
        ];

        foreach ($colorSets as $colorSet) {
            ThemeColorSet::create($colorSet);
        }
    }
}

<?php

namespace App\Enums;

enum ThemeColors: string
{
    case OCEAN_BLUE = 'Ocean Blue';
    case SUNSET_GLOW = 'Sunset Glow';
    case FRESH_MINT = 'Fresh Mint';
    case GOLDEN_HARVEST = 'Golden Harvest';
    case LAVENDER_DREAM = 'Lavender Dream';
    case GOLDEN_SUNSHINE = 'Golden Sunshine';
    case TEAL_BREEZE = 'Teal Breeze';
    case CARROT_PUNCH = 'Carrot Punch';
    case STEEL_BLUE = 'Steel Blue';
    case VIVID_VIOLET = 'Vivid Violet';

    public function getColors(): array
    {
        return match ($this) {
            self::OCEAN_BLUE => [
                'primary_color' => '#0092d7',
                'secondary_color' => '#b5d9e7',
                'border_color' => '#d3d3d3',
                'dark_color' => '#000000',
                'light_color' => '#ffffff'
            ],
            self::SUNSET_GLOW => [
                'primary_color' => '#e74c3c',
                'secondary_color' => '#f5b7b1',
                'border_color' => '#f0f3f4',
                'dark_color' => '#2c3e50',
                'light_color' => '#ffffff'
            ],
            self::FRESH_MINT => [
                'primary_color' => '#2ecc71',
                'secondary_color' => '#a2d9a4',
                'border_color' => '#d5dbdb',
                'dark_color' => '#1e281f',
                'light_color' => '#ffffff'
            ],
            self::GOLDEN_HARVEST => [
                'primary_color' => '#f39c12',
                'secondary_color' => '#fad7a0',
                'border_color' => '#f0f3f4',
                'dark_color' => '#6e2c00',
                'light_color' => '#ffffff'
            ],
            self::LAVENDER_DREAM => [
                'primary_color' => '#9b59b6',
                'secondary_color' => '#d2b4de',
                'border_color' => '#e5e8e8',
                'dark_color' => '#4a235a',
                'light_color' => '#ffffff'
            ],
            self::GOLDEN_SUNSHINE => [
                'primary_color' => '#f1c40f',
                'secondary_color' => '#f9e79f',
                'border_color' => '#d5dbdb',
                'dark_color' => '#f39c12',
                'light_color' => '#ffffff'
            ],
            self::TEAL_BREEZE => [
                'primary_color' => '#16a085',
                'secondary_color' => '#a3e4d7',
                'border_color' => '#d5dbdb',
                'dark_color' => '#0e6655',
                'light_color' => '#ffffff'
            ],
            self::CARROT_PUNCH => [
                'primary_color' => '#e67e22',
                'secondary_color' => '#f7c6c7',
                'border_color' => '#f0f3f4',
                'dark_color' => '#b03a2e',
                'light_color' => '#ffffff'
            ],
            self::STEEL_BLUE => [
                'primary_color' => '#34495e',
                'secondary_color' => '#aab7b8',
                'border_color' => '#d5dbdb',
                'dark_color' => '#1a252f',
                'light_color' => '#ffffff'
            ],
            self::VIVID_VIOLET => [
                'primary_color' => '#6c5ce7',
                'secondary_color' => '#a29bfe',
                'border_color' => '#dfe6e9',
                'dark_color' => '#2d3436',
                'light_color' => '#ffffff'
            ],
        };
    }
}



    // use App\Enums\ThemeColors;

    // $theme = ThemeColors::THEME_1;
    // $colors = $theme->getColors();

    // echo "Primary Color: " . $colors['primary_color'];
    // echo "Secondary Color: " . $colors['secondary_color'];
    


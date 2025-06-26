<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThemeColorSet extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'primary_color',
        'secondary_color',
        'border_color',
        'dark_color',
        'light_color',
    ];

    public function themes()
    {
        return $this->hasMany(Theme::class, 'theme_color_set_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThemePreview extends Model
{
    use HasFactory;

    protected $fillable = ['theme_id', 'image'];

    public function theme()
    {
        return $this->belongsTo(Theme::class);
    }
}

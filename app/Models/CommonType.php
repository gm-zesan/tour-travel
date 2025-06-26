<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommonType extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'theme_id',
        'description',
        'image',
    ];


    public function websiteContents()
    {
        return $this->hasMany(WebsiteContent::class, 'page_name', 'name');
    }
    public function theme()
    {
        return $this->belongsTo(Theme::class);
    }
}

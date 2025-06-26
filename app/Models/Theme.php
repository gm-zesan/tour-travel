<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
class Theme extends Model
{
    use HasFactory, HasSlug;
    protected $fillable = [
        'name',
        'slug',
        'theme_color_set_id',
        'subtitle',
        'description',
        'image',
        'light_or_dark',
        'status',
    ];

    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public function previews()
    {
        return $this->hasMany(ThemePreview::class);
    }

    public function themeColorSet()
    {
        return $this->belongsTo(ThemeColorSet::class, 'theme_color_set_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class TourPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_package_category_id',
        'type',
        'title',
        'sub_title',
        'country',
        'location',
        'duration_date',
        'price',
        'description',
        'thumbnail',
        'iframe_url',
        'is_show_in_home_page'
    ];

    public function tourPackageCategory() : BelongsTo
    {
        return $this->belongsTo(TourPackageCategory::class);
    }

    public function tourPackageImages() : HasMany
    {
        return $this->hasMany(TourPackageImage::class);
    }

    public function bookings() : HasMany
    {
        return $this->hasMany(Booking::class);
    }
    
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Service extends Model
{
    use HasFactory;
    protected $fillable = [
        'name', 
        'details',
        'thumbnail',
        'status',
        'is_show_on_website'
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function($service) {
            if($service->packages()->exists()){
                throw new \Exception("This service cannot be deleted because it is associated with one or more packages.");
            }
        });
    }

    public function categories()
    {
        return $this->belongsToMany(ServiceCategory::class, 'service_category_service');
    }

    public function packages()
    {
        return $this->belongsToMany(Package::class, 'package_services');
    }

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_services');
    }

    public function productImages() : HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function vendors()
    {
        return $this->belongsToMany(Vendor::class, 'vendor_products');
    }

    public function clients()
    {
        return $this->belongsToMany(Client::class, 'client_services');
    }
}

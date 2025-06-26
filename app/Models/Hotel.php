<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Hotel extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'type',
        'location_id',
        'description',
        'facilities',
        'policy',
        'thumbnail',
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($hotel) {
            if ($hotel->makkahPackages()->exists() || $hotel->madinahPackages()->exists()) {
                throw new \Exception("This hotel cannot be deleted because it is associated with one or more packages.");
            }
            if($hotel->bookings()->exists()){
                throw new \Exception("This hotel cannot be deleted because it is associated with one or more bookings.");
            }
        });
    }

    public function hotelImages() : HasMany
    {
        return $this->hasMany(HotelImage::class);
    }

    public function location()
    {
        return $this->belongsTo(Place::class);
    }
    
    public function roomTypes()
    {
        return $this->belongsToMany(RoomType::class, 'hotel_room_type')
                    ->withPivot('room_type_id');
    }

    public function roomType()
    {
        return $this->belongsTo(RoomType::class, 'room_type_id', 'id');
    }


    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_hotel', 'hotel_id', 'booking_id')->withPivot('location_id', 'room_type_id', 'room_no', 'person_per_room', 'hotel_cost', 'hotel_person_count', 'hotel_description')->withTimestamps();
    }

    public function makkahPackages()
    {
        return $this->hasMany(Package::class, 'makkah_hotel_id');
    }

    public function madinahPackages()
    {
        return $this->hasMany(Package::class, 'madinah_hotel_id');
    }
}

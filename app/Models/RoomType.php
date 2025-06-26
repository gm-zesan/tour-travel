<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function($roomType) {
            if($roomType->hotels()->exists()){
                throw new \Exception("This room type cannot be deleted because it is associated with one or more hotels.");
            }
            if($roomType->bookings()->exists()){
                throw new \Exception("This room type cannot be deleted because it is associated with one or more bookings.");
            }
        });
    }

    public function hotels()
    {
        return $this->belongsToMany(Hotel::class, 'hotel_room_type')
                    ->withPivot('room_type_id');
    }


    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_hotel', 'room_type_id', 'booking_id')
                    ->withPivot('hotel_id', 'hotel_location', 'hotel_type', 'room_no', 'person_count')
                    ->withTimestamps();
    }
}

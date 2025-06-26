<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportType extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'number',
        'capacity',
        'extra_seat',
        'no_of_column',
        'description'
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function($transportType) {
            if($transportType->bookings()->exists()){
                throw new \Exception("This transport type cannot be deleted because it is associated with one or more bookings.");
            }
            if($transportType->packages()->exists()){
                throw new \Exception("This transport type cannot be deleted because it is associated with one or more packages.");
            }
        });
    }

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_transport_type', 'booking_id', 'transport_type_id')->withPivot('transport_title', 'seat_number', 'transport_from', 'transport_to', 'transport_cost', 'transport_person_count', 'total_transport_cost', 'transport_description')->withTimestamps();
    }

    public function packages()
    {
        return $this->belongsToMany(Package::class, 'package_transport_type')
                    ->withPivot('transport_title', 'transport_description', 'transport_from', 'transport_to')->withTimestamps();
    }
}

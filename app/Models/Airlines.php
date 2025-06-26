<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Airlines extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'airport_id',
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function($airline) {
            if($airline->packages()->exists()){
                throw new \Exception("This airline cannot be deleted because it is associated with one or more packages.");
            }
            if($airline->bookings()->exists()){
                throw new \Exception("This airline cannot be deleted because it is associated with one or more bookings.");
            }
        });
    }

    // airline to airport relation(one to many)
    public function airport(){
        return $this->belongsTo(Airport::class);
    }

    public function packages()
    {
        return $this->belongsToMany(Package::class, 'booking_airline', 'airline_id', 'package_id')
            ->withPivot('airline_type')
            ->withTimestamps();
    }
    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_airline', 'airline_id', 'booking_id')
            ->withPivot('airline_type')
            ->withTimestamps();
    }



}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'price',
        'duration',
        'passenger_type',
        'start_date',
        'end_date',
        'passenger_limitation',
        'status',
        'image',
        'description',

        'country_id',
        'visa_type',
        'visa_description',

        'dep_flight_type',
        'dep_ticket_type',
        'dep_from',
        'dep_to',
        'arri_flight_type',
        'arri_ticket_type',
        'arri_from',
        'arri_to',
        'ticket_description',

        'makkah_hotel_id',
        'makkah_room_type_id',
        'makkah_person_count',
        'madinah_hotel_id',
        'madinah_room_type_id',
        'madinah_person_count',
        
        'hotel_description',

        'visa_service',
        'ticket_service',
        'hotel_service',
        'transport_service',
        'other_service',
        'other_service_description',
        'created_by',
        'updated_by',
    ];


    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($package) {
            if($package->bookings()->exists()){
                throw new \Exception("This package cannot be deleted because it is associated with one or more bookings.");
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(PackageCategory::class, 'category_id');
    }


    public function bookings()
    {
        return $this->hasMany(Booking::class, 'package_id');
    }
    

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function departureFrom()
    {
        return $this->belongsTo(Airport::class, 'dep_from');
    }

    public function departureTo()
    {
        return $this->belongsTo(Airport::class, 'dep_to');
    }


    public function arrivalFrom()
    {
        return $this->belongsTo(Airport::class, 'arri_from');
    }

    public function arrivalTo()
    {
        return $this->belongsTo(Airport::class, 'arri_to');
    }

    public function airlines()
    {
        return $this->belongsToMany(Airlines::class, 'package_airline', 'package_id', 'airline_id')
                    ->withPivot('airline_type')
                    ->withTimestamps();
    }

    public function makkahHotel()
    {
        return $this->belongsTo(Hotel::class, 'makkah_hotel_id');
    }
    
    public function makkahRoomType()
    {
        return $this->belongsTo(RoomType::class, 'makkah_room_type_id');
    }


    public function madinahHotel()
    {
        return $this->belongsTo(Hotel::class, 'madinah_hotel_id');
    }

    public function madinahRoomType()
    {
        return $this->belongsTo(RoomType::class, 'madinah_room_type_id');
    }

    public function transportTypes()
    {
        return $this->belongsToMany(TransportType::class, 'package_transport_type')
                    ->withPivot('transport_title','transport_description');
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'package_services');
    }

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updated_by()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

}

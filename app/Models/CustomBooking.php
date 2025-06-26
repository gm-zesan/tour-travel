<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomBooking extends Model
{
    use HasFactory;

    // custom packages fields
    protected $fillable = [
        'booking_no',
        'source',
        'agent_id',
        'package_id',
        'client_id',
        'country_id',
        'visa_type',
        'visa_cost',
        'visa_description',
        'dep_flight_type',
        'dep_ticket_type',
        'dep_from',
        'dep_to',
        'arri_flight_type',
        'arri_ticket_type',
        'arri_from',
        'arri_to',
        'ticket_cost',
        'ticket_description',
        'hotel_cost',
        'hotel_description',
        'payable_amount',
        'payment_status',
        'status',
        'created_by',
    ];

    // Define relationships

    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }

    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function departureFrom()
    {
        return $this->belongsTo(Place::class, 'dep_from');
    }

    public function departureTo()
    {
        return $this->belongsTo(Place::class, 'dep_to');
    }

    public function airlines()
    {
        return $this->belongsToMany(Airlines::class, 'booking_airline', 'booking_id', 'airline_id')
                    ->withTimestamps();
    }

    public function arrivalFrom()
    {
        return $this->belongsTo(Place::class, 'arri_from');
    }

    public function arrivalTo()
    {
        return $this->belongsTo(Place::class, 'arri_to');
    }


    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }


    public function passengers()
    {
        return $this->belongsToMany(Passenger::class, 'booking_passenger', 'booking_id', 'passenger_id')->withTimestamps();
    }

    public function hotels()
    {
        return $this->belongsToMany(Hotel::class, 'booking_hotel', 'booking_id', 'hotel_id')
                    ->withPivot('hotel_location', 'room_type_id', 'person_count', 'room_no', 'hotel_type')
                    ->withTimestamps();
    }

    public function roomTypes()
    {
        return $this->belongsToMany(RoomType::class, 'booking_hotel', 'booking_id', 'room_type_id')
                    ->withPivot('hotel_id', 'hotel_location', 'hotel_type', 'room_no', 'person_count')
                    ->withTimestamps();
    }

    public function payments()
    {
        return $this->hasMany(BookingPayment::class);
    }

    public function transportTypes()
    {
        return $this->belongsToMany(TransportType::class, 'booking_transport_type')
                    ->withPivot('seat_number', 'transport_cost', 'transport_description');
    }
}

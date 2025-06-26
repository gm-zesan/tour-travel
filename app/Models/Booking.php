<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    // fixed packages fields
    protected $fillable = [
        'booking_no',
        'booking_type',
        'source',
        'agent_id',
        'package_id',
        'client_id',
        'booking_person_count',

        'country_id',
        'visa_type',
        'visa_cost',
        'visa_person_count',
        'visa_total_cost',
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
        'ticket_person_count',
        'ticket_total_cost',
        'ticket_description',
        'visa_service',
        'ticket_service',
        'hotel_service',
        'transport_service',
        'other_service',

        'makkah_room_no',
        'madinah_room_no',
        'payable_amount',
        'payment_status',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'status' => BookingStatus::class,
        'payment_status' => PaymentStatus::class,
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

    


    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }


    public function passengers()
    {
        return $this->belongsToMany(Passenger::class, 'booking_passenger', 'booking_id', 'passenger_id')->withTimestamps();
    }

    public function transportTypes()
    {
        return $this->belongsToMany(TransportType::class, 'booking_transport_type', 'booking_id', 'transport_type_id')->withPivot('transport_title', 'seat_number', 'transport_from', 'transport_to', 'transport_cost','transport_person_count', 'transport_description')->withTimestamps();
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'booking_services');
    }

    public function hotels()
    {
        return $this->belongsToMany(Hotel::class, 'booking_hotel', 'booking_id', 'hotel_id')->withPivot('location_id', 'room_type_id', 'room_no', 'person_per_room', 'hotel_cost', 'hotel_person_count', 'hotel_description')->with('roomTypes')->withTimestamps();
    }

    public function airlines()
    {
        return $this->belongsToMany(Airlines::class, 'booking_airline', 'booking_id', 'airline_id')->withPivot('airline_type')->withTimestamps();
    }
    

    public function payments()
    {
        return $this->hasMany(BookingPayment::class);
    }





}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Passenger extends Model
{
    use HasFactory;
    protected $casts = [
        'date_of_birth' => 'datetime',
    ];
    protected $fillable = [
        'reference',
        'contact_book_id',
        'type',
        'passport_no',
        'nid_front_image',
        'nid_back_image',
    ];

    public function ticket()
    {
        return $this->belongsTo(AirTicket::class);
    }

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_passenger', 'passenger_id', 'booking_id')
                    ->withTimestamps();
    }

    public function contactBook()
    {
        return $this->belongsTo(ContactBook::class, 'contact_book_id');
    }
    
    
}

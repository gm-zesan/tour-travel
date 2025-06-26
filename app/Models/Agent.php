<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;
    protected $fillable = [
        'place_id',
        'contact_book_id',
        'commission_rate',
        'id_card_front_image',
        'id_card_back_image',
    ];
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class)->withDefault();
    }

    public function place()
    {
        return $this->belongsTo(Place::class)->withDefault();
    }

    public function clients()
    {
        return $this->hasMany(Client::class);
    }

    public function passengers()
    {
        return $this->hasMany(Passenger::class);
    }

    public function contactBook()
    {
        return $this->belongsTo(ContactBook::class, 'contact_book_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Flight extends Model
{
    use HasFactory;
    protected $fillable = [
        'from',
        'to',
        'airline_id',
        'flight_no',
        'fly_date',
        'departure_time',
        'arrival_time',
    ];

    public function fromAirport()
    {
        return $this->belongsTo(Airport::class, 'from');
    }

    public function toAirport()
    {
        return $this->belongsTo(Airport::class, 'to');
    }

    public function airline()
    {
        return $this->belongsTo(Airlines::class);
    }
}

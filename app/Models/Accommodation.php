<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Accommodation extends Model
{
    use HasFactory;
    protected $fillable = [
        'country_id',
        'city_id',
        'hotel_id',
        'room_type_id',
        'cost',
        // 'vendor_id',
        'person_per_room'
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }


    public function room_type()
    {
        return $this->belongsTo(RoomType::class);
    }

    // public function vendor()
    // {
    //     return $this->belongsTo(Vendor::class);
    // }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }
    
}

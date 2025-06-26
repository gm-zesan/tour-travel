<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourTransport extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'from',
        'to',
        'vendor_id',
        'details',
    ];


    public function from()
    {
        return $this->belongsTo(Place::class, 'from');
    }

    public function to()
    {
        return $this->belongsTo(Place::class, 'to');
    }
    

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}

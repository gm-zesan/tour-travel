<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    use HasFactory;
    protected $fillable = ['name','place_id','vendor_id', 'details'];

    public function place()
    {
        return $this->belongsTo(Place::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}

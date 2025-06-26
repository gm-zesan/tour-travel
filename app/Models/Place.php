<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    use HasFactory;
    protected $fillable = ['country_id', 'city_id', 'name'];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function($place) {
            if($place->hotels()->exists()){
                throw new \Exception("This place cannot be deleted because it is associated with one or more hotels.");
            }
        });
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function hotels(){
        return $this->hasMany(Hotel::class);
    }
}

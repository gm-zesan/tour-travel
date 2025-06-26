<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Airport extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'country_id',
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function($airport) {
            if($airport->departureTo()->exists() || $airport->departurFrom()->exists() || $airport->arrivalFrom()->exists() || $airport->arrivalTo()->exists()){
                throw new \Exception("This airport cannot be deleted because it is associated with one or more flights.");
            }
        });
    }

    public function airline(){
        return $this->hasMany(Airlines::class);
    }    
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
    public function departurFrom()
    {
        return $this->hasMany(Flight::class, 'dep_from');
    }
    public function departureTo()
    {
        return $this->hasMany(Flight::class, 'dep_to');
    }
    public function arrivalFrom()
    {
        return $this->hasMany(Flight::class, 'arri_from');
    }
    public function arrivalTo()
    {
        return $this->hasMany(Flight::class, 'arri_to');
    }
}

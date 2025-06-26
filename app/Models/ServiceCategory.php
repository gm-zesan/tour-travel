<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceCategory extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_name',
        'category_prefix',
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function($serviceCategory) {
            if($serviceCategory->services()->exists()){
                throw new \Exception("This service category cannot be deleted because it is associated with one or more services.");
            }
        });
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'service_category_service');
    }
    
}

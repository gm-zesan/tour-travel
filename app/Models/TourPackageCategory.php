<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class TourPackageCategory extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'is_show_in_home_page'
    ];

    public function tourPackages() : HasMany{
        return $this->hasMany(TourPackage::class);
    }

}

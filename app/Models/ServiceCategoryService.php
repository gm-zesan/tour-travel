<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceCategoryService extends Model
{
    use HasFactory;
    protected $table = 'service_category_service';
    protected $fillable = [
        'service_id',
        'service_category_id',
    ];

}

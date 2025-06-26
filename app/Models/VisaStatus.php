<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'visa_id',
        'status',
        'note'
    ];
}

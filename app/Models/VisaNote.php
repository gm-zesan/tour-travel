<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'visa_status_id',
        'note',
    ];
}

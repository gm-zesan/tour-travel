<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourGroup extends Model
{
    use HasFactory;
    protected $fillable = [
        'tour_name',
        'participant_no',
        'status',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Passport extends Model
{
    use HasFactory;
    protected $fillable = [
        'passenger_id',
        'passport_no',
        'name',
        'email',
        'phone',
        'n_id',
        'date_of_birth',
        'date_of_issue',
        'date_of_expiry',
        'passport_image',
        'other_documents',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function passenger()
    {
        return $this->belongsTo(Passenger::class);
    }
}

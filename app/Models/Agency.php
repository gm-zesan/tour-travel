<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'details',
        'agency_owner_id',
    ];

    public function agencyOwner()
    {
        return $this->belongsTo(User::class, 'agency_owner_id');
    }
}

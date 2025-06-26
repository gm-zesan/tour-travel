<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageTransportType extends Model
{
    use HasFactory;
    protected $fillable = [
        'package_id',
        'transport_type_id',
        'transport_title',
        'transport_from',
        'transport_to',
        'transport_description'
    ];

    public function transportType()
    {
        return $this->belongsTo(Package::class);
    }
}

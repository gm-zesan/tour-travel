<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisaDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'visa_id',
        'name',
        'documents',
    ];

    public function visa(): BelongsTo
    {
        return $this->belongsTo(Visa::class);
    }
}

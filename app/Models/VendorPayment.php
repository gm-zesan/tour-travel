<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorPayment extends Model
{
    use HasFactory;
    protected $fillable = [
        'vendor_id',
        'present_balance',
        'payment_method',
        'account',
        'transaction_no',
        'available_balance',
        'amount',
        'total_amount',
        'date',
        'note',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}

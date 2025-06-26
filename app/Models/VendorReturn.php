<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorReturn extends Model
{
    use HasFactory;
    protected $fillable = [
        'vendor_id',
        'present_balance',
        'payment_method_id',
        'available_balance',
        'return_account',
        'advance_amount',

        'return_balance',
        'return_amount',

        'return_date',
        'return_note',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function user(){
        return $this->belongsTo(User::class, 'return_account');
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }
}

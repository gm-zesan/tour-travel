<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'visa_id',
        'payment_method_id',
        'payment_account_id',
        'amount',
        'transaction_no',
        'discount',
        'payment_date',
        'money_receipt_no',
        'note',
    ];

    public function visa()
    {
        return $this->belongsTo(Visa::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function paymentAccount()
    {
        return $this->belongsTo(PaymentAccount::class);
    }
}

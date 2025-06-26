<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;
    protected $fillable = [
        'ticket_id',
        'payment_method',
        'account',
        'net_total',
        'paid',
        'due',
        'discount',
        'date',
        'money_receipt_no',
    ];

    public function ticket()
    {
        return $this->belongsTo(AirTicket::class);
    }

    public function paymentAccount()
    {
        return $this->hasOne(PaymentAccount::class);
    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentPayment extends Model
{
    use HasFactory;
    protected $fillable = [
        'agent_id',
        'booking_no',
        'payment_method',
        'available_balance',
        'amount',
        'received_amount',
        'money_receipt_no',
        'note',
        
    ];
    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
}

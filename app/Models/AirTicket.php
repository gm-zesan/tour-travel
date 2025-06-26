<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AirTicket extends Model
{
    use HasFactory;
    protected $fillable = [
        'client_id',
        'agent_id',
        'vendor_id',
        'airline_id',
        'sales_by',
        'invoice_no',
        'sales_date',
        'due_date',
        'ticket_no',
        'gross_fare',
        'base_fare',
        'commission_in_percentage',
        'commission_amount',
        'discount',
        'bonus',
        'extra_fee',
        'other_expense',
        'vat',
        'tax',
        'pnr_no',
        'gds',
        'issue_date',
        'journey_date',
        'return_date',
        'airticket_class',
        'airticket_type',
        'client_price',
        'profit',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function airline()
    {
        return $this->belongsTo(Airlines::class);
    }

    public function salesBy()
    {
        return $this->belongsTo(User::class, 'sales_by');
    }
}

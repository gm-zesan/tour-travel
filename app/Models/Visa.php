<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Visa extends Model
{
    use HasFactory;
    protected $fillable = [
        'client_id',
        'sales_by',
        'agent_id',
        'vendor_id',
        'visa_type_id',
        'passenger_id',
        'country_id',
        'service_id',
        'payment_method_id',
        'invoice_no',
        'sale_date',
        'due_date',
        'cost_price',
        'profit',
        'subtotal',
        'discount',
        'service_charge',
        'vat_tax',
        'agent_commission',
        'net_total',
        'note',
        'status',
    ];

    public function visaDocuments(): HasMany
    {
        return $this->hasMany(VisaDocument::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
    
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }


    public function salesBy()
    {
        return $this->belongsTo(User::class, 'sales_by');
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function visaType()
    {
        return $this->belongsTo(VisaType::class);
    }

    public function passenger()
    {
        return $this->belongsTo(Passenger::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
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

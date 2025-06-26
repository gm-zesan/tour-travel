<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;
    protected $fillable = [
        'client_type_id',
        'agent_id',
        'contact_book_id',
        'source',
        'trade_license',
    ];

    public function serviceCategory()
    {
        return $this->belongsTo(ServiceCategory::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'client_services');
    }
    

    public function designation(){
        return $this->belongsTo(Designation::class);
    }

    public function agent(){
        return $this->belongsTo(Agent::class);
    }

    public function clientServices(){
        return $this->hasMany(ClientService::class);
    }

    public function clientType(){
        return $this->belongsTo(ClientType::class);
    }

    public function passengers(){
        return $this->hasMany(Passenger::class);
    }

    public function contactBook()
    {
        return $this->belongsTo(ContactBook::class, 'contact_book_id');
    }
}

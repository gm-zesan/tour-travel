<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactBook extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone_no',
        'nid',
        'address',
        'gender',
        'date_of_birth',
        'image',
        'description',
    ];

    public function user(){
        return $this->hasOne(User::class, 'contact_book_id');
    }

    
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;
    protected $fillable = [
        'idcard_no',
        'name',
        'department_id',
        'designation_id',
        'phone',
        'email',
        'date_of_birth',
        'blood_group',
        'salary',
        'commission',
        'address',
        'apointment_date',
        'joining_date',
        'status',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }
}

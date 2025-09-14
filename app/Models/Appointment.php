<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_name',
        'owner_email',
        'owner_phone',
        'pet_name',
        'pet_type',
        'pet_age',
        'message',
        'doctor_id', 
        'status',    
    ];

    // Define relationship to Doctor
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'specialty',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'date',
        'time',
        'status',
        'priority',
        'reason'
    ];

    // العلاقة مع المريض
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    // العلاقة مع الطبيب
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
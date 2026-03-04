<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiAnalysis extends Model
{
    use HasFactory;

    protected $fillable = ['patient_id','symptoms','result','suggested_specialty'];

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }
}
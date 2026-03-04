<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disease extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'specialty'];

    public function symptoms()
    {
        return $this->belongsToMany(Symptom::class, 'disease_symptom');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MissionConfirmation extends Model
{
    use HasFactory;

    protected $fillable = [
        'mission_id',
        'user_id',
        'confirmation_type',
        'confirmed_at',
        'comments',
        'arrival_time',
        'departure_time'
    ];

    protected $casts = [
        'confirmed_at' => 'datetime',
        'arrival_time' => 'datetime',
        'departure_time' => 'datetime',
    ];

    public function mission()
    {
        return $this->belongsTo(Mission::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
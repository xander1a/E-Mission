<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'function',
        'phone',
        'is_supervisor',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_supervisor' => 'boolean',
        ];
    }

    public function missions()
    {
        return $this->hasMany(Mission::class);
    }

    public function supervisedMissions()
    {
        return $this->hasMany(Mission::class, 'supervisor_id');
    }

    public function confirmations()
    {
        return $this->hasMany(MissionConfirmation::class);
    }
}
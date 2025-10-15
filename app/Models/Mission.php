<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'purpose',
        'destination',
        'means_of_transport',
        'departure_date',
        'returning_date',
        'duration',
        'account_number',
        'mission_allowances',
        'supervisor_id',
        'status',
        'teacher_id',
        'daf_approval',
        'teacher_approval',
        'supervisor_approval',
        'destination_approval',
        'coporo_approval',
    ];

    protected $casts = [
        'departure_date' => 'date',
        'returning_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function confirmations()
    {
        return $this->hasMany(MissionConfirmation::class);
    }

    public function supervisorConfirmation()
    {
        return $this->hasOne(MissionConfirmation::class)->where('confirmation_type', 'supervisor');
    }

    public function destinationConfirmation()
    {
        return $this->hasOne(MissionConfirmation::class)->where('confirmation_type', 'destination_institution');
    }
    public function confirmation()
{
    return $this->hasOne(\App\Models\MissionConfirmation::class, 'mission_id');
}
public function reports()
{
    return $this->hasMany(Report::class);
}

}
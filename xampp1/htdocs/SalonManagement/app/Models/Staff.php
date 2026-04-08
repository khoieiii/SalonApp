<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Appointment;
use App\Models\WorkShift;

class Staff extends Authenticatable
{
    // table name is irregular (plural is still 'staff'), our migration uses 'staffs'
    protected $table = 'staffs';

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'specialty',
        'role',
        'active',
    ];

    protected $hidden = [
        'password',
    ];

    // relationship to appointments
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Scopes for roles and active status
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeRole($query, $role)
    {
        return $query->where('role', $role);
    }

    // relationship to services
    public function services()
    {
        return $this->belongsToMany(Service::class, 'service_staff');
    }

    public function workShifts()
    {
        return $this->hasMany(WorkShift::class);
    }
}

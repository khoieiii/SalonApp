<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    // những trường có thể gán hàng loạt
    protected $fillable = [
        'name',
        'category',
        'price',
        'duration',
    ];

    // relationship to staff
    public function staffs()
    {
        return $this->belongsToMany(Staff::class, 'service_staff');
    }

    // relationship to appointments (đơn lẻ - cho backward compat)
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    // relationship to appointments (nhiều dịch vụ)
    public function appointmentItems()
    {
        return $this->belongsToMany(Appointment::class, 'appointment_service');
    }
}

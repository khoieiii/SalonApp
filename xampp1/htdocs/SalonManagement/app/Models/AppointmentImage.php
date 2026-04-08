<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentImage extends Model
{
    protected $fillable = [
        'appointment_id',
        'image_path',
        'image_type',
        'caption',
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function getUrlAttribute()
    {
        return asset('storage/' . $this->image_path);
    }
}

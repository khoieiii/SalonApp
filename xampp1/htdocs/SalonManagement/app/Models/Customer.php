<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'password',
        'google_id',
        'otp_code',
        'otp_expires_at',
        'is_verified',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function latestAppointment()
    {
        return $this->hasOne(Appointment::class)->latestOfMany('appointment_date');
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function productOrders()
    {
        return $this->hasMany(ProductOrder::class);
    }

    // Get all images from customer's appointments
    public function allImages()
    {
        return $this->hasManyThrough(
            AppointmentImage::class,
            Appointment::class,
            'customer_id',
            'appointment_id'
        )->orderByDesc('created_at');
    }
}

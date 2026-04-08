<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppointmentService extends Model
{
    protected $table = 'appointment_services';

    protected $fillable = [
        'appointment_id',
        'service_id',
        'staff_id',
        'price',
        'duration',
        'work_status',
        'start_time',
        'end_time',
        'note',
    ];

    protected $casts = [
        'price'    => 'decimal:2',
        'duration' => 'integer',
    ];

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function getTotalPriceAttribute(): float
    {
        return (float) ($this->price ?? 0);
    }
}

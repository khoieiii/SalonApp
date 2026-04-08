<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkShift extends Model
{
    protected $fillable = [
        'staff_id',
        'shift_date',
        'start_time',
        'end_time',
        'note',
    ];

    protected $casts = [
        'shift_date' => 'date',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}

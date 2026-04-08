<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Service;
use App\Models\Staff;
use App\Models\Customer;

class Appointment extends Model
{
    protected $fillable = [
        'customer_id',
        'service_id',
        'staff_id',
        'client_name',
        'note',
        'status',
        'work_status',
        'appointment_date',
        'appointment_time',
        'duration',
        'appointment_type',
        'amount',
        'paid_amount',
        'payment_status',
        'payment_method',
        'payment_date',
    ];

    protected $casts = [
        'appointment_date' => 'datetime',
    ];

    // Relationship với Service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    // Relationship với Staff
    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    // Relationship voi Customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Multi-service: nhiều dịch vụ cho 1 cuộc hẹn
    public function services()
    {
        return $this->belongsToMany(Service::class, 'appointment_service')
            ->withTimestamps();
    }

    // Multi-staff: nhiều nhân viên phục vụ 1 cuộc hẹn
    public function staffs()
    {
        return $this->belongsToMany(\App\Models\Staff::class, 'appointment_staff')
            ->withTimestamps();
    }

    // Chi tiết dịch vụ: service + staff được assign riêng cho mỗi dòng
    public function appointmentServices()
    {
        return $this->hasMany(\App\Models\AppointmentService::class);
    }

    // Hình ảnh sau khi hoàn thành dịch vụ
    public function images()
    {
        return $this->hasMany(\App\Models\AppointmentImage::class);
    }

    // Tính tổng giá của tất cả dịch vụ
    public function getTotalPriceAttribute(): float
    {
        if ($this->amount > 0) {
            return (float) $this->amount;
        }
        return $this->services()->sum('price') ?: ($this->service?->price ?? 0);
    }

    // Tính tổng thời lượng
    public function getTotalDurationAttribute(): int
    {
        return $this->services()->sum('duration') ?: ($this->duration ?? 60);
    }

    // Danh sách tên dịch vụ (comma-separated)
    public function getServiceNamesAttribute(): string
    {
        $names = $this->services()->pluck('name')->toArray();
        if (empty($names) && $this->service) {
            $names[] = $this->service->name;
        }
        return implode(', ', $names) ?: 'Dịch vụ';
    }
}

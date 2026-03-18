<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    // Cho phép Laravel lưu các trường này vào Database
    protected $fillable = [
        'name',
        'phone',
        'rank',
        'preferences'
    ];
    // app/Models/Customer.php
    public function serviceHistories()
    {
        // Liên kết 1-Nhiều: Một khách có nhiều lịch sử
        return $this->hasMany(ServiceHistory::class)->orderBy('created_at', 'desc');
    }
}

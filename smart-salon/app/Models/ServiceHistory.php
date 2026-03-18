<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceHistory extends Model {
    protected $fillable = ['customer_id', 'employee_id', 'total_amount', 'image_path', 'notes'];

    // Liên kết: Một lịch sử thuộc về một khách hàng
    public function customer() {
        return $this->belongsTo(Customer::class);
    }
}

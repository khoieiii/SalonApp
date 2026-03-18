<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = ['customer_id', 'employee_id', 'service_name', 'price', 'commission_amount', 'result_image'];

    public static function createWithCommission($data)
    {

        $employee = \App\Models\Employee::find($data['employee_id']);
        // Tính hoa hồng: Giá tiền * % hoa hồng của thợ / 100
        $data['commission_amount'] = ($data['price'] * $employee->commission_rate) / 100;

        return self::create($data);
    }
}

<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Service;
use App\Models\ServiceHistory;
use App\Models\Employee;

class PaymentController extends Controller {
    public function index(Request $request) {
        $phone = $request->get('phone');
        $customer = null;

        if ($phone) {
            $customer = Customer::where('phone', $phone)->first();
        }

        $services = Service::all();
        $employees = Employee::all();

        return view('payments.index', compact('customer', 'services', 'employees'));
    }

    public function store(Request $request) {
        // 1. Kiểm tra dữ liệu đầu vào
        $request->validate([
            'customer_id' => 'required',
            'employee_id' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg|max:2048' // Giới hạn ảnh 2MB
        ]);

        // 2. Xử lý lưu ảnh vào thư mục public/uploads
        $path = null;
        if ($request->hasFile('image')) {
            $fileName = time() . '_' . $request->file('image')->getClientOriginalName();
            $path = $request->file('image')->storeAs('salon_results', $fileName, 'public');
        }

        // 3. Lưu vào database
        ServiceHistory::create([
            'customer_id' => $request->customer_id,
            'employee_id' => $request->employee_id,
            'total_amount' => $request->total_amount,
            'image_path' => $path,
            'notes' => $request->notes,
        ]);

        return redirect('/customers')->with('success', 'Thanh toán và lưu lịch sử thành công!');
    }

}

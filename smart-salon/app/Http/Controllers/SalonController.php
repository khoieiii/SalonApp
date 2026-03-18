<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Employee;

class SalonController extends Controller
{
    // --- QUẢN LÝ KHÁCH HÀNG ---
    public function customers() {
        $customers = Customer::orderBy('created_at', 'desc')->get();
        return view('customers.index', compact('customers'));
    }

    public function storeCustomer(Request $request) {
        Customer::create($request->all());
        return redirect('/customers')->with('success', 'Đã thêm khách hàng!');
    }

    public function updateCustomer(Request $request, $id) {
        $customer = Customer::findOrFail($id);
        $customer->update($request->all());
        return redirect('/customers')->with('success', 'Đã cập nhật hồ sơ!');
    }

    public function deleteCustomer($id) {
        Customer::destroy($id);
        return redirect('/customers');
    }

    // --- QUẢN LÝ NHÂN VIÊN ---
    public function employees() {
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
    }

    public function storeEmployee(Request $request) {
        Employee::create($request->all());
        return redirect('/employees');
    }

    public function deleteEmployee($id) {
        Employee::destroy($id);
        return redirect('/employees');
    }

    public function show($id)
    {
        // Lấy khách hàng cùng với lịch sử dịch vụ của họ
        $customer = \App\Models\Customer::with('serviceHistories')->findOrFail($id);

        return view('customers.show', compact('customer'));
    }
}

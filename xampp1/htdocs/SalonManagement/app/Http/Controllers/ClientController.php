<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Appointment;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $customers = Customer::query()
            ->with(['latestAppointment.service'])
            ->orderBy('name')
            ->get();

        return view('dashboard.clients.index', compact('customers'));
    }

    public function show(Customer $customer)
    {
        // Load all appointments with related data
        $customer->load([
            'appointments.service',
            'appointments.staff',
            'appointments.images',
            'appointments.services',
        ]);

        return view('dashboard.clients.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('dashboard.clients.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:25',
            'address' => 'nullable|string|max:500',
        ]);

        $customer->update($data);

        return redirect()->route('clients.show', $customer)
            ->with('success', 'Cập nhật thông tin khách hàng thành công.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffAppointmentsController extends Controller
{
    public function index()
    {
        $staff = Auth::guard('staff')->user();

        $appointments = Appointment::query()
            ->with(['service', 'customer', 'staff', 'images'])
            ->where('staff_id', $staff->id)
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'asc')
            ->get();

        return view('dashboard.staff.appointments.index', compact('appointments', 'staff'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;

class EmployeeDashboardController extends Controller
{
    /**
     * Trang Dashboard dành riêng cho nhân viên (employee).
     * Hiển thị lịch hẹn của nhân viên và trạng thái công việc.
     */
    public function index()
    {
        $staff = Auth::guard('staff')->user();

        // Lịch hẹn của nhân viên
        $appointments = Appointment::with(['services', 'service', 'customer'])
            ->where('staff_id', $staff->id)
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'asc')
            ->limit(10)
            ->get();

        // Thống kê nhanh
        $todayAppointments = Appointment::where('staff_id', $staff->id)
            ->whereDate('appointment_date', today())
            ->count();

        $pendingAppointments = Appointment::where('staff_id', $staff->id)
            ->where('status', 'pending')
            ->count();

        $processingAppointments = Appointment::where('staff_id', $staff->id)
            ->where('status', 'processing')
            ->count();

        $completedToday = Appointment::where('staff_id', $staff->id)
            ->where('status', 'completed')
            ->whereDate('appointment_date', today())
            ->count();

        return view('dashboard.staff.employee-dashboard', compact(
            'staff',
            'appointments',
            'todayAppointments',
            'pendingAppointments',
            'processingAppointments',
            'completedToday'
        ));
    }
}

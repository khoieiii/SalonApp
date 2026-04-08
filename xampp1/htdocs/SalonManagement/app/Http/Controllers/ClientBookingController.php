<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Staff;
use App\Models\WorkShift;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientBookingController extends Controller
{
    public function index()
    {
        $services = Service::query()->orderBy('id')->get();

        $staff = Staff::with(['services:id'])
            ->active()
            ->whereRaw("LOWER(TRIM(COALESCE(role, ''))) NOT IN ('admin', 'manager', 'general')")
            ->where(function ($query) {
                $query->whereNull('specialty')
                    ->orWhereRaw('LOWER(specialty) != ?', ['general']);
            })
            ->get();

        $staffLookup = $staff->map(function (Staff $s) {
            return [
                'id'          => (int) $s->id,
                'name'        => $s->name,
                'service_ids' => $s->services->pluck('id')->map(fn($id) => (int) $id)->values()->all(),
            ];
        })->values()->all();

        return view('client.home', compact('services', 'staffLookup'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_name'      => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:25',
            'customer_email'  => 'nullable|email|max:255',
            'service_ids'      => 'required|array|min:1',
            'service_ids.*'    => 'exists:services,id',
            'staff_id'         => 'required|exists:staffs,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required|date_format:H:i',
            'note'             => 'nullable|string',
        ]);

        $services = Service::whereIn('id', $data['service_ids'])->get();

        // Tinh tong thoi gian va tong gia
        $totalDuration = (int) $services->sum('duration');
        $totalAmount   = (float) $services->sum('price');

        $isStaffAvailable = $this->staffIsAvailableInShift(
            (int) $data['staff_id'],
            $data['appointment_date'],
            $data['appointment_time'],
            $totalDuration
        );

        if (!$isStaffAvailable) {
            return back()->withErrors([
                'staff_id' => 'Nhan vien khong co ca lam phu hop voi khung gio da chon.',
            ])->withInput();
        }

        // Tim hoac tao customer theo so dien thoai
        $customer = Customer::query()->where('phone', $data['customer_phone'])->first();

        if (!$customer) {
            $customer = new Customer();
            $customer->phone = $data['customer_phone'];
            $customer->name  = $data['client_name'];
        }

        $customer->name = $data['client_name'];
        if (!empty($data['customer_email'])) {
            $customer->email = $data['customer_email'];
        }
        $customer->save();

        // Tao appointment
        $appointment = Appointment::create([
            'service_id'       => $services->first()->id,
            'staff_id'         => $data['staff_id'],
            'client_name'      => $customer->name,
            'note'             => $data['note'] ?? null,
            'appointment_date' => $data['appointment_date'],
            'appointment_time' => $data['appointment_time'],
            'duration'         => $totalDuration,
            'appointment_type' => null,
            'status'           => 'pending',
            'amount'           => $totalAmount,
            'paid_amount'      => 0,
            'payment_status'   => 'unpaid',
            'payment_method'   => null,
            'viet_qr_id'       => null,
            'payment_date'     => null,
        ]);

        // Gan nhieu dich vu qua pivot
        $appointment->services()->attach($services->pluck('id'));

        return redirect()->route('client.booking.success', $appointment->id);
    }

    public function success(int $appointmentId)
    {
        $appointment = Appointment::with(['services', 'staff'])
            ->findOrFail($appointmentId);

        return view('client.booking-success', compact('appointment'));
    }

    private function staffIsAvailableInShift(int $staffId, string $appointmentDate, string $appointmentTime, int $duration): bool
    {
        $start = Carbon::createFromFormat('H:i', $appointmentTime);
        $end   = (clone $start)->addMinutes(max($duration, 0));

        return WorkShift::query()
            ->where('staff_id', $staffId)
            ->whereDate('shift_date', $appointmentDate)
            ->whereTime('start_time', '<=', $start->format('H:i:s'))
            ->whereTime('end_time',   '>=', $end->format('H:i:s'))
            ->exists();
    }
}

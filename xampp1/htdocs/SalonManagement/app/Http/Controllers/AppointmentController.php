<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentService;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Staff;
use App\Models\WorkShift;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AppointmentController extends Controller
{
    private function customerBookableServices()
    {
        return Service::query()
            ->orderBy('name')
            ->get(['id', 'name', 'price', 'duration']);
    }

    /**
     * Lưu chi tiết dịch vụ vào bảng appointment_services.
     * Mỗi dòng = service + staff + price + duration + work_status.
     * @param array|null $staffIds Mảng các staff_id hoặc null
     */
    private function saveAppointmentServices(Appointment $appointment, array $serviceIds, array|null $staffIds = null): void
    {
        // Xoá chi tiết cũ
        AppointmentService::where('appointment_id', $appointment->id)->delete();
        DB::table('appointment_staff')->where('appointment_id', $appointment->id)->delete();

        $now = now();
        $totalPrice = 0;
        $totalDuration = 0;
        $usedStaffIds = [];

        foreach ($serviceIds as $svcId) {
            $svc = Service::find($svcId);
            if (!$svc) continue;

            AppointmentService::create([
                'appointment_id' => $appointment->id,
                'service_id'     => $svcId,
                'staff_id'       => is_array($staffIds) && isset($staffIds[0]) ? $staffIds[0] : null,
                'price'          => $svc->price,
                'duration'       => $svc->duration,
                'work_status'    => 'not_started',
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);

            $totalPrice    += (float) $svc->price;
            $totalDuration += (int) $svc->duration;

            if (is_array($staffIds)) {
                foreach ($staffIds as $sid) {
                    $sid = (int) $sid;
                    if ($sid > 0 && !in_array($sid, $usedStaffIds)) {
                        $usedStaffIds[] = $sid;
                    }
                }
            }
        }

        // Sync appointment_staff
        if (!empty($usedStaffIds)) {
            $rows = array_map(fn($sid) => [
                'appointment_id' => $appointment->id,
                'staff_id'       => $sid,
                'created_at'     => $now,
                'updated_at'     => $now,
            ], $usedStaffIds);
            DB::table('appointment_staff')->insert($rows);
        }

        // Cập nhật appointment cha
        $appointment->update([
            'service_id' => $serviceIds[0] ?? null,
            'staff_id'   => $usedStaffIds[0] ?? null,
            'amount'     => $totalPrice,
            'duration'   => $totalDuration ?: null,
        ]);
    }

    private function customerBookableStaff()
    {
        return Staff::query()
            ->with(['services:id,name'])
            ->where('active', true)
            ->whereRaw("LOWER(TRIM(COALESCE(role, ''))) NOT IN ('admin', 'manager', 'general')")
            ->whereHas('services')
            ->orderBy('name')
            ->get(['id', 'name', 'specialty', 'active']);
    }

    private function bookingTimeSlots(): array
    {
        return collect(range(9, 17))
            ->map(fn (int $hour) => sprintf('%02d:00', $hour))
            ->all();
    }

    private function staffIsAvailableInShift(int $staffId, string $appointmentDate, string $appointmentTime, int $duration): bool
    {
        $start = Carbon::createFromFormat('H:i', $appointmentTime);
        $end = (clone $start)->addMinutes(max($duration, 0));

        return WorkShift::query()
            ->where('staff_id', $staffId)
            ->whereDate('shift_date', $appointmentDate)
            ->whereTime('start_time', '<=', $start->format('H:i:s'))
            ->whereTime('end_time', '>=', $end->format('H:i:s'))
            ->exists();
    }

    private function staffHasConflictingAppointment(int $staffId, string $appointmentDate, string $appointmentTime, int $duration, ?int $exceptAppointmentId = null): bool
    {
        $start = Carbon::createFromFormat('H:i', $appointmentTime);
        $end = (clone $start)->addMinutes(max($duration, 0));

        return Appointment::query()
            ->when($exceptAppointmentId, fn ($q) => $q->where('id', '!=', $exceptAppointmentId))
            ->where('staff_id', $staffId)
            ->where('status', '!=', 'cancelled')
            ->whereDate('appointment_date', $appointmentDate)
            ->where(function ($query) use ($start, $end) {
                $query->whereTime('appointment_time', '<', $end->format('H:i:s'))
                    ->whereRaw('ADDTIME(appointment_time, SEC_TO_TIME(duration * 60)) > ?', [$start->format('H:i:s')]);
            })
            ->exists();
    }

    public function showStoreBooking()
    {
        $services = $this->customerBookableServices();
        $staffMembers = $this->customerBookableStaff();
        $timeSlots = $this->bookingTimeSlots();

        $appointments = Appointment::with(['service:id,duration', 'services'])
            ->where('status', '!=', 'cancelled')
            ->whereDate('appointment_date', '>=', today())
            ->get()
            ->map(fn ($a) => [
                'staff_id' => $a->staff_id ? (int) $a->staff_id : 0,
                'date'     => Carbon::parse($a->appointment_date)->format('Y-m-d'),
                'time'     => Carbon::parse($a->appointment_time)->format('H:i'),
                'duration' => $a->services->count() > 0
                    ? (int) $a->services->sum('duration')
                    : (int) ($a->service?->duration ?? 60),
            ])
            ->values();

        return view('store.book', compact('services', 'staffMembers', 'timeSlots', 'appointments'));
    }

    public function index()
    {
        $appointments = Appointment::with(['staff', 'services', 'service', 'customer', 'staffs', 'appointmentServices.service'])->latest()->get();
        $todayCount = Appointment::whereDate('appointment_date', today())->count();
        $upcomingCount = Appointment::whereDate('appointment_date', '>', today())->count();
        $completedCount = Appointment::where('status', 'completed')->count();
        $totalCount = Appointment::count();

        $services = Service::all();
        $staff = Staff::with(['services:id'])
            ->where('active', true)
            ->whereRaw("LOWER(TRIM(COALESCE(role, ''))) NOT IN ('admin', 'manager', 'general')")
            ->where(function ($query) {
                $query->whereNull('specialty')
                    ->orWhereRaw('LOWER(specialty) != ?', ['general']);
            })
            ->whereHas('services')
            ->get();
        $customers = Customer::all();
        $workShifts = WorkShift::query()
            ->whereIn('staff_id', $staff->pluck('id'))
            ->get(['staff_id', 'shift_date', 'start_time', 'end_time']);
        $upcomingAppointments = Appointment::with(['customer', 'services', 'service', 'staff', 'staffs', 'appointmentServices.service'])
            ->where(function ($query) {
                $query->whereDate('appointment_date', '>', today())
                    ->orWhere(function ($innerQuery) {
                        $innerQuery->whereDate('appointment_date', today())
                            ->whereTime('appointment_time', '>=', now()->format('H:i:s'));
                    });
            })
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->limit(8)
            ->get();

        return view('dashboard.schedule.index', compact(
            'appointments',
            'todayCount',
            'upcomingCount',
            'completedCount',
            'totalCount',
            'services',
            'staff',
            'customers',
            'workShifts',
            'upcomingAppointments'
        ));
    }

    public function storeFromStore(Request $request)
    {
        $timeSlots = $this->bookingTimeSlots();

        $data = $request->validate([
            'is_guest' => 'nullable|boolean',
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:25',
            'email' => 'nullable|email|max:255',
            'service_ids' => 'required|array|min:1',
            'service_ids.*' => 'exists:services,id',
            'staff_id' => 'nullable|exists:staffs,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|in:' . implode(',', $timeSlots),
            'note' => 'nullable|string',
        ]);

        $customer = Auth::guard('customer')->user();
        $isGuest = $request->boolean('is_guest') || !$customer;

        if ($isGuest) {
            $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:25',
            ]);
        }

        $serviceIds = array_values(array_unique(array_map('intval', $data['service_ids'])));
        $selectedServices = Service::whereIn('id', $serviceIds)->get();
        if ($selectedServices->count() !== count($serviceIds)) {
            return back()->withErrors(['service_ids' => 'Dịch vụ không hợp lệ.'])->withInput();
        }

        $totalDuration = (int) $selectedServices->sum('duration');
        $totalPrice = (float) $selectedServices->sum('price');

        $eligibleStaff = Staff::query()
            ->with('services')
            ->where('active', true)
            ->whereRaw("LOWER(TRIM(COALESCE(role, ''))) NOT IN ('admin', 'manager', 'general')")
            ->orderBy('name')
            ->get()
            ->filter(function ($staff) use ($serviceIds) {
                $ids = $staff->services->pluck('id')->map(fn ($id) => (int) $id)->all();

                return count(array_intersect($serviceIds, $ids)) === count($serviceIds);
            })
            ->values();

        $selectedStaff = null;
        if (!empty($data['staff_id'])) {
            if ($eligibleStaff->isEmpty()) {
                return back()
                    ->withErrors(['service_ids' => 'Không có nhân viên nào phụ trách đủ các dịch vụ đã chọn.'])
                    ->withInput();
            }
            $selectedStaff = $eligibleStaff->firstWhere('id', (int) $data['staff_id']);
            if (!$selectedStaff) {
                return back()
                    ->withErrors(['staff_id' => 'Nhân viên đã chọn không hỗ trợ đủ các dịch vụ này.'])
                    ->withInput();
            }
            $isStaffAvailable = $this->staffIsAvailableInShift(
                (int) $selectedStaff->id,
                $data['appointment_date'],
                $data['appointment_time'],
                $totalDuration
            );
            if (!$isStaffAvailable) {
                return back()
                    ->withErrors(['staff_id' => 'Nhân viên không có ca làm phù hợp với khung giờ đã chọn.'])
                    ->withInput();
            }
            $hasConflict = $this->staffHasConflictingAppointment(
                (int) $selectedStaff->id,
                $data['appointment_date'],
                $data['appointment_time'],
                $totalDuration
            );
            if ($hasConflict) {
                return back()
                    ->withErrors(['appointment_time' => 'Khung giờ này nhân viên đã có lịch. Vui lòng chọn khung giờ khác.'])
                    ->withInput();
            }
        }

        $clientName = $customer?->name ?? ($data['name'] ?? '');

        $appointmentData = [
            'service_id' => $serviceIds[0],
            'staff_id' => $selectedStaff?->id,
            'client_name' => $clientName,
            'note' => $data['note'] ?? null,
            'status' => 'pending',
            'appointment_date' => $data['appointment_date'],
            'appointment_time' => $data['appointment_time'],
            'duration' => $totalDuration,
            'appointment_type' => $customer ? 'customer' : 'guest',
            'amount' => $totalPrice,
        ];

        if (Schema::hasColumn('appointments', 'customer_id') && $customer) {
            $appointmentData['customer_id'] = $customer->id;
        }

        $appointment = Appointment::create($appointmentData);
        $this->saveAppointmentServices($appointment, $serviceIds, $selectedStaff ? [$selectedStaff->id] : null);

        return redirect()
            ->route('store.book')
            ->with('success', 'Đặt lịch thành công!');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'service_ids' => 'required|array|min:1',
            'service_ids.*' => 'exists:services,id',
            'staff_id' => 'nullable|exists:staffs,id',
            'client_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:25',
            'customer_email' => 'nullable|email|max:255',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required|date_format:H:i',
            'appointment_type' => 'nullable|string',
            'note' => 'nullable|string',
        ]);

        $selectedServices = Service::whereIn('id', $data['service_ids'])->get();
        $totalDuration = (int) $selectedServices->sum('duration');
        $totalPrice = (float) $selectedServices->sum('price');

        $staffId = !empty($data['staff_id']) ? (int) $data['staff_id'] : null;

        if ($staffId) {
            $isStaffAvailable = $this->staffIsAvailableInShift(
                $staffId,
                $data['appointment_date'],
                $data['appointment_time'],
                $totalDuration
            );

            if (!$isStaffAvailable) {
                $message = 'Nhân viên không có ca làm phù hợp với khung giờ đã chọn.';

                if ($request->wantsJson()) {
                    return response()->json([
                        'message' => $message,
                        'errors' => [
                            'staff_id' => [$message],
                        ],
                    ], 422);
                }

                return back()
                    ->withErrors(['staff_id' => $message])
                    ->withInput();
            }

            if ($this->staffHasConflictingAppointment(
                $staffId,
                $data['appointment_date'],
                $data['appointment_time'],
                $totalDuration
            )) {
                $message = 'Khung giờ này nhân viên đã có lịch.';

                if ($request->wantsJson()) {
                    return response()->json([
                        'message' => $message,
                        'errors' => ['appointment_time' => [$message]],
                    ], 422);
                }

                return back()
                    ->withErrors(['appointment_time' => $message])
                    ->withInput();
            }
        }

        $customer = null;

        if (!empty($data['customer_id'])) {
            $customer = Customer::find($data['customer_id']);
        }

        if (!$customer) {
            $customerQuery = Customer::query();

            if (!empty($data['customer_phone'])) {
                $customerQuery->where('phone', $data['customer_phone']);
            } else {
                $customerQuery->where('name', $data['client_name']);
            }

            $customer = $customerQuery->first();
        }

        if (!$customer) {
            $customer = new Customer();
        }

        $customer->name = $data['client_name'];
        if (!empty($data['customer_phone'])) {
            $customer->phone = $data['customer_phone'];
        }
        if (!empty($data['customer_email'])) {
            $customer->email = $data['customer_email'];
        }
        $customer->save();

        $serviceIds = $data['service_ids'];
        unset($data['service_ids']);

        $appointmentPayload = array_merge($data, [
            'service_id' => (int) $serviceIds[0],
            'staff_id' => $staffId ?: null,
            'customer_id' => $customer->id,
            'client_name' => $customer->name,
            'status' => 'pending',
            'duration' => $totalDuration,
            'amount' => $totalPrice,
        ]);
        unset($appointmentPayload['customer_phone'], $appointmentPayload['customer_email']);

        $appointment = Appointment::create($appointmentPayload);
        $this->saveAppointmentServices($appointment, $serviceIds, $staffId ? [$staffId] : null);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Lịch hẹn đã được lưu.',
            ]);
        }

        return redirect()
            ->route('schedule.index')
            ->with('success', 'Lịch hẹn đã được lưu.');
    }

    public function update(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'service_ids' => 'nullable|array|min:1',
            'service_ids.*' => 'exists:services,id',
            'staff_id' => 'nullable|exists:staffs,id',
            'staff_ids' => 'nullable|array',
            'staff_ids.*' => 'exists:staffs,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required|date_format:H:i',
            'note' => 'nullable|string',
            'work_status' => 'nullable|in:not_started,in_progress,completed',
            'payment_status' => 'nullable|in:unpaid,paid,partial',
            'paid_amount' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string|in:cash,vietqr',
        ]);

        $serviceIds = $data['service_ids'] ?? null;
        $services = $serviceIds ? Service::whereIn('id', $serviceIds)->get() : null;
        $totalDuration = $services ? (int) $services->sum('duration') : (int) ($appointment->duration ?? 0);
        $totalPrice = $services ? (float) $services->sum('price') : (float) ($appointment->amount ?? 0);

        $staffId = !empty($data['staff_id']) ? (int) $data['staff_id'] : null;

        // Support staff_ids[] for multi-staff assignment
        $allStaffIds = [];
        $rawStaffIds = $request->input('staff_ids', []);
        if (is_string($rawStaffIds)) {
            $rawStaffIds = array_filter(array_map('trim', explode(',', $rawStaffIds)));
        }
        foreach ((array) $rawStaffIds as $sid) {
            $sid = (int) $sid;
            if ($sid > 0 && !in_array($sid, $allStaffIds)) {
                $allStaffIds[] = $sid;
            }
        }
        if (empty($allStaffIds) && $staffId) {
            $allStaffIds = [$staffId];
        }

        if ($staffId) {
            $isStaffAvailable = $this->staffIsAvailableInShift(
                $staffId,
                $data['appointment_date'],
                $data['appointment_time'],
                $totalDuration
            );

            if (!$isStaffAvailable) {
                $message = 'Nhân viên không có ca làm phù hợp với khung giờ đã chọn.';

                if ($request->wantsJson()) {
                    return response()->json([
                        'message' => $message,
                        'errors' => [
                            'staff_id' => [$message],
                        ],
                    ], 422);
                }

                return back()
                    ->withErrors(['staff_id' => $message])
                    ->withInput();
            }

            if ($this->staffHasConflictingAppointment(
                $staffId,
                $data['appointment_date'],
                $data['appointment_time'],
                $totalDuration,
                (int) $appointment->id
            )) {
                $message = 'Khung giờ này nhân viên đã có lịch.';

                if ($request->wantsJson()) {
                    return response()->json([
                        'message' => $message,
                        'errors' => ['appointment_time' => [$message]],
                    ], 422);
                }

                return back()
                    ->withErrors(['appointment_time' => $message])
                    ->withInput();
            }
        }

        $payload = [
            'service_id' => $serviceIds ? (int) $serviceIds[0] : $appointment->service_id,
            'staff_id' => $staffId ?: ($allStaffIds[0] ?? null),
            'appointment_date' => $data['appointment_date'],
            'appointment_time' => $data['appointment_time'],
            'duration' => $totalDuration,
            'note' => $data['note'] ?? null,
        ];

        if (!empty($data['work_status'])) {
            $payload['work_status'] = $data['work_status'];
        }

        if ($request->filled('payment_status')) {
            $amt = (float) ($appointment->amount ?? 0);
            $srvTotal = $services ? $services->sum('price') : 0;
            $totalAmount = max($amt, $srvTotal);
            if ($totalAmount <= 0 && $srvTotal > 0) {
                $totalAmount = $srvTotal;
            }

            $ps = $data['payment_status'];
            $paid = (float) ($data['paid_amount'] ?? $appointment->paid_amount ?? 0);

            if ($ps === 'paid') {
                $paid = $totalAmount;
            } elseif ($ps === 'unpaid') {
                $paid = 0;
            } else {
                $paid = max(0, (float) ($data['paid_amount'] ?? 0));
            }

            if ($totalAmount > 0 && $paid >= $totalAmount) {
                $ps = 'paid';
                $paid = $totalAmount;
            } elseif ($paid <= 0) {
                $ps = 'unpaid';
                $paid = 0;
            } else {
                $ps = 'partial';
            }

            $payload['amount'] = $totalAmount;
            $payload['paid_amount'] = $paid;
            $payload['payment_status'] = $ps;
            if ($request->filled('payment_method')) {
                $payload['payment_method'] = $data['payment_method'];
            }
            $payload['payment_date'] = $paid > 0 ? ($appointment->payment_date ?? now()) : null;
        }

        $appointment->update($payload);

        if ($serviceIds) {
            $this->saveAppointmentServices($appointment, $serviceIds, $allStaffIds);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Cập nhật lịch hẹn thành công.',
            ]);
        }

        return redirect()
            ->route('schedule.index')
            ->with('success', 'Cập nhật lịch hẹn thành công.');
    }

    public function destroy(Request $request, Appointment $appointment)
    {
        $appointment->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã xoá lịch hẹn.',
            ]);
        }

        return redirect()
            ->route('schedule.index')
            ->with('success', 'Đã xoá lịch hẹn.');
    }
}

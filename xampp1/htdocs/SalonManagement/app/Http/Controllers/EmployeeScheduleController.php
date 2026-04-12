<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentService;
use App\Models\Service;
use App\Models\Staff;
use App\Models\WorkShift;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class EmployeeScheduleController extends Controller
{
    /**
     * GET /staff/my-schedule
     */
    public function index(Request $request)
    {
        try {
            $staff = Auth::guard('staff')->user();
            if (!$staff) {
                return redirect()->route('login')->with('error', 'Vui lòng đăng nhập.');
            }

            $staffId = $staff->id;

            // ── Services ────────────────────────────────────────────────────
            $services = Service::all();
            $allServicesJs = $services->map(fn($s) => [
                'id'      => (int) $s->id,
                'name'    => (string) $s->name,
                'price'   => (float) $s->price,
                'duration'=> (int) $s->duration,
            ])->values()->all();

            // ── Staff lookup ────────────────────────────────────────────────
            $staffLookup = Staff::with('services')->get()
                ->map(fn($m) => [
                    'id'           => $m->id,
                    'name'         => $m->name,
                    'avatar'       => strtoupper(substr($m->name, 0, 1)),
                    'service_ids'  => $m->services->pluck('id')->map(fn($id) => (int) $id)->values()->all(),
                ])->values()->all();

            // ── Staff members: bản thân + cột "Chờ phân công" ──────────────────
            $staffMembers = array_merge(
                [['id' => 0, 'name' => 'Chờ phân công', 'avatar' => '?']],
                [[
                    'id'     => $staff->id,
                    'name'   => $staff->name,
                    'avatar' => strtoupper(substr($staff->name, 0, 1)),
                ]]
            );

            // ── Work shifts ────────────────────────────────────────────────
            $workShiftOptions = [];
            try {
                $shifts = WorkShift::where('staff_id', $staffId)->get();
                $workShiftOptions = $shifts->map(fn($s) => [
                    'staff_id'     => (int) $s->staff_id,
                    'shift_date'   => $s->shift_date ? Carbon::parse($s->shift_date)->format('Y-m-d') : null,
                    'start_time'   => $s->start_time ? substr((string) $s->start_time, 0, 5) : null,
                    'end_time'     => $s->end_time ? substr((string) $s->end_time, 0, 5) : null,
                ])->filter(fn($s) => !empty($s['shift_date']) && !empty($s['start_time']) && !empty($s['end_time']))
                  ->values()->all();
            } catch (Throwable $e) {
                Log::warning('WorkShift query failed: ' . $e->getMessage());
            }

            // ── Load appointments with new appointment_services table ──────
            $appointments = Appointment::with([
                    'customer',
                    'service',
                    'staffs',
                    'appointmentServices.service',
                    'appointmentServices.staff',
                ])
                ->where('status', '!=', 'cancelled')
                ->get();

            // Filter appointments belonging to this staff
            $myAppointments = $appointments->filter(function ($apt) use ($staffId) {
                $inStaffs  = $apt->staffs->contains('id', $staffId);
                $inLegacy  = (int) ($apt->staff_id ?? 0) === $staffId;
                // Also check via appointment_services
                $inServices = $apt->appointmentServices->contains('staff_id', $staffId);
                return $inStaffs || $inLegacy || $inServices;
            });

            // ── Build calendar appointments ───────────────────────────────
            $calendarAppointments = $myAppointments
                ->map(function ($apt) {
                    // Build detail rows: each appointment_service row = one service entry
                    $detailRows = $apt->appointmentServices->map(function ($as) {
                        $svc = $as->service;
                        $stf = $as->staff;
                        $ws = $as->work_status ?? 'not_started';
                        return [
                            'id'            => (int) $as->id,
                            'service_id'    => (int) $as->service_id,
                            'service_name'   => $svc?->name ?? 'Dịch vụ',
                            'staff_id'      => (int) ($as->staff_id ?? 0),
                            'staff_name'    => $stf?->name ?? 'Chờ phân công',
                            'price'         => (float) ($as->price ?? 0),
                            'duration'      => (int) ($as->duration ?? 60),
                            'work_status'   => $ws,
                            'work_status_label' => match($ws) {
                                'in_progress' => 'Đang làm',
                                'completed'    => 'Đã xong',
                                default        => 'Chưa làm',
                            },
                            'work_status_class' => match($ws) {
                                'in_progress' => 'work-badge--in-progress',
                                'completed'   => 'work-badge--completed',
                                default       => 'work-badge--not-started',
                            },
                        ];
                    })->values()->toArray();

                    // Fallback: if no appointment_services, build from old structure
                    if (empty($detailRows)) {
                        $allSvcs = $apt->services->count() > 0 ? $apt->services : collect([$apt->service])->filter();
                        $svcNames = $allSvcs->pluck('name')->filter()->values()->toArray();
                        $svcIds   = $allSvcs->pluck('id')->filter()->map(fn($id) => (int) $id)->values()->toArray();
                        $stfNames = $apt->staffs->pluck('name')->filter()->values()->toArray();
                        $stfIds   = $apt->staffs->pluck('id')->filter()->map(fn($id) => (int) $id)->values()->toArray();
                        if (empty($stfIds) && $apt->staff_id) {
                            $stfIds = [(int) $apt->staff_id];
                            $stfNames = [$apt->staff?->name ?? 'Nhân viên'];
                        }

                        $ws = $apt->work_status ?? 'not_started';
                        $detailRows[] = [
                            'id'              => 0,
                            'service_id'      => $svcIds[0] ?? 0,
                            'service_name'    => implode(', ', $svcNames) ?: ($apt->service?->name ?? 'Dịch vụ'),
                            'staff_id'        => $stfIds[0] ?? 0,
                            'staff_name'      => implode(', ', $stfNames) ?: 'Chờ phân công',
                            'price'           => (float) ($apt->amount ?? 0),
                            'duration'        => (int) ($apt->duration ?? 60),
                            'work_status'     => $ws,
                            'work_status_label' => match($ws) { 'in_progress' => 'Đang làm', 'completed' => 'Đã xong', default => 'Chưa làm' },
                            'work_status_class' => match($ws) { 'in_progress' => 'work-badge--in-progress', 'completed' => 'work-badge--completed', default => 'work-badge--not-started' },
                        ];
                    }

                    $totalDuration = collect($detailRows)->sum('duration') ?: (int) ($apt->duration ?? 60);
                    $totalPrice    = collect($detailRows)->sum('price') ?: (float) ($apt->amount ?? 0);
                    $paidAmount    = (float) ($apt->paid_amount ?? 0);

                    $startTime = '09:00';
                    try {
                        if ($apt->appointment_time) {
                            $timeStr = substr((string) $apt->appointment_time, 0, 5);
                            if (preg_match('/^\d{2}:\d{2}$/', $timeStr)) {
                                $startTime = $timeStr;
                            }
                        }
                    } catch (Throwable $e) { /* keep default */ }

                    $parts = explode(':', $startTime);
                    $startMins = ((int) ($parts[0] ?? 0)) * 60 + (int) ($parts[1] ?? 0);
                    $endMins  = min($startMins + $totalDuration, 23 * 60 + 59);
                    $endHour  = str_pad((string) floor($endMins / 60), 2, '0', STR_PAD_LEFT);
                    $endMinute= str_pad((string) ($endMins % 60), 2, '0', STR_PAD_LEFT);

                    $aptDate = null;
                    try {
                        $aptDate = $apt->appointment_date ? Carbon::parse($apt->appointment_date)->format('Y-m-d') : null;
                    } catch (Throwable $e) { /* keep null */ }

                    $customerName  = $apt->customer ? $apt->customer->name : ($apt->client_name ?? 'Khách hàng');
                    $customerPhone = $apt->customer ? ($apt->customer->phone ?? '—') : '—';

                    $ps = $apt->payment_status ?? 'unpaid';
                    $allStaffNames = $apt->staffs->pluck('name')->filter()->values()->toArray();
                    if (empty($allStaffNames) && $apt->staff) {
                        $allStaffNames = [$apt->staff->name];
                    }

                    return [
                        'id'               => (int) $apt->id,
                        'appointment_date' => $aptDate,
                        'start_time'        => $startTime,
                        'end_time'          => $endHour . ':' . $endMinute,
                        'client_name'       => $customerName,
                        'client_phone'      => $customerPhone,
                        'note'              => $apt->note ?? '',
                        'amount'            => $totalPrice,
                        'paid_amount'       => $paidAmount,
                        'payment_status'    => $ps,
                        'payment_badge_class' => match($ps) { 'paid' => 'bg-success', 'partial' => 'bg-warning text-dark', default => 'bg-danger' },
                        'payment_badge_text'  => match($ps) { 'paid' => 'Đã thanh toán', 'partial' => 'TT một phần', default => 'Chưa thanh toán' },
                        'detail_rows'       => $detailRows,
                        'all_staff_names'   => implode(', ', $allStaffNames) ?: 'Chờ phân công',
                        'work_status'       => $detailRows[0]['work_status'] ?? 'not_started',
                        'work_status_label' => $detailRows[0]['work_status_label'] ?? 'Chưa làm',
                        'work_status_class' => $detailRows[0]['work_status_class'] ?? 'work-badge--not-started',
                    ];
                })
                ->filter(fn($a) => !empty($a['appointment_date']) && !empty($a['start_time']))
                ->values()->all();

            // ── Upcoming appointments ──────────────────────────────────────
            $upcomingAppointments = $myAppointments
                ->filter(fn($apt) =>
                    $apt->appointment_date && Carbon::parse($apt->appointment_date)->startOfDay()->gte(Carbon::today()->startOfDay())
                )
                ->sortBy(fn($apt) => [
                    Carbon::parse($apt->appointment_date)->timestamp,
                    $apt->appointment_time ?? '00:00',
                ])
                ->values()
                ->take(20);

            $upcomingJs = $upcomingAppointments->map(function ($apt) {
                $ps = $apt->payment_status ?? 'unpaid';
                $allStaffNames = $apt->staffs->pluck('name')->filter()->values()->toArray();
                if (empty($allStaffNames) && $apt->staff) {
                    $allStaffNames = [$apt->staff->name];
                }
                $svcNames = $apt->appointmentServices->map(fn($as) => $as->service?->name ?? '')->filter()->values()->toArray();
                if (empty($svcNames)) {
                    $svcNames = $apt->services->pluck('name')->filter()->values()->toArray();
                    if (empty($svcNames) && $apt->service) $svcNames = [$apt->service->name];
                }
                $startTime = $apt->appointment_time ? substr((string) $apt->appointment_time, 0, 5) : '09:00';
                $totalDur = $apt->appointmentServices->sum('duration') ?: $apt->services->sum('duration') ?: 60;
                $startParts = explode(':', $startTime);
                $startMins = ((int) ($startParts[0] ?? 0)) * 60 + (int) ($startParts[1] ?? 0);
                $endMins = min($startMins + $totalDur, 23 * 60 + 59);
                $endTime = str_pad((string) floor($endMins / 60), 2, '0', STR_PAD_LEFT) . ':' . str_pad((string) ($endMins % 60), 2, '0', STR_PAD_LEFT);
                $svcIds = $apt->appointmentServices->map(fn($as) => (int) ($as->service_id ?? 0))->filter(fn($id) => $id > 0)->values()->toArray();
                if (empty($svcIds)) {
                    $svcIds = $apt->services->pluck('id')->filter()->map(fn($id) => (int) $id)->values()->toArray();
                    if (empty($svcIds) && $apt->service_id) $svcIds = [(int) $apt->service_id];
                }
                $stfIds = $apt->staffs->pluck('id')->filter()->map(fn($id) => (int) $id)->values()->toArray();
                if (empty($stfIds) && $apt->staff_id) { $stfIds = [(int) $apt->staff_id]; }
                return [
                    'id'              => (int) $apt->id,
                    'client_name'     => $apt->customer ? $apt->customer->name : ($apt->client_name ?? 'Khách hàng'),
                    'client_phone'    => $apt->customer ? ($apt->customer->phone ?? '—') : '—',
                    'appointment_date'=> $apt->appointment_date ? Carbon::parse($apt->appointment_date)->format('Y-m-d') : '',
                    'appointment_time'=> $startTime,
                    'end_time'        => $endTime,
                    'service_ids'     => $svcIds,
                    'staff_ids'       => $stfIds,
                    'service_names'   => implode(', ', $svcNames) ?: 'Dịch vụ',
                    'staff_names'     => implode(', ', $allStaffNames) ?: 'Chờ phân công',
                    'work_status'     => $apt->work_status ?? 'not_started',
                    'payment_status'  => $ps,
                    'payment_badge_class' => match($ps) { 'paid' => 'bg-success', 'partial' => 'bg-warning text-dark', default => 'bg-danger' },
                    'payment_badge_text'  => match($ps) { 'paid' => 'Đã thanh toán', 'partial' => 'TT một phần', default => 'Chưa thanh toán' },
                    'note'            => $apt->note ?? '',
                    'amount'          => (float) ($apt->amount ?? 0),
                    'paid_amount'     => (float) ($apt->paid_amount ?? 0),
                ];
            })->values()->all();

            // ── Stats ─────────────────────────────────────────────────────
            $notStarted = $myAppointments
                ->filter(fn($apt) => $apt->appointmentServices->every(fn($as) => $as->work_status === 'not_started')
                    && $apt->work_status === 'not_started'
                )->count();

            $inProgress = $myAppointments
                ->filter(fn($apt) =>
                    ($apt->appointmentServices->contains('work_status', 'in_progress') || $apt->work_status === 'in_progress')
                )->count();

            $completedToday = $myAppointments
                ->filter(fn($apt) =>
                    ($apt->appointmentServices->contains('work_status', 'completed') || $apt->work_status === 'completed')
                    && $apt->appointment_date && Carbon::parse($apt->appointment_date)->isSameDay(Carbon::today())
                )->count();

            return view('dashboard.staff.my-schedule', compact(
                'staff', 'services', 'allServicesJs',
                'staffLookup', 'staffMembers', 'workShiftOptions',
                'calendarAppointments', 'upcomingAppointments', 'upcomingJs',
                'notStarted', 'inProgress', 'completedToday',
            ));

        } catch (Throwable $e) {
            Log::error('EmployeeScheduleController@index failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            if (config('app.debug')) { throw $e; }
            abort(500, 'Không thể tải trang. Vui lòng thử lại sau.');
        }
    }

    /**
     * PUT /staff/my-appointments/{appointment}
     */
    public function update(Request $request, Appointment $appointment)
    {
        $staff = Auth::guard('staff')->user();
        abort_unless($staff, 403, 'Vui lòng đăng nhập.');
        abort_unless($this->canAccessAppointment($appointment, $staff), 403, 'Bạn không có quyền sửa cuộc hẹn này.');

        $timeRaw = $request->input('appointment_time');
        if (is_string($timeRaw) && preg_match('/^(\d{1,2}:\d{2})/', trim($timeRaw), $m)) {
            $parts = explode(':', $m[1]);
            $h = str_pad((string) min(23, max(0, (int) ($parts[0] ?? 0))), 2, '0', STR_PAD_LEFT);
            $min = str_pad((string) min(59, max(0, (int) ($parts[1] ?? 0))), 2, '0', STR_PAD_LEFT);
            $request->merge(['appointment_time' => $h . ':' . $min]);
        }

        $data = $request->validate([
            'appointment_date' => 'required|date',
            'appointment_time' => 'required|regex:/^\d{2}:\d{2}$/',
            'note'             => 'nullable|string',
            'work_status'      => 'nullable|in:not_started,in_progress,completed',
        ]);

        $payload = [
            'appointment_date' => $data['appointment_date'],
            'appointment_time' => $data['appointment_time'],
            'note'             => $data['note'] ?? null,
        ];

        if (!empty($data['work_status'])) {
            $payload['work_status'] = $data['work_status'];
        }

        $appointment->update($payload);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Cập nhật thành công.']);
        }
        return redirect()->route('staff.my-schedule')->with('success', 'Cập nhật thành công.');
    }

    /**
     * PUT /staff/my-appointments/{appointment}/services
     * Cập nhật chi tiết dịch vụ: mỗi dòng = service + staff + work_status
     */
    public function updateServices(Request $request, Appointment $appointment)
    {
        $staff = Auth::guard('staff')->user();
        abort_unless($staff, 403, 'Vui lòng đăng nhập.');
        abort_unless($this->canAccessAppointment($appointment, $staff), 403, 'Bạn không có quyền sửa cuộc hẹn này.');

        // detail_rows: JSON array of {service_id, staff_id, work_status, price, duration, note}
        $detailRows = $request->input('detail_rows', []);
        if (is_string($detailRows)) {
            $detailRows = json_decode($detailRows, true) ?? [];
        }
        if (!is_array($detailRows)) { $detailRows = []; }

        DB::beginTransaction();
        try {
            // Xoá hết chi tiết cũ
            AppointmentService::where('appointment_id', $appointment->id)->delete();

            // Insert lại từng dòng
            $totalPrice    = 0;
            $totalDuration = 0;
            $now = now();

            foreach ($detailRows as $row) {
                $serviceId = (int) ($row['service_id'] ?? 0);
                $staffId   = (int) ($row['staff_id'] ?? 0);

                if ($serviceId <= 0) { continue; }

                $svc = Service::find($serviceId);
                $price    = (float) ($row['price'] ?? $svc?->price ?? 0);
                $duration = (int)   ($row['duration'] ?? $svc?->duration ?? 60);
                $workStatus = $row['work_status'] ?? 'not_started';

                $totalPrice    += $price;
                $totalDuration += $duration;

                AppointmentService::create([
                    'appointment_id' => $appointment->id,
                    'service_id'     => $serviceId,
                    'staff_id'       => $staffId > 0 ? $staffId : null,
                    'price'          => $price,
                    'duration'       => $duration,
                    'work_status'    => $workStatus,
                    'note'           => $row['note'] ?? null,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ]);
            }

            // Sync appointment_staff (danh sách nhân viên tham gia)
            $allStaffIds = collect($detailRows)
                ->pluck('staff_id')
                ->filter(fn($id) => (int) $id > 0)
                ->map(fn($id) => (int) $id)
                ->unique()
                ->values()
                ->toArray();

            DB::table('appointment_staff')
                ->where('appointment_id', $appointment->id)
                ->delete();

            if (!empty($allStaffIds)) {
                $rows = array_map(fn($sid) => [
                    'appointment_id' => $appointment->id,
                    'staff_id'       => $sid,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ], $allStaffIds);
                DB::table('appointment_staff')->insert($rows);
            }

            // Update appointment
            $appointment->update([
                'service_id' => $detailRows[0]['service_id'] ?? null,
                'staff_id'   => $allStaffIds[0] ?? null,
                'amount'     => $totalPrice,
                'duration'   => $totalDuration ?: null,
            ]);

            DB::commit();

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success'         => true,
                    'message'         => 'Cập nhật dịch vụ thành công.',
                    'total_price'     => $totalPrice,
                    'total_duration'  => $totalDuration,
                ]);
            }
            return redirect()->route('staff.my-schedule')->with('success', 'Cập nhật dịch vụ thành công.');

        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('updateServices failed: ' . $e->getMessage(), [
                'appointment_id' => $appointment->id,
                'staff_id'       => $staff->id,
                'detail_rows'    => $detailRows,
                'trace'          => $e->getTraceAsString(),
            ]);
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lỗi khi cập nhật: ' . $e->getMessage(),
                ], 500);
            }
            return back()->with('error', 'Lỗi khi cập nhật dịch vụ.');
        }
    }

    /**
     * PUT /staff/my-appointments/{appointment}/work-status
     * Cập nhật work_status của một dòng chi tiết cụ thể
     */
    public function updateWorkStatus(Request $request, Appointment $appointment)
    {
        $staff = Auth::guard('staff')->user();
        abort_unless($staff, 403, 'Vui lòng đăng nhập.');
        abort_unless($this->canAccessAppointment($appointment, $staff), 403, 'Bạn không có quyền cập nhật cuộc hẹn này.');

        $data = $request->validate([
            'work_status' => 'required|in:not_started,in_progress,completed',
            'service_id'  => 'nullable|integer',
        ]);

        $serviceId = (int) ($data['service_id'] ?? 0);

        if ($serviceId > 0) {
            // Cập nhật dòng chi tiết cụ thể
            $svcRow = AppointmentService::where('appointment_id', $appointment->id)
                ->where('service_id', $serviceId)
                ->first();

            if ($svcRow) {
                $svcRow->update(['work_status' => $data['work_status']]);
            } else {
                // Tạo mới nếu chưa có
                $svc = Service::find($serviceId);
                AppointmentService::create([
                    'appointment_id' => $appointment->id,
                    'service_id'     => $serviceId,
                    'staff_id'       => $staff->id,
                    'price'          => $svc?->price ?? 0,
                    'duration'       => $svc?->duration ?? 60,
                    'work_status'    => $data['work_status'],
                ]);
            }
        } else {
            // Cập nhật appointment chính
            $appointment->update(['work_status' => $data['work_status']]);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success'     => true,
                'message'     => 'Cập nhật trạng thái thành công.',
                'work_status' => $data['work_status'],
            ]);
        }
        return redirect()->route('staff.my-schedule')->with('success', 'Cập nhật trạng thái thành công.');
    }

    /**
     * DELETE /staff/my-appointments/{appointment}
     */
    public function destroy(Request $request, Appointment $appointment)
    {
        $staff = Auth::guard('staff')->user();
        abort_unless($staff, 403, 'Vui lòng đăng nhập.');
        abort_unless($this->canAccessAppointment($appointment, $staff), 403, 'Bạn không có quyền xoá cuộc hẹn này.');

        $appointment->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Đã xoá cuộc hẹn.']);
        }
        return redirect()->route('staff.my-schedule')->with('success', 'Đã xoá cuộc hẹn.');
    }

    // ── Private helpers ──────────────────────────────────────────────────────

    private function canAccessAppointment(Appointment $appointment, $staff)
    {
        if (!$staff) return false;
        $role = strtolower(trim((string) ($staff->role ?? '')));
        if (in_array($role, ['admin', 'manager'])) return true;
        $inStaffs   = $appointment->staffs()->where('staffs.id', $staff->id)->exists();
        $inLegacy   = (int) ($appointment->staff_id ?? 0) === (int) $staff->id;
        $inServices = $appointment->appointmentServices()->where('staff_id', $staff->id)->exists();
        return $inStaffs || $inLegacy || $inServices;
    }

    /**
     * PUT /staff/appointments/{appointment}/status
     */
    public function updateStatus(Request $request, Appointment $appointment)
    {
        $staff = Auth::guard('staff')->user();
        abort_unless($staff, 403);
        abort_unless($this->canAccessAppointment($appointment, $staff), 403);

        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,processing,completed,cancelled',
        ]);

        $appointment->update(['status' => $data['status']]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'status' => $data['status']]);
        }

        return redirect()->back()->with('success', 'Cập nhật trạng thái thành công.');
    }

    /**
     * POST /staff/appointments/{appointment}/payment
     */
    public function updatePaymentStatus(Request $request, Appointment $appointment)
    {
        $staff = Auth::guard('staff')->user();
        abort_unless($staff, 403);
        abort_unless($this->canAccessAppointment($appointment, $staff), 403);

        $data = $request->validate([
            'paid_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|in:cash,vietqr',
        ]);

        $paidAmount = (float) $data['paid_amount'];
        $totalAmount = (float) ($appointment->service?->price ?? 0);

        $paymentStatus = 'unpaid';
        if ($paidAmount >= $totalAmount) {
            $paymentStatus = 'paid';
        } elseif ($paidAmount > 0) {
            $paymentStatus = 'partial';
        }

        $appointment->update([
            'amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'payment_status' => $paymentStatus,
            'payment_method' => $data['payment_method'],
            'payment_date' => now(),
        ]);

        return redirect()->back()->with('success', 'Cập nhật thanh toán thành công.');
    }
}

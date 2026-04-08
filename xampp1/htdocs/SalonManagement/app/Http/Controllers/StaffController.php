<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Staff;
use App\Models\WorkShift;

class StaffController extends Controller
{
    public function index()
    {
        $staff = Staff::all();
        return view('dashboard.staff.index', compact('staff'));
    }

    public function workSchedule()
    {
        $staffMembers = Staff::query()
            ->where('role', 'employee')
            ->orderBy('name')
            ->get(['id', 'name', 'specialty']);

        $workShifts = WorkShift::with('staff:id,name')
            ->orderBy('shift_date')
            ->orderBy('start_time')
            ->get();

        return view('dashboard.staff.work-schedule', compact('staffMembers', 'workShifts'));
    }

    public function storeWorkShift(Request $request)
    {
        $data = $request->validate([
            'staff_id' => 'required|exists:staffs,id',
            'shift_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'note' => 'nullable|string',
        ]);

        if ($data['start_time'] < '09:00' || $data['start_time'] > '17:00' || $data['end_time'] < '09:00' || $data['end_time'] > '17:00') {
            return response()->json([
                'message' => 'Khung giờ làm việc chỉ từ 09:00 đến 17:00.',
            ], 422);
        }

        if ($data['end_time'] <= $data['start_time']) {
            return response()->json([
                'message' => 'Giờ kết thúc phải lớn hơn giờ bắt đầu.',
            ], 422);
        }

        $hasOverlap = WorkShift::query()
            ->where('staff_id', $data['staff_id'])
            ->whereDate('shift_date', $data['shift_date'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->exists();

        if ($hasOverlap) {
            return response()->json([
                'message' => 'Nhân viên này đã có ca trùng khung giờ trong ngày đã chọn.',
            ], 422);
        }

        $shift = WorkShift::create($data)->load('staff:id,name');

        return response()->json([
            'success' => true,
            'message' => 'Đã tạo ca làm việc.',
            'shift' => $shift,
        ]);
    }

    public function updateWorkShift(Request $request, WorkShift $workShift)
    {
        $data = $request->validate([
            'staff_id' => 'required|exists:staffs,id',
            'shift_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'note' => 'nullable|string',
        ]);

        if ($data['start_time'] < '09:00' || $data['start_time'] > '17:00' || $data['end_time'] < '09:00' || $data['end_time'] > '17:00') {
            return response()->json([
                'message' => 'Khung giờ làm việc chỉ từ 09:00 đến 17:00.',
            ], 422);
        }

        if ($data['end_time'] <= $data['start_time']) {
            return response()->json([
                'message' => 'Giờ kết thúc phải lớn hơn giờ bắt đầu.',
            ], 422);
        }

        $hasOverlap = WorkShift::query()
            ->where('staff_id', $data['staff_id'])
            ->whereDate('shift_date', $data['shift_date'])
            ->where('id', '!=', $workShift->id)
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->exists();

        if ($hasOverlap) {
            return response()->json([
                'message' => 'Nhân viên này đã có ca trùng khung giờ trong ngày đã chọn.',
            ], 422);
        }

        $workShift->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Đã cập nhật ca làm việc.',
            'shift' => $workShift->fresh()->load('staff:id,name'),
        ]);
    }

    public function destroyWorkShift(WorkShift $workShift)
    {
        $workShift->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã xoá ca làm việc.',
        ]);
    }

    public function create()
    {
        return view('staff.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staffs,email',
            'phone' => 'nullable|string|max:20',
            'specialty' => 'nullable|in:hair,face,nail',
            'role' => 'required|in:admin,general,employee',
            'password' => 'nullable|string|min:6',
        ]);

        $data = $request->only(['name', 'email', 'phone', 'specialty', 'role']);
        $data['active'] = true;

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        \App\Models\Staff::create($data);

        return redirect()->route('staff.index')->with('success', 'Nhân viên đã được thêm thành công.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $staff = \App\Models\Staff::findOrFail($id);
        return view('staff.edit', compact('staff'));
    }

    public function update(Request $request, string $id)
    {
        $staff = \App\Models\Staff::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staffs,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'specialty' => 'nullable|in:hair,face,nail',
            'role' => 'required|in:admin,general,employee',
            'active' => 'required|boolean',
            'password' => 'nullable|string|min:6',
        ]);

        $data = $request->only(['name', 'email', 'phone', 'specialty', 'role', 'active']);

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $staff->update($data);

        return redirect()->route('staff.index')->with('success', 'Nhân viên đã được cập nhật thành công.');
    }

    public function destroy(string $id)
    {
        $staff = \App\Models\Staff::findOrFail($id);
        $staff->delete();

        return redirect()->route('staff.index')->with('success', 'Nhân viên đã được xóa thành công.');
    }

    public function toggleActive(string $id)
    {
        $staff = \App\Models\Staff::findOrFail($id);
        $staff->active = !$staff->active;
        $staff->save();

        $status = $staff->active ? 'kích hoạt' : 'vô hiệu hóa';
        return redirect()->route('staff.index')->with('success', 'Nhân viên đã được ' . $status . ' thành công.');
    }
}

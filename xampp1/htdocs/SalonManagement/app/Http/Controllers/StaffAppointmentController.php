<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StaffAppointmentController extends Controller
{
    /**
     * Hiển thị chi tiết cuộc hẹn cho nhân viên/admin
     */
    public function show(Appointment $appointment)
    {
        $staff = Auth::guard('staff')->user();

        // Load relationships
        $appointment->load(['service', 'customer', 'staff', 'images', 'services']);

        // Check permission: non-admin staff can only view their own appointments
        $role = strtolower(trim((string) ($staff->role ?? '')));
        $isAdmin = $staff && in_array($role, ['admin', 'manager']);
        if (!$isAdmin && $staff && $appointment->staff_id !== $staff->id) {
            abort(403, 'Bạn không có quyền xem cuộc hẹn này.');
        }

        // Get customer's service history
        $customerHistory = [];
        if ($appointment->customer) {
            $customerHistory = Appointment::with(['service', 'images'])
                ->where('customer_id', $appointment->customer->id)
                ->where('id', '!=', $appointment->id)
                ->orderBy('appointment_date', 'desc')
                ->limit(10)
                ->get();
        }

        return view('dashboard.staff.appointments.show', compact('appointment', 'customerHistory'));
    }

    /**
     * Upload hình ảnh cho cuộc hẹn (staff)
     */
    public function uploadImage(Request $request, Appointment $appointment)
    {
        $staff = Auth::guard('staff')->user();

        // Check permission: non-admin staff can only manage their own appointments
        $role = strtolower(trim((string) ($staff->role ?? '')));
        $isAdmin = $staff && in_array($role, ['admin', 'manager']);
        if (!$isAdmin && $staff && $appointment->staff_id !== $staff->id) {
            return response()->json(['error' => 'Không có quyền.'], 403);
        }

        $request->validate([
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'image_type' => 'in:result,before,after,other',
            'caption' => 'nullable|string|max:255',
        ]);

        $uploadedImages = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $filename = 'staff_' . $appointment->id . '_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('appointment_images', $filename, 'public');

                $image = AppointmentImage::create([
                    'appointment_id' => $appointment->id,
                    'image_path' => $path,
                    'image_type' => $request->input('image_type', 'result'),
                    'caption' => $request->input('caption'),
                ]);

                $uploadedImages[] = [
                    'id' => $image->id,
                    'url' => $image->url,
                    'caption' => $image->caption,
                    'type' => $image->image_type,
                ];
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Đã upload ' . count($uploadedImages) . ' hình ảnh.',
            'images' => $uploadedImages,
        ]);
    }

    /**
     * Xóa hình ảnh (staff)
     */
    public function deleteImage(Request $request, Appointment $appointment, AppointmentImage $image)
    {
        $staff = Auth::guard('staff')->user();

        // Check permission: non-admin staff can only manage their own appointments
        $isAdmin = $staff && $staff->role === 'admin';
        if (!$isAdmin && $staff && $appointment->staff_id !== $staff->id) {
            return response()->json(['error' => 'Không có quyền.'], 403);
        }

        if ($image->appointment_id !== $appointment->id) {
            return response()->json(['error' => 'Hình ảnh không thuộc cuộc hẹn này.'], 400);
        }

        // Delete file
        if (Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        return response()->json(['success' => true, 'message' => 'Đã xóa hình ảnh.']);
    }
}

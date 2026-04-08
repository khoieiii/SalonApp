<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    /**
     * Hiển thị lịch sử sử dụng dịch vụ của khách hàng đã đăng nhập.
     */
    public function serviceHistory(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        if (!$customer) {
            return redirect()->route('login', ['source' => 'customer'])
                ->with('warning', 'Vui lòng đăng nhập để xem lịch sử.');
        }

        $query = Appointment::with(['service', 'staff', 'images'])
            ->where('customer_id', $customer->id)
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $appointments = $query->paginate(10);

        return view('customer.history', compact('appointments', 'customer'));
    }

    /**
     * Hiển thị chi tiết một cuộc hẹn trong lịch sử.
     */
    public function serviceHistoryDetail(Appointment $appointment)
    {
        $customer = Auth::guard('customer')->user();

        // Ensure the appointment belongs to this customer
        if (!$customer || $appointment->customer_id !== $customer->id) {
            abort(403, 'Bạn không có quyền xem cuộc hẹn này.');
        }

        $appointment->load(['service', 'staff', 'images', 'services']);

        return view('customer.history-detail', compact('appointment'));
    }

    /**
     * Upload hình ảnh sau khi hoàn thành dịch vụ.
     */
    public function uploadImage(Request $request, Appointment $appointment)
    {
        $customer = Auth::guard('customer')->user();

        if (!$customer || $appointment->customer_id !== $customer->id) {
            return response()->json(['error' => 'Không có quyền.'], 403);
        }

        // Only allow upload for completed or checked-out appointments
        if (!in_array($appointment->status, ['completed', 'checked_out'])) {
            return response()->json(['error' => 'Chỉ có thể upload hình sau khi hoàn thành dịch vụ.'], 400);
        }

        $request->validate([
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120', // max 5MB
            'image_type' => 'in:result,before,after,other',
            'caption' => 'nullable|string|max:255',
        ]);

        $uploadedImages = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $filename = 'appointment_' . $appointment->id . '_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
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
     * Xóa hình ảnh.
     */
    public function deleteImage(Request $request, Appointment $appointment, AppointmentImage $image)
    {
        $customer = Auth::guard('customer')->user();

        if (!$customer || $appointment->customer_id !== $customer->id) {
            return response()->json(['error' => 'Không có quyền.'], 403);
        }

        if ($image->appointment_id !== $appointment->id) {
            return response()->json(['error' => 'Hình ảnh không thuộc cuộc hẹn này.'], 400);
        }

        // Delete file from storage
        if (Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        return response()->json(['success' => true, 'message' => 'Đã xóa hình ảnh.']);
    }
}

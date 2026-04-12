<?php

use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerProfileController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StoreProductController;
use App\Http\Controllers\StoreCartController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StaffAppointmentsController;
use App\Http\Controllers\StaffAppointmentController;
use App\Http\Controllers\EmployeeScheduleController;
use App\Models\Service;
use App\Models\Appointment;
use App\Models\Staff;
use Illuminate\Support\Facades\Route;

// ─── Public store ─────────────────────────────────────────────────────────────
Route::get('/', fn () => view('store.home'))->name('store.home');
Route::get('/shop', [StoreProductController::class, 'index'])->name('store.products');

// Đăng nhập / đăng xuất thống nhất (khách hàng và staff dùng chung)
Route::get('/login',  [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', function () {
    return redirect()->route('login');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Đặt bí danh staff.logout → cùng một action với logout
Route::post('/staff/logout-alias', [AuthController::class, 'logout'])->name('staff.logout');

// Đăng ký tài khoản khách hàng
Route::get('/register',  [CustomerAuthController::class, 'showRegisterForm'])->name('customer.register');
Route::post('/register', [CustomerAuthController::class, 'register']);

// Xác thực OTP đăng ký
Route::get('/verify-otp', [CustomerAuthController::class, 'showVerifyForm'])->name('customer.verify-otp');
Route::post('/verify-otp', [CustomerAuthController::class, 'verifyOtp'])->name('customer.verify-otp.post');
Route::post('/resend-otp', [CustomerAuthController::class, 'resendOtp'])->name('customer.resend-otp');

// Google OAuth (khách hàng)
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');

// Booking gate
Route::get('/book', [AppointmentController::class, 'showStoreBooking'])->name('store.book');
Route::post('/book', [AppointmentController::class, 'storeFromStore'])->name('store.book.submit');

// ─── Customer Auth Routes ────────────────────────────────────────────────────
Route::middleware('auth:customer')->group(function () {
    // Lịch sử sử dụng dịch vụ
    Route::get('/customer/history', [CustomerController::class, 'serviceHistory'])->name('customer.history');
    Route::get('/customer/history/{appointment}', [CustomerController::class, 'serviceHistoryDetail'])->name('customer.history.detail');

    // Upload/Delete hình ảnh
    Route::post('/customer/appointments/{appointment}/upload', [CustomerController::class, 'uploadImage'])->name('customer.upload.image');
    Route::delete('/customer/appointments/{appointment}/images/{image}', [CustomerController::class, 'deleteImage'])->name('customer.delete.image');

    // Profile
    Route::get('/customer/profile', [CustomerProfileController::class, 'index'])->name('customer.profile');
    Route::put('/customer/profile', [CustomerProfileController::class, 'updateProfile'])->name('customer.profile.update');

    // Đổi mật khẩu (OTP)
    Route::get('/customer/change-password', [CustomerProfileController::class, 'showChangePassword'])->name('customer.profile.change-password');
    Route::post('/customer/change-password/send-otp', [CustomerProfileController::class, 'sendChangePasswordOtp'])->name('customer.profile.send-otp');
    Route::post('/customer/change-password/verify-otp', [CustomerProfileController::class, 'verifyChangePasswordOtp'])->name('customer.profile.verify-otp');
    Route::post('/customer/change-password/reset', [CustomerProfileController::class, 'resetPassword'])->name('customer.profile.reset-password');
    Route::post('/customer/change-password/resend-otp', [CustomerProfileController::class, 'resendChangePasswordOtp'])->name('customer.profile.resend-otp');

    // Đăng xuất khách hàng
    Route::post('/customer/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');

    // Giỏ hàng & thanh toán đơn hàng sản phẩm
    Route::get('/cart', [StoreCartController::class, 'index'])->name('customer.cart');
    Route::post('/cart/add', [StoreCartController::class, 'add'])->name('customer.cart.add');
    Route::patch('/cart/{cartItem}', [StoreCartController::class, 'update'])->name('customer.cart.update');
    Route::delete('/cart/{cartItem}', [StoreCartController::class, 'remove'])->name('customer.cart.remove');
    Route::post('/cart/checkout', [StoreCartController::class, 'checkout'])->name('customer.cart.checkout');

    Route::get('product-orders/{productOrder}/pay/momo/qr', [PaymentController::class, 'momoQrAjaxProductOrder'])->name('product-orders.momo.qr');
    Route::get('product-orders/{productOrder}/pay/momo/status', [PaymentController::class, 'momoStatusProductOrder'])->name('product-orders.momo.status');
    Route::get('product-orders/{productOrder}/pay/momo', [PaymentController::class, 'initiateMoMoProductOrder'])->name('product-orders.momo.initiate');
    Route::get('product-orders/{productOrder}/pay', [PaymentController::class, 'showProductOrder'])->name('product-orders.pay');
    Route::post('product-orders/{productOrder}/pay', [PaymentController::class, 'processProductOrder'])->name('product-orders.pay.process');
});

// MoMo callback đơn hàng sản phẩm (không auth)
Route::get('product-orders/{productOrder}/pay/momo/callback', [PaymentController::class, 'momoCallbackProductOrder'])
    ->name('product-orders.momo.callback');

// ─── Staff / Admin ───────────────────────────────────────────────────────────
Route::middleware('auth:staff')->group(function () {

    /*
     * QUAN TRỌNG: Các URL dạng staff/xxx (my-schedule, appointments, work-schedule…)
     * phải khai báo TRƯỚC Route::resource('staff') — nếu không GET staff/{staff}
     * sẽ khớp "my-schedule" như id → EnsureStaffIsAdmin redirect → vòng lặp ERR_TOO_MANY_REDIRECTS.
     */

    // Lịch cá nhân nhân viên + cập nhật cuộc hẹn
    Route::get('staff/my-schedule', [EmployeeScheduleController::class, 'index'])->name('staff.my-schedule');
    Route::put('staff/my-appointments/{appointment}', [EmployeeScheduleController::class, 'update'])->name('staff.my-appointments.update');
    Route::delete('staff/my-appointments/{appointment}', [EmployeeScheduleController::class, 'destroy'])->name('staff.my-appointments.destroy');
    Route::put('staff/my-appointments/{appointment}/work-status', [EmployeeScheduleController::class, 'updateWorkStatus'])->name('staff.my-appointments.work-status');
    Route::put('staff/my-appointments/{appointment}/services', [EmployeeScheduleController::class, 'updateServices'])->name('staff.my-appointments.services');

    // Danh sách lịch hẹn theo nhân viên (URL tĩnh, tránh shadow bởi staff/{staff})
    Route::get('staff/appointments', [StaffAppointmentsController::class, 'index'])->name('staff.appointments.index');
    Route::get('staff/appointments/{appointment}', [StaffAppointmentController::class, 'show'])->name('staff.appointments.show');
    Route::put('staff/appointments/{appointment}/status', [EmployeeScheduleController::class, 'updateStatus'])->name('staff.appointments.status');
    Route::post('staff/appointments/{appointment}/payment', [EmployeeScheduleController::class, 'updatePaymentStatus'])->name('staff.appointments.payment');

    // Upload/Delete hình ảnh (staff)
    Route::post('staff/appointments/{appointment}/upload', [StaffAppointmentController::class, 'uploadImage'])->name('staff.appointments.upload');
    Route::delete('staff/appointments/{appointment}/images/{image}', [StaffAppointmentController::class, 'deleteImage'])->name('staff.appointments.delete-image');

    // Products management (admin + general)
    Route::middleware(\App\Http\Middleware\EnsureStaffRole::class.':admin,general')->group(function () {
        Route::resource('products', ProductController::class);
        Route::post('products/{product}/images', [ProductController::class, 'uploadImage'])->name('products.upload-image');
        Route::delete('products/{product}/images/{image}', [ProductController::class, 'deleteImage'])->name('products.delete-image');
        Route::patch('products/{product}/images/{image}/primary', [ProductController::class, 'setPrimaryImage'])->name('products.set-primary');
        Route::patch('products/{product}/stock', [ProductController::class, 'adjustStock'])->name('products.adjust-stock');
    });

    // Schedule tổng + ca làm (chỉ admin / general / manager)
    Route::middleware(\App\Http\Middleware\EnsureStaffRole::class.':admin,general,manager,employee')->group(function () {
        Route::get('schedule', [AppointmentController::class, 'index'])->name('schedule.index');
        Route::get('staff/work-schedule', [StaffController::class, 'workSchedule'])->name('staff.work-schedule');
        Route::post('staff/work-schedule/shifts', [StaffController::class, 'storeWorkShift'])->name('staff.work-shifts.store');
        Route::put('staff/work-schedule/shifts/{workShift}', [StaffController::class, 'updateWorkShift'])->name('staff.work-shifts.update');
        Route::delete('staff/work-schedule/shifts/{workShift}', [StaffController::class, 'destroyWorkShift'])->name('staff.work-shifts.destroy');
    });

    // Mọi staff đã đăng nhập
    Route::get('clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('clients/{customer}', [ClientController::class, 'show'])->name('clients.show');
    Route::get('clients/{customer}/edit', [ClientController::class, 'edit'])->name('clients.edit');
    Route::put('clients/{customer}', [ClientController::class, 'update'])->name('clients.update');

    // Chỉ admin
    Route::middleware(\App\Http\Middleware\EnsureStaffIsAdmin::class)->group(function () {
        Route::get('/dashboard', function () {
            $totalClients = \App\Models\Customer::count();
            $totalEmployees = \App\Models\Staff::count();
            $totalAppointments = \App\Models\Appointment::count();
            $totalServices = \App\Models\Service::count();
            $employees = \App\Models\Staff::all();
            $services = \App\Models\Service::all();
            $appointments = \App\Models\Appointment::with(['staff', 'service'])->get();

            return view('dashboard.home', compact('totalClients', 'totalEmployees', 'totalAppointments', 'totalServices', 'employees', 'services', 'appointments'));
        })->name('dashboard');

        Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
        Route::resource('staff', StaffController::class);
        Route::post('staff/{id}/toggle-active', [StaffController::class, 'toggleActive'])->name('staff.toggle-active');
        Route::resource('services', ServiceController::class);
    });
    Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');

    // Payment routes — khai báo /pay/momo trước /pay để URI dài khớp đúng
    Route::get('appointments/{appointment}/pay/momo', [PaymentController::class, 'initiateMoMo'])->name('appointments.momo.initiate');
    Route::get('appointments/{appointment}/pay', [PaymentController::class, 'show'])->name('appointments.pay');
    Route::post('appointments/{appointment}/pay', [PaymentController::class, 'process'])->name('appointments.pay.process');
});

    // MoMo callback — MoMo redirect về không có auth → để ngoài middleware
    // Xử lý thành công/thất bại rồi redirect về trang lịch
    Route::get('appointments/{appointment}/pay/momo/callback', [PaymentController::class, 'momoCallback'])
        ->name('appointments.momo.callback');

    // AJAX trả JSON mã QR MoMo (dùng trong trang thanh toán inline)
    Route::get('appointments/{appointment}/pay/momo/qr', [PaymentController::class, 'momoQrAjax'])
        ->middleware('auth:staff')
        ->name('appointments.momo.qr');

    // AJAX kiểm tra trạng thái thanh toán MoMo (trang QR tự polling)
Route::get('appointments/{appointment}/pay/momo/status', [PaymentController::class, 'momoStatus'])
    ->middleware('auth:staff')
    ->name('appointments.momo.status');

// Lưu lịch hẹn mới
Route::post('/save-appointment', [AppointmentController::class, 'store'])->name('appointments.store')->middleware('auth:staff');
Route::put('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update')->middleware('auth:staff');
Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy')->middleware('auth:staff');

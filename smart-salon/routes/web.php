<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SalonController;
use App\Http\Controllers\PaymentController;

Route::get('/customers/{id}', [SalonController::class, 'show']);
Route::get('/payments', [PaymentController::class, 'index']);
Route::post('/payments/store', [PaymentController::class, 'store']);
Route::get('/dashboard', [SalonController::class, 'index']);
// Routes cho Khách hàng
Route::get('/customers', [SalonController::class, 'customers']);
Route::post('/customers/store', [SalonController::class, 'storeCustomer']);
Route::post('/customers/update/{id}', [SalonController::class, 'updateCustomer']);
Route::get('/customers/delete/{id}', [SalonController::class, 'deleteCustomer']);

// Routes cho Nhân viên
Route::get('/employees', [SalonController::class, 'employees']);
Route::post('/employees/store', [SalonController::class, 'storeEmployee']);
Route::get('/employees/delete/{id}', [SalonController::class, 'deleteEmployee']);
Route::get('/', function () {
    return view('welcome');
});

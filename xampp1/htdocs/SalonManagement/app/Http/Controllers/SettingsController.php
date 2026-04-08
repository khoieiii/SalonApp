<?php

namespace App\Http\Controllers;

use App\Models\SalonSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = SalonSetting::allSettings();
        return view('dashboard.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'salon_name'        => 'nullable|string|max:100',
            'salon_address'     => 'nullable|string|max:255',
            'salon_phone'       => 'nullable|string|max:20',
            'salon_email'       => 'nullable|email|max:100',
            'salon_description' => 'nullable|string|max:1000',
            'open_time'         => 'nullable|date_format:H:i',
            'close_time'        => 'nullable|date_format:H:i',
            'open_days'         => 'nullable|array',
            'open_days.*'       => 'integer|min:1|max:7',
            'bank_id'           => 'nullable|string|max:20',
            'bank_account_no'   => 'nullable|string|max:30',
            'bank_account_name' => 'nullable|string|max:100',
        ]);

        foreach ($data as $key => $value) {
            if ($key === 'open_days') {
                SalonSetting::setValue($key, json_encode(array_values(array_unique($value))));
            } else {
                SalonSetting::setValue($key, $value ?? '');
            }
        }

        return back()->with('success', 'Đã lưu cài đặt thành công.');
    }
}

<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class OTPService
{
    const OTP_LENGTH = 6;
    const OTP_EXPIRY_MINUTES = 5;
    const MAX_ATTEMPTS = 5;
    const LOCKOUT_MINUTES = 15;

    /**
     * Generate OTP for a customer
     */
    public function generate(Customer $customer): string
    {
        $otp = $this->generateOtpCode();
        $expiresAt = Carbon::now()->addMinutes(self::OTP_EXPIRY_MINUTES);

        $customer->update([
            'otp_code' => $otp,
            'otp_expires_at' => $expiresAt,
        ]);

        // Store in cache for quick verification (also stores a separate copy in case DB fails)
        Cache::put("otp_{$customer->id}", [
            'code' => $otp,
            'expires_at' => $expiresAt->timestamp,
            'attempts' => 0,
        ], self::OTP_EXPIRY_MINUTES * 60 + 60);

        Log::info("OTP generated for customer {$customer->id}: {$otp}");

        return $otp;
    }

    /**
     * Verify OTP
     */
    public function verify(Customer $customer, string $otp): array
    {
        $lockoutKey = "otp_lockout_{$customer->id}";
        $lockoutData = Cache::get($lockoutKey);

        if ($lockoutData && $lockoutData['locked_until'] > time()) {
            $remainingMinutes = ceil(($lockoutData['locked_until'] - time()) / 60);
            return [
                'success' => false,
                'message' => "Tài khoản đã bị khóa. Vui lòng thử lại sau {$remainingMinutes} phút.",
                'locked' => true,
            ];
        }

        $cacheKey = "otp_{$customer->id}";
        $cacheData = Cache::get($cacheKey);
        $attempts = $cacheData['attempts'] ?? 0;

        if ($attempts >= self::MAX_ATTEMPTS) {
            Cache::put($lockoutKey, [
                'locked_until' => time() + (self::LOCKOUT_MINUTES * 60),
            ], self::LOCKOUT_MINUTES * 60);
            return [
                'success' => false,
                'message' => 'Bạn đã nhập sai quá nhiều lần. Vui lòng thử lại sau ' . self::LOCKOUT_MINUTES . ' phút.',
                'locked' => true,
            ];
        }

        // Check if OTP matches
        if (!$customer->otp_code || !$customer->otp_expires_at) {
            return [
                'success' => false,
                'message' => 'Mã OTP không tồn tại. Vui lòng yêu cầu mã mới.',
                'locked' => false,
            ];
        }

        // Check expiry
        if (Carbon::now()->greaterThan(Carbon::parse($customer->otp_expires_at))) {
            $this->incrementAttempts($customer);
            return [
                'success' => false,
                'message' => 'Mã OTP đã hết hạn. Vui lòng yêu cầu mã mới.',
                'expired' => true,
                'locked' => false,
            ];
        }

        // Verify code (case-insensitive, ignore spaces)
        $inputOtp = str_replace(' ', '', $otp);
        $storedOtp = str_replace(' ', '', $customer->otp_code);

        if ($inputOtp !== $storedOtp) {
            $this->incrementAttempts($customer);
            $remaining = self::MAX_ATTEMPTS - $attempts - 1;
            return [
                'success' => false,
                'message' => "Mã OTP không đúng. Bạn còn {$remaining} lần thử.",
                'locked' => false,
            ];
        }

        // Success - clear OTP
        $this->clear($customer);

        return [
            'success' => true,
            'message' => 'Xác thực thành công!',
        ];
    }

    /**
     * Clear OTP data after successful verification
     */
    public function clear(Customer $customer): void
    {
        $customer->update([
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        Cache::forget("otp_{$customer->id}");
        Cache::forget("otp_lockout_{$customer->id}");
    }

    /**
     * Send OTP via email
     */
    public function sendViaEmail(Customer $customer): bool
    {
        $otp = $this->generate($customer);

        try {
            \Illuminate\Support\Facades\Mail::to($customer->email)
                ->send(new \App\Mail\OTPVerificationMail($otp, $customer));

            Log::info("OTP email sent to {$customer->email}");
            return true;
        } catch (\Exception $e) {
            Log::error("Failed to send OTP email: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Resend OTP (generates new OTP)
     */
    public function resend(Customer $customer): array
    {
        // Check rate limit - only allow resend every 60 seconds
        $rateLimitKey = "otp_rate_limit_{$customer->id}";
        if (Cache::has($rateLimitKey)) {
            $remainingSeconds = Cache::get($rateLimitKey . '_expires') - time();
            return [
                'success' => false,
                'message' => "Vui lòng chờ {$remainingSeconds} giây trước khi yêu cầu mã mới.",
                'cooldown' => true,
            ];
        }

        $this->generate($customer);

        // Set rate limit for 60 seconds
        Cache::put($rateLimitKey, true, 60);
        Cache::put($rateLimitKey . '_expires', time() + 60, 60);

        // Try to send email
        $sent = $this->sendViaEmail($customer);

        if ($sent) {
            return [
                'success' => true,
                'message' => 'Mã OTP mới đã được gửi đến email của bạn.',
            ];
        }

        // For development - return OTP in response
        if (config('app.debug')) {
            return [
                'success' => true,
                'message' => 'Mã OTP mới: ' . $otp . ' (Development mode - email not sent)',
                'otp' => $otp,
            ];
        }

        return [
            'success' => false,
            'message' => 'Không thể gửi email. Vui lòng thử lại sau.',
        ];
    }

    /**
     * Get remaining attempts
     */
    public function getRemainingAttempts(Customer $customer): int
    {
        $cacheKey = "otp_{$customer->id}";
        $cacheData = Cache::get($cacheKey);
        $attempts = $cacheData['attempts'] ?? 0;
        return max(0, self::MAX_ATTEMPTS - $attempts);
    }

    /**
     * Generate random OTP code
     */
    private function generateOtpCode(): string
    {
        return str_pad((string) random_int(0, 999999), self::OTP_LENGTH, '0', STR_PAD_LEFT);
    }

    /**
     * Increment failed attempts
     */
    private function incrementAttempts(Customer $customer): void
    {
        $cacheKey = "otp_{$customer->id}";
        $cacheData = Cache::get($cacheKey) ?? [];
        $attempts = ($cacheData['attempts'] ?? 0) + 1;
        $expiresAt = $cacheData['expires_at'] ?? (time() + self::OTP_EXPIRY_MINUTES * 60);

        Cache::put($cacheKey, [
            'code' => $customer->otp_code,
            'expires_at' => $expiresAt,
            'attempts' => $attempts,
        ], max(0, $expiresAt - time()) + 60);
    }
}

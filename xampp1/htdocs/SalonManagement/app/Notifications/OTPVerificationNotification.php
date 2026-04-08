<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OTPVerificationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected string $otp;
    protected ?string $purpose;
    protected int $expiresMinutes = 5;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $otp, string $purpose = null)
    {
        $this->otp = $otp;
        $this->purpose = $purpose;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Mã xác thực OTP - OG Salon')
            ->view('emails.otp-verification', [
                'otp' => $this->otp,
                'customer' => $notifiable,
                'expiresMinutes' => $this->expiresMinutes,
                'purpose' => $this->purpose,
            ]);
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'otp' => $this->otp,
            'purpose' => $this->purpose,
            'expires_at' => now()->addMinutes($this->expiresMinutes)->timestamp,
        ];
    }
}

<?php

namespace App\Notifications;

use App\Models\Admin;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminResetPassword extends Notification
{
    use Queueable;

    public function __construct(
        #[\SensitiveParameter]
        public string $token
    ) {}

    public function via(Admin $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(Admin $notifiable): MailMessage
    {
        $url = route('admin.password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        $expire = config('auth.passwords.admins.expire', 60);

        return (new MailMessage)
            ->subject('إعادة تعيين كلمة المرور - لوحة الإدارة')
            ->line('تم طلب إعادة تعيين كلمة المرور لحسابك.')
            ->action('إعادة تعيين كلمة المرور', $url)
            ->line('ينتهي الرابط خلال :count دقيقة.', ['count' => $expire])
            ->line('إذا لم تطلب هذا، تجاهل الرسالة.');
    }
}

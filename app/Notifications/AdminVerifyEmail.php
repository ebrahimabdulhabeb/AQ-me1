<?php

namespace App\Notifications;

use App\Models\Admin;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;

class AdminVerifyEmail extends Notification
{
    use Queueable;

    /**
     * إنشاء رابط التحقق للوحة الأدمن (سوبر أدمن فقط).
     */
    public function via(Admin $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(Admin $notifiable): MailMessage
    {
        $url = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('تحقق من بريدك - لوحة الإدارة')
            ->line('اضغط الزر أدناه للتحقق من بريدك الإلكتروني.')
            ->action('تحقق من البريد', $url)
            ->line('إذا لم تطلب هذا، تجاهل الرسالة.');
    }

    protected function verificationUrl(Admin $notifiable): string
    {
        return URL::temporarySignedRoute(
            'admin.verification.verify',
            Carbon::now()->addMinutes(Config::get('auth.verification.expire', 60)),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );
    }
}

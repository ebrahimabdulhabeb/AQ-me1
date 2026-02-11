<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        if (! $request->expectsJson()) {
            // أي طلب يخص لوحة الإدارة فقط
            if ($request->is('admin') || $request->is('admin/*')) {
                return route('admin.login'); // صح
            }

            // أي طلب عام، تجاهله أو اعد توجيهه للصفحة الرئيسية
            return '/'; // بديل عن route('login') الغير موجود
        }

        return null;
    }
}

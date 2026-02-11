<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * يطبق فقط على السوبر أدمن: يمنع الوصول للوحة حتى يتحقق من البريد.
 * الأدمن العادي لا يُطلب منه تحقق البريد.
 */
class EnsureSuperAdminEmailVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = Auth::guard('admin')->user();

        if (! $admin) {
            return $next($request);
        }

        if ($admin->isSuperAdmin() && ! $admin->hasVerifiedEmail()) {
            return redirect()->route('admin.verification.notice');
        }

        return $next($request);
    }
}

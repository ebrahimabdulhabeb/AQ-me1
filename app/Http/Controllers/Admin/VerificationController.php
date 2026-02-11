<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * تحقق البريد للسوبر أدمن فقط.
 * الأدمن العادي لا يمر من هنا.
 */
class VerificationController extends Controller
{
    /**
     * عرض صفحة "تحقق من بريدك".
     */
    public function notice(Request $request): View|RedirectResponse
    {
        $admin = Auth::guard('admin')->user();

        if (! $admin || ! $admin->isSuperAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($admin->hasVerifiedEmail()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.verify-email');
    }

    /**
     * التحقق من الرابط الموقّع (إيميل التحقق).
     */
    public function verify(Request $request): RedirectResponse
    {
        if (! $request->hasValidSignature()) {
            abort(403, 'الرابط منتهي أو غير صالح.');
        }

        $admin = \App\Models\Admin::findOrFail($request->route('id'));

        if (! hash_equals(
            (string) $request->route('hash'),
            sha1($admin->getEmailForVerification())
        )) {
            abort(403);
        }

        if ($admin->hasVerifiedEmail()) {
            return redirect()->route('admin.dashboard');
        }

        if ($admin->markEmailAsVerified()) {
            event(new Verified($admin));
        }

        return redirect()->route('admin.dashboard')
            ->with('status', 'تم التحقق من البريد بنجاح.');
    }

    /**
     * إعادة إرسال إيميل التحقق.
     */
    public function resend(Request $request): RedirectResponse
    {
        $admin = Auth::guard('admin')->user();

        if (! $admin || ! $admin->isSuperAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($admin->hasVerifiedEmail()) {
            return redirect()->route('admin.dashboard');
        }

        $admin->sendEmailVerificationNotification();

        return back()->with('status', 'تم إرسال رابط التحقق إلى بريدك.');
    }
}

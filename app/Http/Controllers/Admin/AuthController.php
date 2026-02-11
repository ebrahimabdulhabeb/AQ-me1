<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminLoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function create()
    {
        return view('admin.auth.login');
    }

    public function store(AdminLoginRequest $request)
    {
        if (! Auth::guard('admin')->attempt(
            $request->only('email', 'password'),
            $request->remember()
        )) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'بيانات الدخول غير صحيحة.',
                ]);
        }

        $request->session()->regenerate();

        $admin = Auth::guard('admin')->user();
        if ($admin->isSuperAdmin() && ! $admin->hasVerifiedEmail()) {
            return redirect()->route('admin.verification.notice');
        }

        return redirect()->intended(
            route('admin.dashboard')
        );
    }

    public function destroy(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}

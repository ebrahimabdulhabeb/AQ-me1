<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ForgotPasswordController as AdminForgotPasswordController;
use App\Http\Controllers\Admin\VerificationController as AdminVerificationController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use Illuminate\Support\Facades\Route;


Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        // تسجيل الدخول
        Route::get('/login', [AdminAuthController::class, 'create'])
            ->name('login')
            ->middleware('guest:admin');

        Route::post('/login', [AdminAuthController::class, 'store'])
            ->name('login.store')
            ->middleware('throttle:login');

        Route::post('/logout', [AdminAuthController::class, 'destroy'])
            ->name('logout')
            ->middleware('auth:admin');

        // تحقق البريد (سوبر أدمن فقط)
        Route::middleware('auth:admin')->group(function () {
            Route::get('/email/verify', [AdminVerificationController::class, 'notice'])
                ->name('verification.notice');
            Route::get('/email/verify/{id}/{hash}', [AdminVerificationController::class, 'verify'])
                ->name('verification.verify');
            Route::post('/email/verification-notification', [AdminVerificationController::class, 'resend'])
                ->name('verification.send');
        });

        // نسيت كلمة المرور (إرسال الرابط بالبريد)
        Route::get('/forgot-password', [AdminForgotPasswordController::class, 'showLinkRequestForm'])
            ->name('password.request')
            ->middleware('guest:admin');
        Route::post('/forgot-password', [AdminForgotPasswordController::class, 'sendResetLinkEmail'])
            ->name('password.email')
            ->middleware('guest:admin');
        Route::get('/reset-password/{token}', [AdminForgotPasswordController::class, 'showResetForm'])
            ->name('password.reset');
        Route::post('/reset-password', [AdminForgotPasswordController::class, 'reset'])
            ->name('password.update');

        // لوحة التحكم (يتطلب دخول + تحقق بريد للسوبر أدمن فقط)
        Route::get('/', DashboardController::class)->name('dashboard')
            ->middleware(['auth:admin', \App\Http\Middleware\EnsureSuperAdminEmailVerified::class]);

        // إدارة الأدمن (CRUD) - خاص بالسوبر أدمن فقط
        Route::middleware(['auth:admin', \App\Http\Middleware\EnsureSuperAdminEmailVerified::class])
            ->group(function () {
                Route::resource('admins', \App\Http\Controllers\Admin\AdminController::class)
                    ->names('admins');
                // إدارة المنتجات
                Route::resource('products', AdminProductController::class)
                    ->names('products');
                //اداره الاصناف
                Route::resource('categories', AdminCategoryController::class)
                    ->names('categories');
            });
    });

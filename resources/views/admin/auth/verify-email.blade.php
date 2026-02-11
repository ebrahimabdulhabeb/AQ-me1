<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no" />
    <title>تحقق من البريد - لوحة الإدارة</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('admins/assets/img/favicon/favicon.ico') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('admins/assets/vendor/fonts/iconify-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('admins/assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('admins/assets/css/demo.css') }}" />
</head>
<body class="bg-light">
    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">
                <div class="card px-sm-6 px-0 shadow-sm">
                    <div class="card-body">
                        <div class="app-brand justify-content-center mb-4">
                            <span class="app-brand-text demo text-heading fw-bold">لوحة التحكم</span>
                        </div>
                        <h4 class="mb-1">تحقق من بريدك</h4>
                        <p class="mb-4">
                            تم إرسال رابط التحقق إلى بريدك. اضغط الرابط في الرسالة لتفعيل الحساب.
                        </p>
                        @if (session('status'))
                            <div class="alert alert-success mb-4">{{ session('status') }}</div>
                        @endif
                        <form method="POST" action="{{ route('admin.verification.send') }}">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100">
                                إعادة إرسال رابط التحقق
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

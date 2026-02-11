<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>نسيت كلمة المرور - لوحة الإدارة</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('admins/assets/img/favicon/favicon.ico') }}" />
    <link rel="stylesheet" href="{{ asset('admins/assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('admins/assets/css/demo.css') }}" />
</head>
<body class="bg-light">
    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">
                <div class="card px-sm-6 px-0 shadow-sm">
                    <div class="card-body">
                        <h4 class="mb-1">نسيت كلمة المرور</h4>
                        <p class="mb-4">أدخل بريدك وسنرسل لك رابط إعادة التعيين.</p>
                        @if (session('status'))
                            <div class="alert alert-success mb-4">{{ session('status') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger mb-4">
                                @foreach ($errors->all() as $err)
                                    <div>{{ $err }}</div>
                                @endforeach
                            </div>
                        @endif
                        <form method="POST" action="{{ route('admin.password.email') }}">
                            @csrf
                            <div class="mb-4">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus />
                            </div>
                            <button type="submit" class="btn btn-primary w-100 mb-3">إرسال الرابط</button>
                            <a href="{{ route('admin.login') }}" class="btn btn-outline-secondary w-100">العودة لتسجيل الدخول</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>تعيين كلمة مرور جديدة - لوحة الإدارة</title>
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
                        <h4 class="mb-1">تعيين كلمة مرور جديدة</h4>
                        <p class="mb-4">أدخل كلمة المرور الجديدة مرتين.</p>
                        @if ($errors->any())
                            <div class="alert alert-danger mb-4">
                                @foreach ($errors->all() as $err)
                                    <div>{{ $err }}</div>
                                @endforeach
                            </div>
                        @endif
                        <form method="POST" action="{{ route('admin.password.update') }}">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}" />
                            <div class="mb-4">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <input id="email" type="email" name="email" class="form-control"
                                    value="{{ old('email', $email) }}" required />
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label">كلمة المرور الجديدة</label>
                                <input id="password" type="password" name="password" class="form-control" required minlength="8" />
                            </div>
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required />
                            </div>
                            <button type="submit" class="btn btn-primary w-100">تعيين كلمة المرور</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

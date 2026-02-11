{{-- <!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل دخول الإدارة</title>

    <!-- @vite(['resources/css/app.css', 'resources/js/app.js']) -->
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h4 mb-3">تسجيل دخول الإدارة</h1>

                    <form method="POST" action="{{ route('admin.login.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">البريد الإلكتروني</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                            >
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">كلمة المرور</label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                required
                                autocomplete="current-password"
                            >
                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" @checked(old('remember'))>
                            <label class="form-check-label" for="remember">تذكرني</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">دخول</button>
                    </form>
                </div>
            </div>

            <p class="text-muted small mt-3 mb-0">
                هذا المسار مخصص للمشرفين فقط.
            </p>
        </div>
    </div>
</div>
</body>
</html>
 --}}


 <!DOCTYPE html>
<html lang="en" dir="rtl" class="layout-menu-fixed layout-compact"
    {{-- data-assets-path="{{ asset('admins/assets/') }}" data-template="vertical-menu-template-free"> --}}

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no" />
    <meta name="robots" content="noindex, nofollow" />
    {{-- <title>@yield('title', 'Dashboard')</title> --}}

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('admins/assets/img/favicon/favicon.ico') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans&display=swap" rel="stylesheet" />

    <!-- Vendor & Core CSS -->
    <link rel="stylesheet" href="{{ asset('admins/assets/vendor/fonts/iconify-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('admins/assets/vendor/libs/pickr/pickr-themes.css') }}" />
    <link rel="stylesheet" href="{{ asset('admins/assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('admins/assets/css/demo.css') }}" />

    <!-- Datatables CSS -->
    <link rel="stylesheet"
        href="{{ asset('admins/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet"
        href="{{ asset('admins/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
    <link rel="stylesheet"
        href="{{ asset('admins/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}" />

    <!-- Helpers -->
    <script src="{{ asset('admins/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('admins/assets/vendor/js/template-customizer.js') }}"></script>
    <script src="{{ asset('admins/assets/js/config.js') }}"></script>

    @stack('styles')
</head>

<body class="bg-light">

    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">

                <!-- Login Card -->
                <div class="card px-sm-6 px-0 shadow-sm">
                    <div class="card-body">

                        <!-- Logo -->
                        <div class="app-brand justify-content-center mb-4">
                            <a href="#" class="app-brand-link gap-2">
                                <span class="app-brand-logo demo text-primary">
                                    <!-- شعار -->
                                    <svg width="25" height="42"></svg>
                                </span>
                                <span class="app-brand-text demo text-heading fw-bold">
                                    لوحة التحكم
                                </span>
                            </a>
                        </div>
                        <!-- /Logo -->

                        <h4 class="mb-1">مرحبًا 👋</h4>
                        <p class="mb-6">تسجيل دخول الإدارة</p>

                        <!-- Admin Login Form -->
                        <form method="POST" action="{{ route('admin.login.store') }}" class="mb-6">
                            @csrf

                            <!-- Email -->
                            <div class="mb-4">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                >
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="mb-4 form-password-toggle">
                                <label for="password" class="form-label">كلمة المرور</label>
                                <div class="input-group input-group-merge">
                                    <input
                                        id="password"
                                        type="password"
                                        name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        required
                                        autocomplete="current-password"
                                    >
                                    <span class="input-group-text cursor-pointer">
                                        <i class="icon-base bx bx-hide"></i>
                                    </span>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Remember Me -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="remember"
                                        id="remember"
                                        value="1"
                                        @checked(old('remember'))
                                    >
                                    <label class="form-check-label" for="remember">
                                        تذكرني
                                    </label>
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="mb-4">
                                <button type="submit" class="btn btn-primary d-grid w-100">
                                    دخول
                                </button>
                            </div>

                            <div class="text-center">
                                <a href="{{ route('admin.password.request') }}">نسيت كلمة المرور؟</a>
                            </div>
                        </form>

                        <p class="text-muted small text-center mb-0">
                            هذا المسار مخصص للمشرفين فقط.
                        </p>

                    </div>
                </div>
                <!-- /Login Card -->

            </div>
        </div>
    </div>


    {{-- <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script> --}}

    <!-- Core JS: jQuery يجب أن يكون أولاً -->
    <script src="{{ asset('admins/assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('admins/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('admins/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('admins/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script src="{{ asset('admins/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('admins/assets/vendor/js/menu.js') }}"></script>

    <!-- Vendors JS: DataTables يجب أن يحمل بعد jQuery و Bootstrap -->
    <script src="{{ asset('admins/assets/vendor/libs/datatables/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('admins/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    {{-- <script src="{{ asset('admins/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js') }}"></script> --}}
    {{-- <script src="{{ asset('admins/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.js') }}"></script> --}}

    <!-- Main JS -->
    <script src="{{ asset('admins/assets/js/main.js') }}"></script>

    <script src="{{ asset('admins/assets/js/ui-toasts.js') }}"></script>

    {{-- SweetAlert2 Script --}}
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('swal-confirm.js') }}"></script>
    <script>
        $(document).ready(function() {
            var table = $('#DataTables_Table_0').DataTable({
                responsive: true
            });

            $('#dt-search-0').on('keyup', function() {
                table.search(this.value).draw();
            });

            $('#dt-length-0').on('change', function() {
                table.page.len(this.value).draw();
            });
        });
    </script>


    <!-- أي سكربت إضافي -->
    @stack('scripts')

</body>

</html>

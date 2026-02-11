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
    <link rel="stylesheet" href="{{ asset('admins/assets/css/custom-datatables.css') }}" />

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

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            <!-- Sidebar -->
            @include('layouts.admin.sidenav')
            <!-- / Sidebar -->

            <div class="layout-page">
                <!-- Navbar -->
                @include('layouts.admin.navbar')
                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        @if (session('success'))
                            <div class="bs-toast toast fade show bg-success position-fixed top-0 end-0 m-3"
                                role="alert" aria-live="assertive" aria-atomic="true">
                                <div class="toast-header">
                                    <i class="icon-base bx bx-check-circle me-2 text-success"></i>
                                    <div class="me-auto fw-medium">نجاح</div>
                                    <button type="button" class="btn-close" data-bs-dismiss="toast"
                                        aria-label="Close"></button>
                                </div>
                                <div class="toast-body">
                                    {{ session('success') }}
                                </div>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="bs-toast toast fade show bg-danger position-fixed top-0 end-0 m-3"
                                role="alert" aria-live="assertive" aria-atomic="true">
                                <div class="toast-header">
                                    <i class="icon-base bx bx-error me-2 text-danger"></i>
                                    <div class="me-auto fw-medium">خطأ</div>
                                    <button type="button" class="btn-close" data-bs-dismiss="toast"
                                        aria-label="Close"></button>
                                </div>
                                <div class="toast-body">
                                    {{ session('error') }}
                                </div>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="bs-toast toast fade show bg-warning position-fixed top-0 end-0 m-3"
                                role="alert" aria-live="assertive" aria-atomic="true">
                                <div class="toast-header">
                                    <i class="icon-base bx bx-error-circle me-2 text-warning"></i>
                                    <div class="me-auto fw-medium">تحقق من البيانات</div>
                                    <button type="button" class="btn-close" data-bs-dismiss="toast"
                                        aria-label="Close"></button>
                                </div>
                                <div class="toast-body">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                </div>
                <!-- / Content wrapper -->

                <!-- Footer -->
                @include('layouts.admin.footer')
                <!-- / Footer -->

                <div class="content-backdrop fade"></div>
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
    {{-- <script src="{{ asset('admins//swal-confirm.js') }}"></script> --}}
    {{-- <script>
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
    </script> --}}


    <!-- أي سكربت إضافي -->
    @stack('scripts')

</body>

</html>

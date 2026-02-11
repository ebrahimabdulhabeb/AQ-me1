{{-- @extends('layouts.admin.app')

@section('title', 'إدارة الأدمن')

@section('content')
    {{ Breadcrumbs::render('admin.admins.index') }}

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>قائمة الأدمن</h4>
        <a href="{{ route('admin.admins.create') }}" class="btn btn-primary">إنشاء أدمن جديد</a>
    </div>

    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>الإيميل</th>
                        <th>الدور</th>
                        <th>فعال</th>
                        <th>تاريخ الإنشاء</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($admins as $admin)
                        <tr>
                            <td>{{ $admin->id }}</td>
                            <td>{{ $admin->name }}</td>
                            <td>{{ $admin->email }}</td>
                            <td>{{ $admin->role }}</td>
                            <td>{{ $admin->is_active ? 'نعم' : 'لا' }}</td>
                            <td>{{ $admin->created_at->format('Y-m-d') }}</td>
                            <td>
                                <a href="{{ route('admin.admins.edit', $admin) }}" class="btn btn-sm btn-warning">تعديل</a>
                                <form action="{{ route('admin.admins.destroy', $admin) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header border-bottom">
            <h5 class="card-title mb-0">Search Filters</h5>
            <div class="d-flex justify-content-between align-items-center row pt-4 gap-md-0 g-6">
                <div class="col-md-4 user_role"><select id="UserRole" class="form-select text-capitalize">
                        <option value="">Select Role</option>
                        <option value="Admin">Admin</option>
                        <option value="Author">Author</option>
                        <option value="Editor">Editor</option>

                    </select></div>

                <div class="col-md-4 user_status"><select id="FilterTransaction" class="form-select text-capitalize">
                        <option value="">Select Status</option>
                        <option value="Active" class="text-capitalize">Active</option>
                        <option value="Inactive" class="text-capitalize">Inactive</option>
                    </select></div>
            </div>
        </div>
        <div class="card-datatable">
            <div id="DataTables_Table_0_wrapper" class="dt-container dt-bootstrap5 dt-empty-footer">
                <div class="row mx-3 my-0 justify-content-between">
                    <div
                        class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto mt-0">
                        <div class="dt-length mb-md-6 mb-0"><select name="DataTables_Table_0_length"
                                aria-controls="DataTables_Table_0" class="form-select ms-0" id="dt-length-0">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select><label for="dt-length-0"></label></div>
                    </div>
                    <div
                        class="d-md-flex align-items-center dt-layout-end col-md-auto ms-auto d-flex gap-md-4 justify-content-md-between justify-content-center gap-4 flex-wrap mt-0">
                        <div class="dt-search mb-md-6 mb-2"><input type="search" class="form-control" id="dt-search-0"
                                placeholder="Search User" aria-controls="DataTables_Table_0"><label
                                for="dt-search-0"></label></div>
                        <div class="dt-buttons btn-group flex-wrap d-flex gap-4 mb-md-0 mb-6">
                            <div class="btn-group"><button
                                    class="btn buttons-collection btn-label-secondary dropdown-toggle" tabindex="0"
                                    aria-controls="DataTables_Table_0" type="button" aria-haspopup="dialog"
                                    aria-expanded="false"><span><span class="d-flex align-items-center gap-2"><i
                                                class="icon-base bx bx-export icon-sm"></i> <span
                                                class="d-none d-sm-inline-block">Export</span></span></span></button></div>
                            <button class="btn add-new btn-primary" tabindex="0" aria-controls="DataTables_Table_0"
                                type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasAddUser"><span><i
                                        class="icon-base bx bx-plus icon-sm me-0 me-sm-2"></i><span
                                        class="d-none d-sm-inline-block">Add New User</span></span></button>
                        </div>
                    </div>
                </div>
                <div class="justify-content-between dt-layout-table">
                    <div class="d-md-flex justify-content-between align-items-center dt-layout-full table-responsive">
                        <table class="datatables-users table border-top dataTable dtr-column" id="DataTables_Table_0"
                            aria-describedby="DataTables_Table_0_info" style="width: 100%;">
                            <colgroup>
                                <col data-dt-column="1" style="width: 58px;">
                                <col data-dt-column="2" style="width: 277.788px;">
                                <col data-dt-column="3" style="width: 142.581px;">
                                <col data-dt-column="4" style="width: 112.037px;">
                                <col data-dt-column="5" style="width: 102.356px;">
                                <col data-dt-column="6" style="width: 107.662px;">
                                <col data-dt-column="7" style="width: 154.019px;">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th data-dt-column="0" class="control dt-orderable-none dtr-hidden" rowspan="1"
                                        colspan="1" aria-label="" style="display: none;"><span
                                            class="dt-column-title"></span><span class="dt-column-order"></span></th>
                                    <th data-dt-column="1" rowspan="1" colspan="1"
                                        class="dt-select dt-orderable-none" aria-label=""><span
                                            class="dt-column-title"></span><span class="dt-column-order"></span><input
                                            class="form-check-input" type="checkbox" aria-label="Select all rows"></th>
                                    <th data-dt-column="2" rowspan="1" colspan="1"
                                        class="dt-orderable-asc dt-orderable-desc dt-ordering-desc" aria-sort="descending"
                                        aria-label="User: Activate to remove sorting" tabindex="0"><span
                                            class="dt-column-title" role="button">User</span><span
                                            class="dt-column-order"></span></th>
                                    <th data-dt-column="3" rowspan="1" colspan="1"
                                        class="dt-orderable-asc dt-orderable-desc" aria-label="Role: Activate to sort"
                                        tabindex="0"><span class="dt-column-title" role="button">Role</span><span
                                            class="dt-column-order"></span></th>
                                    <th data-dt-column="4" rowspan="1" colspan="1"
                                        class="dt-orderable-asc dt-orderable-desc" aria-label="Plan: Activate to sort"
                                        tabindex="0"><span class="dt-column-title" role="button">Plan</span><span
                                            class="dt-column-order"></span></th>
                                    <th data-dt-column="5" rowspan="1" colspan="1"
                                        class="dt-orderable-asc dt-orderable-desc" aria-label="Billing: Activate to sort"
                                        tabindex="0"><span class="dt-column-title" role="button">Billing</span><span
                                            class="dt-column-order"></span></th>
                                    <th data-dt-column="6" rowspan="1" colspan="1"
                                        class="dt-orderable-asc dt-orderable-desc" aria-label="Status: Activate to sort"
                                        tabindex="0"><span class="dt-column-title" role="button">Status</span><span
                                            class="dt-column-order"></span></th>
                                    <th data-dt-column="7" rowspan="1" colspan="1" class="dt-orderable-none"
                                        aria-label="Actions"><span class="dt-column-title">Actions</span><span
                                            class="dt-column-order"></span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="control dtr-hidden" tabindex="0" style="display: none;"></td>
                                    <td class="dt-select"><input aria-label="Select row" class="form-check-input"
                                            type="checkbox"></td>
                                    <td class="sorting_1">
                                        <div class="d-flex justify-content-start align-items-center user-name">
                                            <div class="avatar-wrapper">
                                                <div class="avatar avatar-sm me-4"><span
                                                        class="avatar-initial rounded-circle bg-label-primary">TB</span>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column"><a href="app-user-view-account.html"
                                                    class="text-heading text-truncate"><span class="fw-medium">Travus
                                                        Bruntjen</span></a><small>tbruntjeni@sitemeter.com</small></div>
                                        </div>
                                    </td>
                                    <td><span class="text-truncate d-flex align-items-center text-heading"><i
                                                class="icon-base bx bx-desktop text-danger me-2"></i>Admin</span></td>
                                    <td><span class="text-heading">Enterprise</span></td>
                                    <td>Manual - Cash</td>
                                    <td><span class="badge bg-label-success" text-capitalized="">Active</span></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <a href="javascript:;" class="btn btn-icon delete-record">
                                                <i class="icon-base bx bx-trash icon-md"></i>
                                            </a>
                                            <a href="app-user-view-account.html" class="btn btn-icon">
                                                <i class="icon-base bx bx-show icon-md"></i>
                                            </a>
                                            <a href="javascript:;" class="btn btn-icon dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown">
                                                <i class="icon-base bx bx-dots-vertical-rounded icon-md"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end m-0">
                                                <a href="javascript:;" class="dropdown-item">Edit</a>
                                                <a href="javascript:;" class="dropdown-item">Suspend</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot></tfoot>
                        </table>
                    </div>
                </div>
                <div class="row mx-3 justify-content-between">
                    <div
                        class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto mt-0">
                        <div class="dt-info" aria-live="polite" id="DataTables_Table_0_info" role="status">Showing 1 to
                            1 of 1 entry (filtered from 50 total entries)</div>
                    </div>
                    <div
                        class="d-md-flex align-items-center dt-layout-end col-md-auto ms-auto d-flex gap-md-4 justify-content-md-between justify-content-center gap-4 flex-wrap mt-0">
                        <div class="dt-paging">
                            <nav aria-label="pagination">
                                <ul class="pagination">
                                    <li class="dt-paging-button page-item disabled"><button class="page-link previous"
                                            role="link" type="button" aria-controls="DataTables_Table_0"
                                            aria-disabled="true" aria-label="Previous" data-dt-idx="previous"
                                            tabindex="-1"><i class="icon-base bx bx-chevron-left icon-18px"></i></button>
                                    </li>
                                    <li class="dt-paging-button page-item active"><button class="page-link"
                                            role="link" type="button" aria-controls="DataTables_Table_0"
                                            aria-current="page" data-dt-idx="0">1</button></li>
                                    <li class="dt-paging-button page-item disabled"><button class="page-link next"
                                            role="link" type="button" aria-controls="DataTables_Table_0"
                                            aria-disabled="true" aria-label="Next" data-dt-idx="next" tabindex="-1"><i
                                                class="icon-base bx bx-chevron-right icon-18px"></i></button></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $admins->links() }}
    </div>
@endsection
 --}}


 @extends('layouts.admin.app')

@section('title', 'إدارة الأدمن')

@section('content')
    {{ Breadcrumbs::render('admin.admins.index') }}



<!-- Role Cards - النسخة المبسطة -->
<div class="mb-6">
    <p class="mb-4">الدور يمنح صلاحيات الوصول إلى القوائم والميزات المحددة مسبقًا.</p>

    <div class="row g-4">
        <!-- كرت مشرف عام -->
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="mb-1">مشرف عام</h5>
                            <small class="text-muted">صلاحيات كاملة</small>
                        </div>
                        <span class="badge bg-label-primary">Admin</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <span class="avatar-initial rounded-circle bg-label-primary">
                                <i class="bx bx-user-check"></i>
                            </span>
                        </div>
                        <div>
                            <h4 class="mb-0">{{ $counts['admin'] ?? 0 }}</h4>
                            <small class="text-muted">عدد المشرفين</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- كرت مؤلف -->
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="mb-1">مؤلف</h5>
                            <small class="text-muted">إدارة المحتوى</small>
                        </div>
                        <span class="badge bg-label-info">Author</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <span class="avatar-initial rounded-circle bg-label-info">
                                <i class="bx bx-edit"></i>
                            </span>
                        </div>
                        <div>
                            <h4 class="mb-0">{{ $counts['author'] ?? 0 }}</h4>
                            <small class="text-muted">عدد المؤلفين</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- كرت محرر -->
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="mb-1">محرر</h5>
                            <small class="text-muted">مراجعة المحتوى</small>
                        </div>
                        <span class="badge bg-label-warning">Editor</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <span class="avatar-initial rounded-circle bg-label-warning">
                                <i class="bx bx-file"></i>
                            </span>
                        </div>
                        <div>
                            <h4 class="mb-0">{{ $counts['editor'] ?? 0 }}</h4>
                            <small class="text-muted">عدد المحررين</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- كرت الإجمالي -->
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="mb-1">الإجمالي</h5>
                            <small class="text-muted">جميع المستخدمين</small>
                        </div>
                        <span class="badge bg-label-secondary">Total</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <span class="avatar-initial rounded-circle bg-label-secondary">
                                <i class="bx bx-group"></i>
                            </span>
                        </div>
                        <div>
                            <h4 class="mb-0">{{ $counts['total'] ?? 0 }}</h4>
                            <small class="text-muted">عدد جميع الأدمن</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>قائمة الأدمن</h4>
        <a href="{{ route('admin.admins.create') }}" class="btn btn-primary">
            <i class="bx bx-plus me-2"></i>إنشاء أدمن جديد
        </a>
    </div>

    <!-- Admin List Table -->
    <div class="card">
        <div class="card-datatable table-responsive">
            <div id="DataTables_Table_0_wrapper" class="dt-container dt-bootstrap5 dt-empty-footer">

                <!-- Header: Search & Controls -->
                <div class="row ms-3 my-0 justify-content-between">

                    <!-- Search Box -->
                    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto px-3 mt-0">
                        <div class="dt-search">
                            <input type="search" class="form-control ms-0" id="dt-search-0"
                                   placeholder="بحث بالاسم أو الإيميل..." aria-controls="DataTables_Table_0">
                            <label for="dt-search-0"></label>
                        </div>
                    </div>

                    <!-- Length & Export Buttons -->
                    <div class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto ms-auto px-3 mt-0">

                        <!-- Rows per page -->
                        <div class="dt-length mt-md-6 mt-0">
                            <select name="DataTables_Table_0_length" aria-controls="DataTables_Table_0"
                                    class="form-select" id="dt-length-0">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                            <label for="dt-length-0"></label>
                        </div>

                        <!-- Export Button -->
                        <div class="dt-buttons btn-group flex-wrap gap-2 px-3 mt-0">
                            <button class="btn buttons-collection btn-label-primary dropdown-toggle btn-label-secondary"
                                    tabindex="0" aria-controls="DataTables_Table_0" type="button"
                                    aria-haspopup="dialog" aria-expanded="false">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="icon-base bx bx-export icon-sm"></i>
                                    <span class="d-none d-sm-inline-block">تصدير</span>
                                </span>
                            </button>
                        </div>

                    </div>
                </div>

                <!-- Filters -->
                <div class="row mx-3 mb-3">
                    <div class="col-md-4">
                        <select id="filter-role" class="form-select text-capitalize">
                            <option value="">جميع الأدوار</option>
                            <option value="admin">مشرف عام</option>
                            <option value="author">مؤلف</option>
                            <option value="editor">محرر</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select id="filter-status" class="form-select text-capitalize">
                            <option value="">جميع الحالات</option>
                            <option value="active">فعال</option>
                            <option value="inactive">غير فعال</option>
                        </select>
                    </div>
                </div>

                <!-- Table -->
                <div class="dt-layout-table">
                    <table class="datatables-users table border-top dataTable dtr-column" id="DataTables_Table_0"
                           aria-describedby="DataTables_Table_0_info" style="width: 100%;">

                        <!-- Table Head -->
                        <thead>
                            <tr>
                                <th class="control dt-orderable-none dtr-hidden" style="display: none;"></th>
                                <th class="dt-select dt-orderable-none">
                                    <input class="form-check-input" type="checkbox" aria-label="Select all rows">
                                </th>
                                <th>#</th>
                                <th>الاسم</th>
                                <th>الإيميل</th>
                                <th>الدور</th>
                                <th>الحالة</th>
                                <th>تاريخ الإنشاء</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>

                        <!-- Table Body -->
                        <tbody>
                            @forelse($admins as $admin)
                                @php
                                    $statusClass = $admin->is_active ? 'bg-label-success' : 'bg-label-danger';
                                    $roleClass = match($admin->role) {
                                        'admin' => 'bg-label-primary',
                                        'author' => 'bg-label-info',
                                        'editor' => 'bg-label-warning',
                                        default => 'bg-label-secondary'
                                    };
                                    $statusText = $admin->is_active ? 'فعال' : 'غير فعال';
                                @endphp

                                <tr>
                                    <td class="control dtr-hidden" style="display: none;"></td>
                                    <td class="dt-select">
                                        <input class="form-check-input" type="checkbox" aria-label="Select row">
                                    </td>
                                    <td>{{ $admin->id }}</td>
                                    <td>
                                        <div class="d-flex align-items-center order-name text-nowrap">
                                            <div class="avatar-wrapper">
                                                <div class="avatar avatar-sm me-3">
                                                    <span class="avatar-initial rounded-circle bg-label-primary">
                                                        {{ substr($admin->name, 0, 1) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <h6 class="m-0">
                                                    <a href="{{ route('admin.admins.show', $admin) }}"
                                                       class="text-heading">{{ $admin->name }}</a>
                                                </h6>
                                                <small>{{ $admin->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $admin->email }}</td>
                                    <td>
                                        <span class="badge {{ $roleClass }}">{{ $admin->role }}</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $statusClass }}">{{ $statusText }}</span>
                                    </td>
                                    <td>{{ $admin->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <div class="d-flex justify-content-sm-start align-items-sm-center">
                                            <div class="dropdown">
                                                <button class="btn btn-icon dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown">
                                                    <i class="icon-base bx bx-dots-vertical-rounded icon-md"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-end m-0">
                                                    <a href="{{ route('admin.admins.show', $admin) }}"
                                                       class="dropdown-item">
                                                        <i class="bx bx-show me-2"></i>عرض
                                                    </a>
                                                    <a href="{{ route('admin.admins.edit', $admin) }}"
                                                       class="dropdown-item">
                                                        <i class="bx bx-edit me-2"></i>تعديل
                                                    </a>
                                                    <div class="dropdown-divider"></div>
                                                    <form action="{{ route('admin.admins.destroy', $admin) }}"
                                                          method="POST" class="d-inline delete-form">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="bx bx-trash me-2"></i>حذف
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">لا توجد بيانات</td>
                                </tr>
                            @endforelse
                        </tbody>

                        <tfoot></tfoot>
                    </table>
                </div>

                <!-- Footer: Pagination & Info -->
                {{-- <div class="row mx-3 justify-content-between">
                    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto px-3 mt-0">
                        <div class="dt-info" aria-live="polite" id="DataTables_Table_0_info" role="status">
                            عرض {{ $admins->firstItem() }} إلى {{ $admins->lastItem() }} من أصل {{ $admins->total() }} عنصر
                        </div>
                    </div>
                    <div class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto ms-auto px-3 mt-0">
                        <div class="dt-paging">
                            {{ $admins->links('vendor.pagination.bootstrap-5') }}
                        </div>
                    </div>
                </div> --}}

            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

            // تأكد من أن DataTables غير معرفة مسبقاً
        if ($.fn.DataTable.isDataTable('#admins-table')) {
            $('#admins-table').DataTable().destroy();
        }

        // كائن الترجمة العربية لـ DataTables
        var arabicLang = {
            "processing": "جاري التحميل...",
            "lengthMenu": "عرض _MENU_ سجل",
            "zeroRecords": "لم يتم العثور على سجلات",
            "emptyTable": "لا توجد بيانات متاحة في الجدول",
            "info": "عرض _START_ إلى _END_ من أصل _TOTAL_ سجل",
            "infoEmpty": "عرض 0 إلى 0 من أصل 0 سجل",
            "infoFiltered": "(تمت تصفية من أصل _MAX_ سجل)",
            "search": "بحث:",
            "loadingRecords": "جاري التحميل...",
            "paginate": {
                "first": "الأول",
                "previous": "السابق",
                "next": "التالي",
                "last": "الأخير"
            },
            "aria": {
                "sortAscending": ": ترتيب تصاعدي",
                "sortDescending": ": ترتيب تنازلي"
            }
        };

        // Initialize DataTable
        var table = $('#DataTables_Table_0').DataTable({
            responsive: true,
            dom: 'rtip',
            language: arabicLang,
            columnDefs: [
                { orderable: false, targets: [0, 1, 8] },
                { searchable: false, targets: [0, 1, 6, 7, 8] }
            ],
            order: [[2, 'desc']],
            pageLength: 10
        });

        // Search input
        $('#dt-search-0').on('keyup', function() {
            table.search(this.value).draw();
        });

        // Length selector
        $('#dt-length-0').on('change', function() {
            table.page.len(parseInt(this.value)).draw();
        });

        // Filter by role
        $('#filter-role').on('change', function() {
            table.column(5).search(this.value).draw();
        });

        // Filter by status
        $('#filter-status').on('change', function() {
            var searchValue = '';
            if (this.value === 'active') {
                searchValue = 'فعال';
            } else if (this.value === 'inactive') {
                searchValue = 'غير فعال';
            }
            table.column(6).search(searchValue).draw();
        });

        // Select all checkbox
        $('.dt-select input[type="checkbox"]:first').on('change', function() {
            var isChecked = $(this).prop('checked');
            $('.dt-select input[type="checkbox"]').prop('checked', isChecked);
        });

        // Delete confirmation
        $('.delete-form').on('submit', function(e) {
            e.preventDefault();
            var form = this;

            Swal.fire({
                title: 'هل أنت متأكد؟',
                text: "لن تتمكن من التراجع عن هذا الإجراء!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'نعم، احذفه!',
                cancelButtonText: 'إلغاء'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush

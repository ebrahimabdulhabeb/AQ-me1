@extends('layouts.admin.app')

@section('title', 'الأصناف')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-datatable">
                <div id="categoriesTable_wrapper" class="dt-container dt-bootstrap5 dt-empty-footer">
                    <!-- Header مع البحث والأزرار -->
                    <div class="row m-3 my-0 justify-content-between">
                        <div
                            class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto px-3 mt-0">
                            <div class="dt-search mb-0 mb-md-6">
                                <input type="search" class="form-control ms-0" id="categoriesSearch"
                                    placeholder="بحث الأصناف" aria-controls="categoriesTable">
                            </div>
                        </div>
                        <div
                            class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto ms-auto px-3 column-gap-2 mt-0 mb-md-0 mb-4">
                            <div class="dt-buttons btn-group flex-wrap">
                                <a href="{{ route('admin.categories.create') }}" class="btn add-new btn-primary">
                                    <i class="icon-base bx bx-plus icon-sm me-0 me-sm-2"></i>
                                    <span class="d-none d-sm-inline-block">إضافة صنف</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- الجدول -->
                    <div class="justify-content-between dt-layout-table border-top">
                        <div
                            class="d-md-flex justify-content-between align-items-center col-12 dt-layout-full col-md table-responsive">
                            <table class="datatables-categories table dataTable dtr-column" id="categoriesTable"
                                style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>الاسم</th>
                                        <th>الوصف</th>
                                        <th>الحالة</th>
                                        <th>تاريخ الإنشاء</th>
                                        <th class="text-lg-center">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categories as $category)
                                        <tr>
                                            <td>
                                                <span class="text-heading text-wrap fw-medium">{{ $category->name }}</span>
                                            </td>
                                            <td>
                                                <span class="text-truncate mb-0 d-none d-sm-block">
                                                    <small>{{ Str::limit($category->description, 50) }}</small>
                                                </span>
                                            </td>
                                            <td>
                                                @if($category->is_active)
                                                    <span class="badge bg-success">فعال</span>
                                                @else
                                                    <span class="badge bg-danger">غير فعال</span>
                                                @endif
                                            </td>
                                            <td>{{ $category->created_at->format('Y-m-d') }}</td>
                                            <td>
                                                <div class="d-flex align-items-sm-center justify-content-sm-center">
                                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                                        class="btn btn-icon">
                                                        <i class="icon-base bx bx-edit icon-md"></i>
                                                    </a>
                                                    <form action="{{ route('admin.categories.destroy', $category) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-icon text-danger"
                                                            onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                                            <i class="icon-base bx bx-trash icon-md"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- التذييل مع الترقيم -->
                    <div class="row mx-3 justify-content-between">
                        <div
                            class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto ms-auto px-3 column-gap-2 mt-0 mb-md-0 mb-4">
                            <div class="dt-paging">
                                {{ $categories->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @if(session('success'))
        <script>
            toastr.success('{{ session('success') }}');
        </script>
    @endif
@endsection
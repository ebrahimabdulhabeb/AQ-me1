@extends('layouts.admin.app')

@section('title', 'المنتجات')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card">
        <div class="card-datatable">
            <div id="productsTable_wrapper" class="dt-container dt-bootstrap5 dt-empty-footer">
                <!-- Header مع البحث والأزرار -->
                <div class="row m-3 my-0 justify-content-between">
                    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto px-3 mt-0">
                        <div class="dt-search mb-0 mb-md-6">
                            <input type="search" class="form-control ms-0" id="productsSearch" placeholder="بحث المنتجات" aria-controls="productsTable">
                        </div>
                    </div>
                    <div class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto ms-auto px-3 column-gap-2 mt-0 mb-md-0 mb-4">
                        <div class="dt-length">
                            <select name="productsTable_length" aria-controls="productsTable" class="form-select" id="productsLength">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                        <div class="dt-buttons btn-group flex-wrap">
                            <a href="{{ route('admin.products.create') }}" class="btn add-new btn-primary">
                                <i class="icon-base bx bx-plus icon-sm me-0 me-sm-2"></i>
                                <span class="d-none d-sm-inline-block">إضافة منتج</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- الجدول -->
                <div class="justify-content-between dt-layout-table border-top">
                    <div class="d-md-flex justify-content-between align-items-center col-12 dt-layout-full col-md table-responsive">
                        <table class="datatables-products table dataTable dtr-column" id="productsTable" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th class="dt-select dt-orderable-none">
                                        <input class="form-check-input" type="checkbox" aria-label="حدد جميع الصفوف">
                                    </th>
                                    <th class="dt-orderable-asc dt-orderable-desc" aria-label="المنتج: فعّل للفرز" tabindex="0">
                                        المنتج
                                    </th>
                                    <th class="dt-orderable-asc dt-orderable-desc dt-type-numeric" aria-label="الفئة: فعّل للفرز" tabindex="0">
                                        الفئة
                                    </th>
                                    <th class="dt-orderable-asc dt-orderable-desc dt-type-numeric" aria-label="السعر: فعّل للفرز" tabindex="0">
                                        السعر
                                    </th>
                                    <th class="dt-orderable-asc dt-orderable-desc" aria-label="الحالة: فعّل للفرز" tabindex="0">
                                        الحالة
                                    </th>
                                    <th class="dt-orderable-asc dt-orderable-desc" aria-label="التاريخ: فعّل للفرز" tabindex="0">
                                        تاريخ الإنشاء
                                    </th>
                                    <th class="text-lg-center dt-orderable-none" aria-label="الإجراءات">
                                        الإجراءات
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                <tr>
                                    <td class="dt-select">
                                        <input aria-label="حدد الصف" class="form-check-input" type="checkbox">
                                    </td>
                                    <td class="sorting_1">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-wrapper me-3 rounded-2 bg-label-secondary">
                                                <div class="avatar">
                                                    @if($product->image)
                                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="rounded">
                                                    @else
                                                        <img src="{{ asset('assets/img/default-product.png') }}" alt="منتج افتراضي" class="rounded">
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column justify-content-center">
                                                <span class="text-heading text-wrap fw-medium">
                                                    {{ $product->name }}
                                                </span>
                                                <span class="text-truncate mb-0 d-none d-sm-block">
                                                    <small>{{ Str::limit($product->description, 50) }}</small>
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="dt-type-numeric">
                                        <div class="text-sm-end">
                                            {{ $product->category?->name ?? 'بدون فئة' }}
                                        </div>
                                    </td>
                                    <td class="dt-type-numeric">
                                        <div class="text-sm-end">
                                            {{ number_format($product->price, 2) }} د.ك
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-sm-end">
                                            @if($product->is_active)
                                                <span class="badge bg-success">فعال</span>
                                            @else
                                                <span class="badge bg-danger">غير فعال</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-sm-end">
                                            {{ $product->created_at->format('Y-m-d') }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-sm-center justify-content-sm-center">
                                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-icon">
                                                <i class="icon-base bx bx-edit icon-md"></i>
                                            </a>
                                            <button class="btn btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="icon-base bx bx-dots-vertical-rounded icon-md"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end m-0">
                                                <a href="{{ route('admin.products.show', $product) }}" class="dropdown-item">
                                                    عرض التفاصيل
                                                </a>
                                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                                        حذف
                                                    </button>
                                                </form>
                                            </div>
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
                    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto px-3 mt-0">
                        <div class="dt-info" aria-live="polite" id="productsTable_info" role="status">
                            عرض النتائج من {{ $products->firstItem() }} إلى {{ $products->lastItem() }} من أصل {{ $products->total() }} نتيجة
                        </div>
                    </div>
                    <div class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto ms-auto px-3 column-gap-2 mt-0 mb-md-0 mb-4">
                        <div class="dt-paging">
                            {{-- {{ $products->links('vendor.pagination.bootstrap-5') }} --}}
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

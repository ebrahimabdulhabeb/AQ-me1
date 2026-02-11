@extends('layouts.admin.app')

@section('title', 'إنشاء منتج')

@section('content')
    {{-- {{ Breadcrumbs::render('admin.products.create') }} --}}

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">الاسم</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">الفئة</label>
                    <select name="category_id" class="form-select" required>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">الوصف</label>
                    <textarea name="description" class="form-control">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">السعر</label>
                    <input type="text" name="price" value="{{ old('price') }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">صور المنتج</label>
                    <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" checked>
                    <label class="form-check-label" for="is_active">مفعل</label>
                </div>

                <button class="btn btn-success">حفظ</button>
            </form>
        </div>
    </div>
@endsection

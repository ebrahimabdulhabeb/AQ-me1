@extends('layouts.admin.app')

@section('title', 'تعديل منتج')

@section('content')
    {{-- {{ Breadcrumbs::render('admin.products.edit', $product) }} --}}

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">الاسم</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">الفئة</label>
                    <select name="category_id" class="form-select" required>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $cat->id === $product->category_id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">الوصف</label>
                    <textarea name="description" class="form-control">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">السعر</label>
                    <input type="text" name="price" value="{{ old('price', $product->price) }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">إضافة صور جديدة</label>
                    <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                </div>

                @if ($product->images->count())
                    <div class="mb-3">
                        <label class="form-label">الصور الحالية</label>
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach ($product->images as $img)
                                <div class="card p-1" style="width:120px">
                                    <img src="{{ asset('storage/' . $img->path) }}" class="img-fluid" />
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ $product->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">مفعل</label>
                </div>

                <button class="btn btn-success">حفظ</button>
            </form>
        </div>
    </div>
@endsection

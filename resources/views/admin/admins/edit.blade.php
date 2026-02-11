@extends('layouts.admin.app')

@section('title', 'تعديل أدمن')

@section('content')
    {{ Breadcrumbs::render('admin.admins.edit', $admin) }}

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.admins.update', $admin) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">الاسم</label>
                    <input type="text" name="name" value="{{ old('name', $admin->name) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">الإيميل</label>
                    <input type="email" name="email" value="{{ old('email', $admin->email) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">كلمة المرور (اتركه فارغاً إن لم ترغب بتغييره)</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">تأكيد كلمة المرور</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">الدور</label>
                    <select name="role" class="form-select" required>
                        <option value="admin" {{ $admin->role === 'admin' ? 'selected' : '' }}>admin</option>
                        <option value="super_admin" {{ $admin->role === 'super_admin' ? 'selected' : '' }}>super_admin</option>
                    </select>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ $admin->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">مفعل</label>
                </div>

                <button class="btn btn-success">تحديث</button>
            </form>
        </div>
    </div>
@endsection

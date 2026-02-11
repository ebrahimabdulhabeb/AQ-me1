@extends('layouts.admin.app')

@section('title', 'لوحة التحكم')

@section('content')
{{ Breadcrumbs::render('admin.dashboard') }}
{{-- <x-breadcrumbs /> --}}
<h1>صفحة لوحة التحكم</h1>
@endsection

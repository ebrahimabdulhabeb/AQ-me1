<?php

// Note: Laravel will automatically resolve `Breadcrumbs::` without
// this import. This is nice for IDE syntax and refactoring.
use Diglactic\Breadcrumbs\Breadcrumbs;

// This import is also not required, and you could replace `BreadcrumbTrail $trail`
// with `new \Diglactic\Breadcrumbs\Generator`
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// لوحة التحكم
Breadcrumbs::for('admin.dashboard', function (BreadcrumbTrail $trail) {
    $trail->push('لوحة التحكم', route('admin.dashboard'));
});

// صفحة تسجيل الدخول
Breadcrumbs::for('admin.login', function (BreadcrumbTrail $trail) {
    $trail->push('تسجيل الدخول', route('admin.login'));
});

// إدارة المشرفين
// لوحة التحكم > المشرفين
Breadcrumbs::for('admin.admins.index', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push('إدارة المشرفين', route('admin.admins.index'));
});

// لوحة التحكم > المشرفين > إضافة مشرف
Breadcrumbs::for('admin.admins.create', function (BreadcrumbTrail $trail) {
    $trail->parent('admin.admins.index');
    $trail->push('إضافة مشرف جديد', route('admin.admins.create'));
});

// لوحة التحكم > المشرفين > تعديل مشرف
Breadcrumbs::for('admin.admins.edit', function (BreadcrumbTrail $trail, $admin) {
    $trail->parent('admin.admins.index');
    $trail->push('تعديل المشرف: ' . $admin->name, route('admin.admins.edit', $admin));
});

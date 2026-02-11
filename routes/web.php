<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\MenuController;

Route::get('/', [MenuController::class, 'index'])->name('home');

    require_once __DIR__ . '/admin.php';

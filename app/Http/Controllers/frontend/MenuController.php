<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;

class MenuController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->with(['products' => function ($q) {
                $q->active()->with('images');
            }])
            ->orderBy('name')
            ->get();

        return view('frontend.welcome', compact('categories'));
    }
}

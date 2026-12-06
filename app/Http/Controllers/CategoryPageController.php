<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryPageController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')
            ->with(['products' => fn($q) => $q->whereNotNull('image')->limit(1)])
            ->orderBy('category_name')
            ->get();

        return view('categories.index', compact('categories'));
    }
}

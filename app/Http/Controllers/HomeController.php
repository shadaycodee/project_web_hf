<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::with(['products' => function ($q) {
            $q->orderBy('sort_order');
        }])->get();

        $featuredProducts = Product::where('is_featured', true)
            ->orderBy('sort_order')
            ->get();

        return view('home', compact('categories', 'featuredProducts'));
    }
}
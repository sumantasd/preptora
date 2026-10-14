<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\HomepageSlide;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $slides = HomepageSlide::where('is_active', true)
            ->orderBy('slide_order')
            ->take(3)
            ->get();

        $categories = ProductCategory::where('is_active', true)
            ->withCount(['products as products_count' => function ($q) {
                $q->publiclyVisible();
            }])
            ->orderBy('display_order')
            ->get();

        $featuredProducts = Product::publiclyVisible()
            ->where('is_featured', true)
            ->with(['category', 'highlightSpecifications'])
            ->orderBy('display_order')
            ->get();

        $latestPosts = BlogPost::where('is_published', true)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $allProducts = Product::publiclyVisible()
            ->orderBy('display_order')
            ->get();

        return view('frontend.home', compact('slides', 'categories', 'featuredProducts', 'latestPosts', 'allProducts'));
    }

    public function about(): View
    {
        $categories = ProductCategory::where('is_active', true)->get();
        return view('frontend.about', compact('categories'));
    }
}

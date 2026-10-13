<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\CustomerEnquiry;
use App\Models\DealerApplication;
use App\Models\HomepageSlide;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ServiceRequest;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'products_count' => Product::count(),
            'categories_count' => ProductCategory::count(),
            'slides_count' => HomepageSlide::count(),
            'blogs_count' => BlogPost::count(),
            'enquiries_count' => CustomerEnquiry::count(),
            'enquiries_new' => CustomerEnquiry::where('status', 'new')->count(),
            'dealer_apps_count' => DealerApplication::count(),
            'dealer_apps_new' => DealerApplication::where('status', 'new')->count(),
            'service_reqs_count' => ServiceRequest::count(),
            'service_reqs_new' => ServiceRequest::where('status', 'new')->count(),
        ];

        $recentEnquiries = CustomerEnquiry::orderByDesc('created_at')->take(5)->get();
        $recentDealerApps = DealerApplication::orderByDesc('created_at')->take(5)->get();
        $recentServiceReqs = ServiceRequest::orderByDesc('created_at')->take(5)->get();
        $featuredProducts = Product::where('is_featured', true)->with('category')->take(4)->get();

        return view('admin.dashboard', compact('stats', 'recentEnquiries', 'recentDealerApps', 'recentServiceReqs', 'featuredProducts'));
    }
}

<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DealerApplicationController as AdminDealerController;
use App\Http\Controllers\Admin\EnquiryController as AdminEnquiryController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\ServiceRequestController as AdminServiceController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SlideController as AdminSlideController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DealerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SupportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Frontend Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');

// Products & Categories
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/kitchen-chimney', fn() => app(ProductController::class)->category('kitchen-chimney', request()))->name('products.chimney');
Route::get('/products/ro-water-purifier', fn() => app(ProductController::class)->category('ro-water-purifier', request()))->name('products.ro');
Route::get('/products/{category_slug}', [ProductController::class, 'category'])->name('products.category');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/compare', [ProductController::class, 'compare'])->name('products.compare');

// Dealer Expansion
Route::get('/dealer-enquiry', [DealerController::class, 'index'])->name('dealer.index');
Route::post('/dealer-enquiry', [DealerController::class, 'store'])->name('dealer.store');

// Support & Service
Route::get('/support', [SupportController::class, 'index'])->name('support.index');
Route::get('/support/service-request', [SupportController::class, 'serviceRequest'])->name('support.service-request');
Route::post('/support/service-request', [SupportController::class, 'storeServiceRequest'])->name('support.service-request.store');
Route::get('/support/warranty', [SupportController::class, 'warranty'])->name('support.warranty');
Route::get('/support/spare-parts', [SupportController::class, 'spareParts'])->name('support.spare-parts');
Route::get('/support/brochures', [SupportController::class, 'brochures'])->name('support.brochures');
Route::get('/faqs', [SupportController::class, 'faqs'])->name('faqs.index');

// Blog & Buying Guides
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Contact, Enquiries & Newsletter
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::post('/enquiry', [ContactController::class, 'submitQuickEnquiry'])->name('enquiry.submit');
Route::post('/enquiry/submit', [ContactController::class, 'submitQuickEnquiry'])->name('enquiry.quick.submit');
Route::post('/newsletter', [ContactController::class, 'newsletter'])->name('newsletter.subscribe');

// Legal & Policy Pages
Route::get('/privacy-policy', [SupportController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/terms-conditions', [SupportController::class, 'termsConditions'])->name('terms-conditions');
Route::get('/return-policy', [SupportController::class, 'returnPolicy'])->name('return-policy');

// SEO
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});

/*
|--------------------------------------------------------------------------
| Protected Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['web', 'admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Products
    Route::resource('products', AdminProductController::class, ['as' => 'admin']);
    Route::patch('/products/{product}/toggle-featured', [AdminProductController::class, 'toggleFeatured'])->name('admin.products.toggle-featured');
    Route::patch('/products/{product}/toggle-status', [AdminProductController::class, 'toggleStatus'])->name('admin.products.toggle-status');

    // Categories
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('/categories/{category}/edit', [AdminCategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('admin.categories.update');

    // Slides
    Route::get('/slides', [AdminSlideController::class, 'index'])->name('admin.slides.index');
    Route::get('/slides/{slide}/edit', [AdminSlideController::class, 'edit'])->name('admin.slides.edit');
    Route::put('/slides/{slide}', [AdminSlideController::class, 'update'])->name('admin.slides.update');
    Route::patch('/slides/{slide}/toggle-status', [AdminSlideController::class, 'toggleStatus'])->name('admin.slides.toggle-status');

    // Enquiries
    Route::get('/enquiries', [AdminEnquiryController::class, 'index'])->name('admin.enquiries.index');
    Route::get('/enquiries/{enquiry}', [AdminEnquiryController::class, 'show'])->name('admin.enquiries.show');
    Route::patch('/enquiries/{enquiry}/status', [AdminEnquiryController::class, 'updateStatus'])->name('admin.enquiries.update-status');
    Route::delete('/enquiries/{enquiry}', [AdminEnquiryController::class, 'destroy'])->name('admin.enquiries.destroy');

    // Dealer Applications
    Route::get('/dealer-applications', [AdminDealerController::class, 'index'])->name('admin.dealer-applications.index');
    Route::get('/dealer-applications/{application}', [AdminDealerController::class, 'show'])->name('admin.dealer-applications.show');
    Route::patch('/dealer-applications/{application}/status', [AdminDealerController::class, 'updateStatus'])->name('admin.dealer-applications.update-status');
    Route::delete('/dealer-applications/{application}', [AdminDealerController::class, 'destroy'])->name('admin.dealer-applications.destroy');

    // Service Requests
    Route::get('/service-requests', [AdminServiceController::class, 'index'])->name('admin.service-requests.index');
    Route::get('/service-requests/{serviceRequest}', [AdminServiceController::class, 'show'])->name('admin.service-requests.show');
    Route::patch('/service-requests/{serviceRequest}/status', [AdminServiceController::class, 'updateStatus'])->name('admin.service-requests.update-status');
    Route::delete('/service-requests/{serviceRequest}', [AdminServiceController::class, 'destroy'])->name('admin.service-requests.destroy');

    // Blog
    Route::resource('blogs', AdminBlogController::class, ['as' => 'admin']);

    // FAQs
    Route::resource('faqs', AdminFaqController::class, ['as' => 'admin']);

    // Settings
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('admin.settings.index');
    Route::put('/settings', [AdminSettingController::class, 'update'])->name('admin.settings.update');

    // Profile & Security
    Route::get('/profile', [AdminProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('admin.profile.update');
});

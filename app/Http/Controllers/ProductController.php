<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::where('is_active', true)->with(['category', 'highlightSpecifications']);

        // Filter by category
        if ($request->filled('category')) {
            $catSlug = $request->input('category');
            $query->whereHas('category', function ($q) use ($catSlug) {
                $q->where('slug', $catSlug);
            });
        }

        // Search by name or model code
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('model_code', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sort = $request->input('sort', 'featured');
        switch ($sort) {
            case 'price_low':
                $query->orderByRaw('COALESCE(price, 999999) asc');
                break;
            case 'price_high':
                $query->orderByDesc('price');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'featured':
            default:
                $query->orderByDesc('is_featured')->orderBy('display_order');
                break;
        }

        $products = $query->paginate(9)->withQueryString();

        $categories = ProductCategory::where('is_active', true)
            ->withCount(['activeProducts as products_count'])
            ->orderBy('display_order')
            ->get();

        $currentCategory = null;
        if ($request->filled('category')) {
            $currentCategory = $categories->firstWhere('slug', $request->input('category'));
        }

        return view('frontend.products.index', compact('products', 'categories', 'currentCategory', 'sort'));
    }

    public function category(string $categorySlug, Request $request): View
    {
        $category = ProductCategory::where('slug', $categorySlug)
            ->where('is_active', true)
            ->firstOrFail();

        $query = Product::where('category_id', $category->id)
            ->where('is_active', true)
            ->with(['highlightSpecifications', 'specifications']);

        // Search
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('model_code', 'like', "%{$search}%");
            });
        }

        // Size filter (e.g. 60, 75, 90)
        $selectedSizes = (array) $request->input('size', []);
        if (!empty($selectedSizes)) {
            $query->where(function ($q) use ($selectedSizes) {
                foreach ($selectedSizes as $sz) {
                    $q->orWhere('name', 'like', "%{$sz}%")
                      ->orWhereHas('specifications', function ($sq) use ($sz) {
                          $sq->where('spec_key', 'Size')->where('spec_value', 'like', "%{$sz}%");
                      });
                }
            });
        }

        // Price range filter
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        if ($minPrice !== null && $minPrice !== '') {
            $query->where('price', '>=', (float) $minPrice);
        }
        if ($maxPrice !== null && $maxPrice !== '') {
            $query->where('price', '<=', (float) $maxPrice);
        }

        // Feature filters
        $selectedFeatures = (array) $request->input('features', []);
        if (!empty($selectedFeatures)) {
            foreach ($selectedFeatures as $feat) {
                $query->where(function ($q) use ($feat) {
                    $q->where('key_features', 'like', "%{$feat}%")
                      ->orWhere('description', 'like', "%{$feat}%");
                });
            }
        }

        // Sorting
        $sort = $request->input('sort', 'default');
        switch ($sort) {
            case 'price_low':
                $query->orderByRaw('COALESCE(price, 999999) asc');
                break;
            case 'price_high':
                $query->orderByDesc('price');
                break;
            default:
                $query->orderBy('display_order');
                break;
        }

        $products = $query->paginate(9)->withQueryString();

        $allCategories = ProductCategory::where('is_active', true)->get();

        return view('frontend.products.category', compact(
            'category',
            'products',
            'allCategories',
            'sort',
            'selectedSizes',
            'selectedFeatures',
            'minPrice',
            'maxPrice'
        ));
    }

    public function show(string $slug): View
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['category', 'specifications', 'images'])
            ->first();

        if (!$product) {
            $slugMap = [
                'galaxy-90-cm-bldc' => 'preptora-galaxy-90-curve-chimney',
                'galaxy-75-cm-bldc' => 'preptora-galaxy-60-t-shape-chimney',
                'galaxy-60-cm-bldc' => 'preptora-sleek-incline-90-chimney',
                'aqua-pure-pro' => 'preptora-aquapure-10l-ro-water-purifier',
                'aqua-fresh' => 'preptora-hydroclean-copper-ro-water-purifier',
                'aqua-elite' => 'preptora-purelife-undersink-ro-water-purifier',
            ];
            if (isset($slugMap[$slug])) {
                $product = Product::where('slug', $slugMap[$slug])
                    ->where('is_active', true)
                    ->with(['category', 'specifications', 'images'])
                    ->first();
            }
        }

        if (!$product) {
            abort(404);
        }

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->with('category')
            ->take(4)
            ->get();

        return view('frontend.products.show', compact('product', 'relatedProducts'));
    }

    public function compare(Request $request): View
    {
        $productIds = $request->input('items', []);
        if (is_string($productIds)) {
            $productIds = explode(',', $productIds);
        }
        $productIds = array_filter(array_map('intval', (array) $productIds));

        // Available products for dropdown selection
        $allProducts = Product::where('is_active', true)
            ->with('category')
            ->orderBy('display_order')
            ->get();

        // Default to comparing the first 2 or 3 products if none passed
        if (empty($productIds)) {
            $productIds = $allProducts->take(3)->pluck('id')->toArray();
        }

        $selectedProducts = Product::whereIn('id', $productIds)
            ->where('is_active', true)
            ->with(['category', 'specifications'])
            ->get();

        // Collect all distinct specification keys across selected products
        $specKeys = collect();
        foreach ($selectedProducts as $prod) {
            foreach ($prod->specifications as $spec) {
                if (!$specKeys->contains($spec->spec_key)) {
                    $specKeys->push($spec->spec_key);
                }
            }
        }

        return view('frontend.products.compare', compact('selectedProducts', 'allProducts', 'specKeys'));
    }
}

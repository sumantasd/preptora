<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSpecification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('model_code', 'like', "%{$s}%");
            });
        }

        $products = $query->orderBy('display_order')->paginate(15)->withQueryString();
        $categories = ProductCategory::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = ProductCategory::where('is_active', true)->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:product_categories,id',
            'name' => 'required|string|max:190',
            'model_code' => 'required|string|max:80',
            'tagline' => 'nullable|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'mrp' => 'nullable|numeric|min:0',
            'price' => 'nullable|numeric|min:0',
            'badge' => 'nullable|string|max:60',
            'warranty_summary' => 'nullable|string|max:190',
            'display_order' => 'nullable|integer',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:190',
            'meta_description' => 'nullable|string',
            'main_image_file' => 'nullable|image|max:4096',
            'brochure_file_input' => 'nullable|file|mimes:pdf|max:10240',
            'key_features_text' => 'nullable|string',
        ]);

        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $count = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$count}";
            $count++;
        }
        $validated['slug'] = $slug;

        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');
        $validated['display_order'] = $request->input('display_order', 0) ?? 0;

        // Key features parsing (line by line)
        if ($request->filled('key_features_text')) {
            $features = array_filter(array_map('trim', explode("\n", $request->input('key_features_text'))));
            $validated['key_features'] = array_values($features);
        } else {
            $validated['key_features'] = [];
        }

        // Image upload
        if ($request->hasFile('main_image_file')) {
            $file = $request->file('main_image_file');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/products'), $filename);
            $validated['main_image'] = '/uploads/products/' . $filename;
        }

        // Brochure upload
        if ($request->hasFile('brochure_file_input')) {
            $file = $request->file('brochure_file_input');
            $filename = 'brochure_' . time() . '_' . Str::slug($request->model_code) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/brochures'), $filename);
            $validated['brochure_file'] = '/uploads/brochures/' . $filename;
        }

        $product = Product::create($validated);

        // Save specifications if provided
        $this->saveSpecifications($product, $request);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        $categories = ProductCategory::all();
        $product->load(['specifications', 'category']);
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:product_categories,id',
            'name' => 'required|string|max:190',
            'model_code' => 'required|string|max:80',
            'tagline' => 'nullable|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'mrp' => 'nullable|numeric|min:0',
            'price' => 'nullable|numeric|min:0',
            'badge' => 'nullable|string|max:60',
            'warranty_summary' => 'nullable|string|max:190',
            'display_order' => 'nullable|integer',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:190',
            'meta_description' => 'nullable|string',
            'main_image_file' => 'nullable|image|max:4096',
            'brochure_file_input' => 'nullable|file|mimes:pdf|max:10240',
            'key_features_text' => 'nullable|string',
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');
        $validated['display_order'] = $request->input('display_order', 0) ?? 0;

        if ($request->filled('key_features_text')) {
            $features = array_filter(array_map('trim', explode("\n", $request->input('key_features_text'))));
            $validated['key_features'] = array_values($features);
        } else {
            $validated['key_features'] = [];
        }

        if ($request->hasFile('main_image_file')) {
            $file = $request->file('main_image_file');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/products'), $filename);
            $validated['main_image'] = '/uploads/products/' . $filename;
        }

        if ($request->hasFile('brochure_file_input')) {
            $file = $request->file('brochure_file_input');
            $filename = 'brochure_' . time() . '_' . Str::slug($request->model_code) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/brochures'), $filename);
            $validated['brochure_file'] = '/uploads/brochures/' . $filename;
        }

        $product->update($validated);

        // Update specifications
        $this->saveSpecifications($product, $request);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    public function toggleFeatured(Product $product): RedirectResponse
    {
        $product->update(['is_featured' => !$product->is_featured]);
        return back()->with('success', 'Featured status updated.');
    }

    public function toggleStatus(Product $product): RedirectResponse
    {
        $product->update(['is_active' => !$product->is_active]);
        return back()->with('success', 'Active status updated.');
    }

    private function saveSpecifications(Product $product, Request $request): void
    {
        if ($request->has('specs') && is_array($request->specs)) {
            ProductSpecification::where('product_id', $product->id)->delete();
            $order = 1;
            foreach ($request->specs as $spec) {
                if (!empty($spec['key']) && !empty($spec['value'])) {
                    ProductSpecification::create([
                        'product_id' => $product->id,
                        'group_name' => $spec['group'] ?? 'Technical Specifications',
                        'spec_key' => trim($spec['key']),
                        'spec_value' => trim($spec['value']),
                        'is_highlight' => !empty($spec['is_highlight']),
                        'display_order' => $order++,
                    ]);
                }
            }
        }
    }
}

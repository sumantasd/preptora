@extends('layouts.admin')

@section('title', 'Add New Product')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold font-heading text-navy-deep">Create Product</h2>
            <p class="text-xs text-slate-500">Add a new Kitchen Chimney or RO Water Purifier model.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn-dark text-xs py-2 px-3">
            ← Back to Products
        </a>
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <ul class="list-disc pl-4 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-6 text-xs">
        @csrf

        <!-- Basic Info Section -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-sm font-bold uppercase tracking-wider text-navy-deep pb-2 border-b border-slate-100 font-heading">
                Basic Model Information
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Category *</label>
                    <select name="category_id" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Model Code *</label>
                    <input type="text" name="model_code" value="{{ old('model_code') }}" required placeholder="e.g. PRP-CH-GLX90" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. PREPTORA Galaxy 90 Curve Chimney" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Badge / Tag (Optional)</label>
                    <input type="text" name="badge" value="{{ old('badge') }}" placeholder="e.g. Best Seller, Flagship, New Launch" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Tagline</label>
                <input type="text" name="tagline" value="{{ old('tagline') }}" placeholder="e.g. Curved Glass Elegance with Whisper-Quiet Suction" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Short Summary Description</label>
                <textarea name="short_description" rows="2" placeholder="Brief 1-2 sentence summary displayed on catalogue cards..." class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">{{ old('short_description') }}</textarea>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Full Detailed Description</label>
                <textarea name="description" rows="5" placeholder="Complete technical and product description..." class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">{{ old('description') }}</textarea>
            </div>
        </div>

        <!-- Pricing & Commercials -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-sm font-bold uppercase tracking-wider text-navy-deep pb-2 border-b border-slate-100 font-heading">
                Pricing & Warranty
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Offer Price (₹)</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price') }}" placeholder="18490.00" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">M.R.P. (₹)</label>
                    <input type="number" step="0.01" name="mrp" value="{{ old('mrp') }}" placeholder="26990.00" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Display Order</label>
                    <input type="number" name="display_order" value="{{ old('display_order', 0) }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Warranty Summary</label>
                <input type="text" name="warranty_summary" value="{{ old('warranty_summary') }}" placeholder="e.g. 5 Years on Motor, 1 Year Comprehensive" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
            </div>

            <div class="flex items-center gap-6 pt-2">
                <label class="flex items-center gap-2 cursor-pointer font-medium text-slate-700">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded text-gold focus:ring-0">
                    <span>Feature on Homepage Tab</span>
                </label>

                <label class="flex items-center gap-2 cursor-pointer font-medium text-slate-700">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded text-gold focus:ring-0">
                    <span>Publish Immediately (Active)</span>
                </label>
            </div>
        </div>

        <!-- Files & Media Uploads -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-sm font-bold uppercase tracking-wider text-navy-deep pb-2 border-b border-slate-100 font-heading">
                Media & Downloads
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Main Product Photograph</label>
                    <input type="file" name="main_image_file" accept="image/*" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                    <span class="text-[11px] text-slate-400 mt-1 block">Supported: WebP, PNG, JPG (up to 4MB)</span>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Product Brochure (PDF)</label>
                    <input type="file" name="brochure_file_input" accept=".pdf" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                    <span class="text-[11px] text-slate-400 mt-1 block">Upload official brochure (up to 10MB)</span>
                </div>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Key Verified Highlights (One per line)</label>
                <textarea name="key_features_text" rows="4" placeholder="1350 m³/hr High Suction&#10;Wave Motion Gesture & Feather Touch Control&#10;Filterless Thermal Auto-Clean Technology&#10;100% Copper BLDC Inverter Motor" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs font-mono"></textarea>
            </div>
        </div>

        <!-- Technical Specifications Repeater -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <h3 class="text-sm font-bold uppercase tracking-wider text-navy-deep font-heading">
                    Technical Specifications
                </h3>
                <button type="button" id="add-spec-row-btn" class="btn-dark text-xs py-1.5 px-3">
                    + Add Spec Row
                </button>
            </div>

            <p class="text-[11px] text-slate-400">
                Configure model-specific specs (e.g. Size, Suction Capacity, Motor Type, Purification Stages, Storage Capacity).
            </p>

            <div id="specs-container" class="space-y-3">
                <!-- Row 1 -->
                <div class="flex flex-wrap sm:flex-nowrap items-center gap-3 spec-row p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <input type="text" name="specs[0][key]" placeholder="Spec Key (e.g. Suction Capacity)" class="w-full sm:w-1/3 px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs">
                    <input type="text" name="specs[0][value]" placeholder="Spec Value (e.g. 1350 m³/hr)" class="w-full sm:w-1/2 px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs">
                    <label class="flex items-center gap-1.5 text-[11px] text-slate-600 cursor-pointer whitespace-nowrap">
                        <input type="checkbox" name="specs[0][is_highlight]" value="1" class="rounded text-gold">
                        <span>Highlight</span>
                    </label>
                    <button type="button" onclick="this.closest('.spec-row').remove()" class="text-rose-500 hover:text-rose-700 p-1 text-xs font-bold">
                        ✕
                    </button>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-4">
            <a href="{{ route('admin.products.index') }}" class="btn-dark text-xs py-3 px-5">
                Cancel
            </a>
            <button type="submit" class="btn-gold text-xs py-3 px-6">
                Save & Publish Product
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const addBtn = document.getElementById('add-spec-row-btn');
    const container = document.getElementById('specs-container');
    let index = 1;

    addBtn.addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'flex flex-wrap sm:flex-nowrap items-center gap-3 spec-row p-3 rounded-xl bg-slate-50 border border-slate-200';
        row.innerHTML = `
            <input type="text" name="specs[${index}][key]" placeholder="Spec Key" class="w-full sm:w-1/3 px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs">
            <input type="text" name="specs[${index}][value]" placeholder="Spec Value" class="w-full sm:w-1/2 px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs">
            <label class="flex items-center gap-1.5 text-[11px] text-slate-600 cursor-pointer whitespace-nowrap">
                <input type="checkbox" name="specs[${index}][is_highlight]" value="1" class="rounded text-gold">
                <span>Highlight</span>
            </label>
            <button type="button" onclick="this.closest('.spec-row').remove()" class="text-rose-500 hover:text-rose-700 p-1 text-xs font-bold">
                ✕
            </button>
        `;
        container.appendChild(row);
        index++;
    });
});
</script>
@endpush
@endsection

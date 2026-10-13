@extends('layouts.admin')

@section('title', 'Edit Product: ' . $product->model_code)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold font-heading text-navy-deep">Edit Product: {{ $product->name }}</h2>
            <p class="text-xs text-slate-500">Model Code: <span class="font-mono font-bold">{{ $product->model_code }}</span></p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="btn-dark text-xs py-2 px-3">
                👁 View Live
            </a>
            <a href="{{ route('admin.products.index') }}" class="btn-dark text-xs py-2 px-3">
                ← Back
            </a>
        </div>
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

    <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data" class="space-y-6 text-xs">
        @csrf
        @method('PUT')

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
                            <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Model Code *</label>
                    <input type="text" name="model_code" value="{{ old('model_code', $product->model_code) }}" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Badge / Tag (Optional)</label>
                    <input type="text" name="badge" value="{{ old('badge', $product->badge) }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Tagline</label>
                <input type="text" name="tagline" value="{{ old('tagline', $product->tagline) }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Short Summary Description</label>
                <textarea name="short_description" rows="2" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">{{ old('short_description', $product->short_description) }}</textarea>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Full Detailed Description</label>
                <textarea name="description" rows="5" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">{{ old('description', $product->description) }}</textarea>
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
                    <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">M.R.P. (₹)</label>
                    <input type="number" step="0.01" name="mrp" value="{{ old('mrp', $product->mrp) }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Display Order</label>
                    <input type="number" name="display_order" value="{{ old('display_order', $product->display_order) }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Warranty Summary</label>
                <input type="text" name="warranty_summary" value="{{ old('warranty_summary', $product->warranty_summary) }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
            </div>

            <div class="flex items-center gap-6 pt-2">
                <label class="flex items-center gap-2 cursor-pointer font-medium text-slate-700">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="rounded text-gold focus:ring-0">
                    <span>Feature on Homepage Tab</span>
                </label>

                <label class="flex items-center gap-2 cursor-pointer font-medium text-slate-700">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="rounded text-gold focus:ring-0">
                    <span>Active & Published</span>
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
                    <label class="block font-medium text-slate-700 mb-1">Product Photograph</label>
                    @if($product->main_image)
                        <div class="mb-2 flex items-center gap-3">
                            <img src="{{ $product->display_image }}" alt="Current Image" class="w-14 h-14 object-contain bg-slate-50 rounded-lg p-1 border">
                            <span class="text-[11px] text-slate-500">Current file loaded</span>
                        </div>
                    @endif
                    <input type="file" name="main_image_file" accept="image/*" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                    <span class="text-[11px] text-slate-400 mt-1 block">Upload new file to replace (up to 4MB)</span>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Product Brochure (PDF)</label>
                    @if($product->brochure_file)
                        <div class="mb-2">
                            <a href="{{ $product->brochure_file }}" target="_blank" class="text-xs text-gold font-bold underline">Current Brochure PDF</a>
                        </div>
                    @endif
                    <input type="file" name="brochure_file_input" accept=".pdf" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                    <span class="text-[11px] text-slate-400 mt-1 block">Upload new PDF to replace</span>
                </div>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Key Verified Highlights (One per line)</label>
                <textarea name="key_features_text" rows="4" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs font-mono">{{ old('key_features_text', is_array($product->key_features) ? implode("\n", $product->key_features) : '') }}</textarea>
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

            <div id="specs-container" class="space-y-3">
                @forelse($product->specifications as $i => $spec)
                    <div class="flex flex-wrap sm:flex-nowrap items-center gap-3 spec-row p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <input type="text" name="specs[{{ $i }}][key]" value="{{ $spec->spec_key }}" placeholder="Spec Key" class="w-full sm:w-1/3 px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs">
                        <input type="text" name="specs[{{ $i }}][value]" value="{{ $spec->spec_value }}" placeholder="Spec Value" class="w-full sm:w-1/2 px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs">
                        <label class="flex items-center gap-1.5 text-[11px] text-slate-600 cursor-pointer whitespace-nowrap">
                            <input type="checkbox" name="specs[{{ $i }}][is_highlight]" value="1" {{ $spec->is_highlight ? 'checked' : '' }} class="rounded text-gold">
                            <span>Highlight</span>
                        </label>
                        <button type="button" onclick="this.closest('.spec-row').remove()" class="text-rose-500 hover:text-rose-700 p-1 text-xs font-bold">
                            ✕
                        </button>
                    </div>
                @empty
                    <div class="flex flex-wrap sm:flex-nowrap items-center gap-3 spec-row p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <input type="text" name="specs[0][key]" placeholder="Spec Key" class="w-full sm:w-1/3 px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs">
                        <input type="text" name="specs[0][value]" placeholder="Spec Value" class="w-full sm:w-1/2 px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs">
                        <label class="flex items-center gap-1.5 text-[11px] text-slate-600 cursor-pointer whitespace-nowrap">
                            <input type="checkbox" name="specs[0][is_highlight]" value="1" class="rounded text-gold">
                            <span>Highlight</span>
                        </label>
                        <button type="button" onclick="this.closest('.spec-row').remove()" class="text-rose-500 hover:text-rose-700 p-1 text-xs font-bold">
                            ✕
                        </button>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-4">
            <a href="{{ route('admin.products.index') }}" class="btn-dark text-xs py-3 px-5">
                Cancel
            </a>
            <button type="submit" class="btn-gold text-xs py-3 px-6">
                Update & Save Changes
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const addBtn = document.getElementById('add-spec-row-btn');
    const container = document.getElementById('specs-container');
    let index = {{ $product->specifications->count() + 1 }};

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

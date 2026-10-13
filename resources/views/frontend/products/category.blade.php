@extends('layouts.app')

@section('meta_title', $category->meta_title ?? $category->name . ' | PREPTORA Appliances')
@section('meta_description', $category->meta_description ?? $category->description)

@section('content')

<!-- =========================================================================
     CATEGORY HERO BANNER (Matches Reference Image in input_file_1.png)
     Dark & Gold for Kitchen Chimney | Royal Blue & Clean for RO Water Purifier
========================================================================= -->
<section class="{{ $category->slug === 'ro-water-purifier' ? 'bg-[#0A2743]' : 'bg-navy-deep' }} text-white py-14 lg:py-16 relative overflow-hidden border-b border-slate-800">
    <div class="absolute inset-0 z-0 opacity-40">
        <img src="{{ $category->banner_image ?? $category->image }}" alt="{{ $category->name }}" class="w-full h-full object-cover object-center">
    </div>
    <div class="absolute inset-0 {{ $category->slug === 'ro-water-purifier' ? 'bg-gradient-to-r from-[#06182B] via-[#0A2743]/90 to-transparent' : 'bg-gradient-to-r from-navy-deep via-navy-deep/90 to-transparent' }} z-0"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <nav class="flex items-center space-x-2 text-xs text-slate-400 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Home</a>
            <span>/</span>
            <span class="text-gold font-medium">{{ $category->name }}</span>
        </nav>

        <div class="max-w-3xl">
            <span class="text-gold text-xs font-bold uppercase tracking-widest block mb-1">PREPTORA</span>
            <h1 class="text-3xl sm:text-5xl font-black font-heading text-white tracking-tight uppercase mb-2">
                {{ $category->name }}s
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 mb-6">
                {{ $category->tagline }}
            </p>

            <!-- 4 Dynamic Feature Pills Directly Below Title (Matching Reference Screenshot) -->
            <div class="flex flex-wrap items-center gap-2.5">
                @if($category->slug === 'kitchen-chimney')
                    <span class="px-3.5 py-1.5 rounded-full bg-navy-dark/80 border border-slate-700 text-slate-200 text-xs font-semibold backdrop-blur-md">
                        Filterless Technology
                    </span>
                    <span class="px-3.5 py-1.5 rounded-full bg-navy-dark/80 border border-slate-700 text-slate-200 text-xs font-semibold backdrop-blur-md">
                        BLDC Motor
                    </span>
                    <span class="px-3.5 py-1.5 rounded-full bg-navy-dark/80 border border-slate-700 text-slate-200 text-xs font-semibold backdrop-blur-md">
                        Touch & Motion Sensor
                    </span>
                    <span class="px-3.5 py-1.5 rounded-full bg-navy-dark/80 border border-slate-700 text-slate-200 text-xs font-semibold backdrop-blur-md">
                        Low Noise Operation
                    </span>
                @else
                    <span class="px-3.5 py-1.5 rounded-full bg-navy-dark/80 border border-slate-700 text-slate-200 text-xs font-semibold backdrop-blur-md">
                        RO + UV + UF
                    </span>
                    <span class="px-3.5 py-1.5 rounded-full bg-navy-dark/80 border border-slate-700 text-slate-200 text-xs font-semibold backdrop-blur-md">
                        Mineral Rich Water
                    </span>
                    <span class="px-3.5 py-1.5 rounded-full bg-navy-dark/80 border border-slate-700 text-slate-200 text-xs font-semibold backdrop-blur-md">
                        Large Storage
                    </span>
                    <span class="px-3.5 py-1.5 rounded-full bg-navy-dark/80 border border-slate-700 text-slate-200 text-xs font-semibold backdrop-blur-md">
                        Smart LED
                    </span>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     2-COLUMN CATEGORY CATALOGUE WITH SIDEBAR (Matching Reference Image)
========================================================================= -->
<section class="py-12 bg-white px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left Column: Filter Sidebar (Matching input_file_1.png) -->
            <aside class="lg:col-span-3">
                <form id="category-filter-form" method="GET" action="{{ route('products.category', $category->slug) }}" class="space-y-6 bg-slate-50 p-6 rounded-2xl border border-slate-200 sticky top-28">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                        <h3 class="text-sm font-bold font-heading text-navy-deep uppercase tracking-wider">
                            Filter Products
                        </h3>
                        <a href="{{ route('products.category', $category->slug) }}" class="text-[11px] text-slate-500 hover:text-gold font-semibold">
                            Reset
                        </a>
                    </div>

                    @if($category->slug === 'kitchen-chimney')
                        <!-- Size Filter -->
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-navy-deep mb-3">Size</h4>
                            <div class="space-y-2 text-xs">
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="size[]" value="60" {{ in_array('60', (array)request('size')) ? 'checked' : '' }} onchange="this.form.submit()" class="rounded border-slate-300 text-gold focus:ring-gold">
                                    <span class="text-slate-700">60 CM</span>
                                </label>
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="size[]" value="75" {{ in_array('75', (array)request('size')) ? 'checked' : '' }} onchange="this.form.submit()" class="rounded border-slate-300 text-gold focus:ring-gold">
                                    <span class="text-slate-700">75 CM</span>
                                </label>
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="size[]" value="90" {{ in_array('90', (array)request('size')) ? 'checked' : '' }} onchange="this.form.submit()" class="rounded border-slate-300 text-gold focus:ring-gold">
                                    <span class="text-slate-700">90 CM</span>
                                </label>
                            </div>
                        </div>

                        <!-- Price Range Slider -->
                        <div class="pt-4 border-t border-slate-200">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-navy-deep mb-3">Price Range</h4>
                            <div class="text-xs text-slate-600 mb-2 font-mono">
                                ₹14,000 - ₹50,000
                            </div>
                            <input type="range" name="max_price" min="14000" max="60000" step="1000" value="{{ request('max_price', 60000) }}" onchange="this.form.submit()" class="w-full accent-gold cursor-pointer">
                        </div>

                        <!-- Chimney Features Filter -->
                        <div class="pt-4 border-t border-slate-200">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-navy-deep mb-3">Features</h4>
                            <div class="space-y-2 text-xs">
                                @php
                                    $chimneyFeats = [
                                        'Filterless' => 'Filterless Technology',
                                        'BLDC' => 'BLDC Motor',
                                        'Touch' => 'Touch Sensor',
                                        'Motion' => 'Motion Sensor',
                                        'Auto Clean' => 'Auto Clean',
                                        'Low Noise' => 'Low Noise'
                                    ];
                                @endphp
                                @foreach($chimneyFeats as $k => $label)
                                    <label class="flex items-center gap-2.5 cursor-pointer">
                                        <input type="checkbox" name="features[]" value="{{ $k }}" {{ in_array($k, (array)request('features')) ? 'checked' : '' }} onchange="this.form.submit()" class="rounded border-slate-300 text-gold focus:ring-gold">
                                        <span class="text-slate-700">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <!-- RO Purifier Technology Filter -->
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-navy-deep mb-3">Technology</h4>
                            <div class="space-y-2 text-xs">
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="features[]" value="RO" {{ in_array('RO', (array)request('features')) ? 'checked' : '' }} onchange="this.form.submit()" class="rounded border-slate-300 text-gold focus:ring-gold">
                                    <span class="text-slate-700">RO</span>
                                </label>
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="features[]" value="UV" {{ in_array('UV', (array)request('features')) ? 'checked' : '' }} onchange="this.form.submit()" class="rounded border-slate-300 text-gold focus:ring-gold">
                                    <span class="text-slate-700">UV</span>
                                </label>
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="features[]" value="UF" {{ in_array('UF', (array)request('features')) ? 'checked' : '' }} onchange="this.form.submit()" class="rounded border-slate-300 text-gold focus:ring-gold">
                                    <span class="text-slate-700">UF</span>
                                </label>
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="features[]" value="Copper" {{ in_array('Copper', (array)request('features')) ? 'checked' : '' }} onchange="this.form.submit()" class="rounded border-slate-300 text-gold focus:ring-gold">
                                    <span class="text-slate-700">Active Copper</span>
                                </label>
                            </div>
                        </div>

                        <!-- Storage Capacity -->
                        <div class="pt-4 border-t border-slate-200">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-navy-deep mb-3">Storage Capacity</h4>
                            <div class="space-y-2 text-xs">
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="features[]" value="8" {{ in_array('8', (array)request('features')) ? 'checked' : '' }} onchange="this.form.submit()" class="rounded border-slate-300 text-gold focus:ring-gold">
                                    <span class="text-slate-700">8 - 10 Litres</span>
                                </label>
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="features[]" value="10" {{ in_array('10', (array)request('features')) ? 'checked' : '' }} onchange="this.form.submit()" class="rounded border-slate-300 text-gold focus:ring-gold">
                                    <span class="text-slate-700">10 - 12 Litres</span>
                                </label>
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="features[]" value="12" {{ in_array('12', (array)request('features')) ? 'checked' : '' }} onchange="this.form.submit()" class="rounded border-slate-300 text-gold focus:ring-gold">
                                    <span class="text-slate-700">12L+ Large Reservoir</span>
                                </label>
                            </div>
                        </div>

                        <!-- Purifier Features -->
                        <div class="pt-4 border-t border-slate-200">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-navy-deep mb-3">Features</h4>
                            <div class="space-y-2 text-xs">
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="features[]" value="Mineral" {{ in_array('Mineral', (array)request('features')) ? 'checked' : '' }} onchange="this.form.submit()" class="rounded border-slate-300 text-gold focus:ring-gold">
                                    <span class="text-slate-700">Mineral Enrichment</span>
                                </label>
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="features[]" value="LED" {{ in_array('LED', (array)request('features')) ? 'checked' : '' }} onchange="this.form.submit()" class="rounded border-slate-300 text-gold focus:ring-gold">
                                    <span class="text-slate-700">LED Indicator</span>
                                </label>
                            </div>
                        </div>
                    @endif

                    <div class="pt-4">
                        <a href="{{ route('products.category', $category->slug) }}" class="block text-center w-full py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-navy-deep hover:bg-slate-200 transition-colors">
                            Reset Filters
                        </a>
                    </div>
                </form>
            </aside>

            <!-- Right Column: Products Grid & Toolbar -->
            <main class="lg:col-span-9">
                <!-- Top Toolbar: Found Count & Sort Dropdown -->
                <div class="flex items-center justify-between pb-6 mb-6 border-b border-slate-100">
                    <span class="text-xs font-bold text-navy-deep">
                        {{ $products->total() }} Products Found
                    </span>

                    <div class="flex items-center gap-3">
                        <label for="category-sort" class="text-xs text-slate-500 font-medium">Sort by:</label>
                        <select id="category-sort" 
                                onchange="location = this.value;" 
                                class="text-xs px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-navy-deep font-semibold focus:outline-none focus:border-gold">
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'default']) }}" {{ request('sort') == 'default' ? 'selected' : '' }}>Latest</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_low']) }}" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_high']) }}" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        </select>
                    </div>
                </div>

                <!-- Products Grid -->
                @if($products->isEmpty())
                    <div class="bg-slate-50 rounded-3xl p-12 text-center border border-slate-200">
                        <h4 class="text-base font-bold text-navy-deep font-heading mb-1">No products match your filters</h4>
                        <p class="text-xs text-slate-500 mb-6">Try resetting the size or features filter to see all models.</p>
                        <a href="{{ route('products.category', $category->slug) }}" class="inline-block bg-gold text-navy-deep font-bold text-xs uppercase px-6 py-2.5 rounded-full">
                            Reset Filters
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            <div class="product-item-card rounded-2xl border border-slate-200 bg-white hover:border-gold/60 hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden group relative">
                                <!-- Top Badges -->
                                <div class="absolute top-3 inset-x-3 flex items-center justify-between z-10 pointer-events-none">
                                    @if($product->badge)
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-gold text-navy-deep shadow-sm">
                                            {{ $product->badge }}
                                        </span>
                                    @else
                                        <span></span>
                                    @endif

                                    <button type="button" class="w-7 h-7 rounded-full bg-white/90 text-slate-400 hover:text-rose-500 flex items-center justify-center shadow-sm pointer-events-auto transition-colors" title="Wishlist">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                    </button>
                                </div>

                                <!-- Image Box -->
                                <a href="{{ route('products.show', $product->slug) }}" class="block p-6 pt-10 bg-slate-50 flex items-center justify-center h-52 group-hover:bg-slate-100/70 transition-colors">
                                    <img src="{{ $product->main_image }}" 
                                         alt="{{ $product->name }}" 
                                         class="max-h-40 w-auto object-contain transform group-hover:scale-105 transition-transform duration-500">
                                </a>

                                <!-- Card Body -->
                                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                                    <div>
                                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">
                                            {{ $category->name }}
                                        </span>
                                        <h3 class="text-sm font-bold text-navy-deep font-heading line-clamp-1 group-hover:text-gold transition-colors">
                                            <a href="{{ route('products.show', $product->slug) }}">
                                                {{ $product->name }}
                                            </a>
                                        </h3>

                                        <!-- Verified Key Features Bullet List -->
                                        <ul class="mt-3 space-y-1.5 text-xs text-slate-600">
                                            @foreach(array_slice($product->key_features ?? [], 0, 4) as $feat)
                                                <li class="flex items-center gap-2">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-gold flex-shrink-0"></span>
                                                    <span class="truncate">{{ $feat }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    <!-- Price & CTAs -->
                                    <div class="pt-3 border-t border-slate-100">
                                        <div class="mb-3">
                                            @if($product->price)
                                                <span class="text-base font-extrabold text-navy-deep">₹{{ number_format($product->price, 2) }}</span>
                                                @if($product->mrp)
                                                    <span class="text-xs text-slate-400 line-through ml-2">₹{{ number_format($product->mrp, 2) }}</span>
                                                @endif
                                            @else
                                                <span class="text-xs font-bold text-navy-deep uppercase tracking-wider bg-slate-100 px-2.5 py-1 rounded">On Request</span>
                                            @endif
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <a href="{{ route('products.show', $product->slug) }}" 
                                               class="bg-gold hover:bg-gold-light text-navy-deep font-bold text-center text-[11px] uppercase tracking-wider py-2.5 rounded-lg shadow-sm transition-colors flex items-center justify-center gap-1">
                                                <span>View Details</span>
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                            </a>

                                            <button type="button" 
                                                    data-open-enquiry
                                                    data-product-name="{{ $product->name }}"
                                                    data-product-category="{{ $category->name }}"
                                                    class="bg-navy-deep hover:bg-navy-dark text-white font-bold text-center text-[11px] uppercase tracking-wider py-2.5 rounded-lg shadow-sm transition-colors">
                                                Enquire Now
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-10 flex justify-center">
                        {{ $products->links() }}
                    </div>
                @endif
            </main>
        </div>
    </div>
</section>

@endsection

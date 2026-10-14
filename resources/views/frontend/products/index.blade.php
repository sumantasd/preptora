@extends('layouts.app')

@section('meta_title', 'All Products Catalogue | PREPTORA Home Appliances')
@section('meta_description', 'Explore the full PREPTORA range of premium Kitchen Chimneys and RO Water Purifiers. Compare specifications, models, and download brochures.')

@section('content')
<!-- Catalogue Header Banner -->
<section class="bg-navy-deep text-white py-12 lg:py-16 border-b border-navy-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex items-center space-x-2 text-xs text-slate-400 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Home</a>
            <span>/</span>
            <span class="text-gold font-medium">Products Catalogue</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-gold mb-1 block">Full Product Range</span>
                <h1 class="text-3xl sm:text-4xl font-extrabold font-heading text-white tracking-tight">
                    PREPTORA Appliances
                </h1>
                <p class="text-xs sm:text-sm text-slate-300 mt-2 max-w-xl">
                    Discover our collection of intelligent kitchen chimneys and multi-stage water purifiers designed with cutting-edge technology.
                </p>
            </div>

            <!-- Quick Category Pill Filter -->
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('products.index') }}" 
                   class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ !request('category') ? 'bg-gold text-navy-deep' : 'bg-navy-dark text-slate-300 hover:text-gold border border-slate-700' }}">
                    All Appliances ({{ \App\Models\Product::publiclyVisible()->count() }})
                </a>
                @foreach($categories as $cat)
                    @if($cat->slug === 'ro-water-purifier')
                        <a href="{{ route('products.category', $cat->slug) }}" 
                           class="px-4 py-2 rounded-xl text-xs font-bold transition-colors bg-navy-dark text-slate-300 hover:text-gold border border-slate-700 inline-flex items-center gap-1.5">
                            <span>{{ $cat->name }}</span>
                            <span class="text-[9px] uppercase px-1.5 py-0.5 rounded bg-amber-500/20 text-amber-300 font-extrabold">Coming Soon</span>
                        </a>
                    @else
                        <a href="{{ route('products.index', ['category' => $cat->slug]) }}" 
                           class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ request('category') === $cat->slug ? 'bg-gold text-navy-deep' : 'bg-navy-dark text-slate-300 hover:text-gold border border-slate-700' }}">
                            {{ $cat->name }} ({{ $cat->products_count }})
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Catalogue Body -->
<section class="py-12 bg-slate-50 min-h-[600px]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Search & Sort Controls Toolbar -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm mb-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <!-- Search Form -->
            <form method="GET" action="{{ route('products.index') }}" class="w-full md:w-80 relative">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Search by model or feature..." 
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-slate-800">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </form>

            <!-- Sorting & Result Count -->
            <div class="flex items-center justify-between md:justify-end gap-4 w-full md:w-auto text-xs">
                <span class="text-slate-500 font-medium">
                    Showing <strong class="text-slate-800">{{ $products->total() }}</strong> appliances
                </span>

                <form method="GET" action="{{ route('products.index') }}" class="flex items-center gap-2">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    <label for="sort-select" class="text-slate-500 font-medium">Sort by:</label>
                    <select id="sort-select" 
                            name="sort" 
                            onchange="this.form.submit()" 
                            class="py-1.5 px-3 rounded-lg bg-slate-50 border border-slate-200 text-xs font-medium text-slate-700 focus:outline-none focus:border-gold">
                        <option value="featured" {{ $sort === 'featured' ? 'selected' : '' }}>Featured Models</option>
                        <option value="price_low" {{ $sort === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ $sort === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="name_asc" {{ $sort === 'name_asc' ? 'selected' : '' }}>Model Name (A-Z)</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Products Grid -->
        @if($products->isEmpty())
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-sm max-w-lg mx-auto">
                <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <h3 class="text-lg font-bold text-navy-deep font-heading mb-2">No matching appliances found</h3>
                <p class="text-xs text-slate-500 mb-6">
                    Try adjusting your filters or search keywords to find what you are looking for.
                </p>
                <a href="{{ route('products.index') }}" class="btn-dark text-xs px-5 py-2.5">
                    Clear All Filters
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($products as $prod)
                    <div class="preptora-card bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm flex flex-col justify-between">
                        <!-- Visual Container -->
                        <div class="relative bg-slate-50 p-6 flex items-center justify-center min-h-[260px] overflow-hidden group">
                            @if($prod->badge)
                                <span class="absolute top-4 left-4 z-10 px-3 py-1 rounded-full bg-navy-deep text-gold text-[11px] font-bold uppercase tracking-wider shadow-sm">
                                    {{ $prod->badge }}
                                </span>
                            @endif

                            <span class="absolute top-4 right-4 z-10 px-2.5 py-1 rounded-md bg-white/90 border border-slate-200 text-slate-600 text-[11px] font-mono font-semibold">
                                {{ $prod->model_code }}
                            </span>

                            <img src="{{ $prod->display_image }}" 
                                 alt="{{ $prod->name }}" 
                                 class="max-h-52 w-auto object-contain transition-transform duration-500 group-hover:scale-105">
                        </div>

                        <!-- Card Content -->
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="text-[11px] font-bold uppercase tracking-wider text-gold mb-1">
                                    {{ $prod->category->name }}
                                </div>
                                <h2 class="text-lg font-bold text-navy-deep hover:text-gold transition-colors font-heading mb-2">
                                    <a href="{{ route('products.show', $prod->slug) }}">
                                        {{ $prod->name }}
                                    </a>
                                </h2>
                                <p class="text-xs text-slate-500 line-clamp-2 mb-4">
                                    {{ $prod->short_description }}
                                </p>

                                <!-- Highlights -->
                                @if($prod->highlightSpecifications->isNotEmpty())
                                    <div class="space-y-1.5 mb-6 pt-3 border-t border-slate-100">
                                        @foreach($prod->highlightSpecifications->take(3) as $spec)
                                            <div class="flex items-center justify-between text-xs">
                                                <span class="text-slate-500">{{ $spec->spec_key }}:</span>
                                                <span class="font-semibold text-slate-800 text-right">{{ $spec->spec_value }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Footer Actions -->
                            <div class="pt-4 border-t border-slate-100">
                                <div class="flex items-baseline justify-between mb-4">
                                    <div>
                                        @if($prod->price)
                                            <span class="text-xl font-extrabold text-navy-deep">{{ $prod->formatted_price }}</span>
                                            @if($prod->mrp && $prod->mrp > $prod->price)
                                                <span class="text-xs text-slate-400 line-through ml-2">{{ $prod->formatted_mrp }}</span>
                                            @endif
                                        @else
                                            <span class="text-xs font-semibold text-slate-600">Price on Request</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('products.compare', ['items' => $prod->id]) }}" 
                                       class="text-[11px] text-slate-500 hover:text-gold font-medium inline-flex items-center gap-1">
                                        + Compare
                                    </a>
                                </div>

                                <div class="space-y-2">
                                    <a href="{{ route('products.show', $prod->slug) }}" 
                                       class="btn-gold w-full text-center text-xs py-2.5 font-bold uppercase tracking-wider block">
                                        View Details →
                                    </a>
                                    <button type="button" 
                                            data-open-enquiry 
                                            data-enquiry-cat="{{ $prod->category->name }}"
                                            data-enquiry-model="{{ $prod->model_code }}"
                                            data-enquiry-name="{{ $prod->name }}"
                                            class="w-full py-2.5 px-4 rounded-xl bg-navy-deep hover:bg-black text-white font-bold text-xs uppercase tracking-wider transition-colors border border-navy-dark shadow-sm">
                                        Enquire Now
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination Links -->
            <div class="mt-12 flex justify-center">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</section>
@endsection

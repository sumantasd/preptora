@extends('layouts.app')

@section('meta_title', 'Compare Home Appliances | PREPTORA')
@section('meta_description', 'Compare technical specifications, motor power, suction capacity, and purification technologies side-by-side between PREPTORA appliances.')

@section('content')
<!-- Header Banner -->
<section class="bg-navy-deep text-white py-12 border-b border-navy-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center space-x-2 text-xs text-slate-400 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Home</a>
            <span>/</span>
            <a href="{{ route('products.index') }}" class="hover:text-gold transition-colors">Products</a>
            <span>/</span>
            <span class="text-gold font-medium">Compare Models</span>
        </nav>

        <h1 class="text-3xl sm:text-4xl font-extrabold font-heading text-white tracking-tight">
            Appliance Comparison Matrix
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 mt-2 max-w-xl">
            Side-by-side technical evaluation across dimensions, suction levels, filtration stages, and power ratings.
        </p>
    </div>
</section>

<!-- Selector & Comparison Table -->
<section class="py-12 bg-slate-50 min-h-[600px]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Add / Change Products Selector Bar -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm mb-10">
            <h2 class="text-sm font-bold uppercase tracking-wider text-navy-deep mb-3 font-heading">
                Select Appliances to Compare
            </h2>
            <form method="GET" action="{{ route('products.compare') }}" class="flex flex-col sm:flex-row items-center gap-4">
                <select name="items[]" multiple size="4" class="w-full sm:w-2/3 p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-700 focus:outline-none focus:border-gold">
                    @foreach($allProducts as $p)
                        <option value="{{ $p->id }}" {{ $selectedProducts->contains('id', $p->id) ? 'selected' : '' }}>
                            [{{ $p->category->name }}] {{ $p->name }} ({{ $p->model_code }})
                        </option>
                    @endforeach
                </select>

                <div class="flex flex-col gap-2 w-full sm:w-1/3">
                    <button type="submit" class="btn-gold text-xs py-3 text-center justify-center">
                        Update Comparison Table
                    </button>
                    <a href="{{ route('products.compare') }}" class="text-center text-xs text-slate-500 hover:text-navy-deep py-1 font-medium">
                        Reset Selection
                    </a>
                </div>
            </form>
            <p class="text-[11px] text-slate-400 mt-2">Tip: Hold Ctrl (or Cmd on Mac) to select multiple products from the list.</p>
        </div>

        @if($selectedProducts->isEmpty())
            <!-- Empty State (Phase 9 requirement) -->
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-sm max-w-lg mx-auto">
                <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                </div>
                <h3 class="text-lg font-bold text-navy-deep font-heading mb-2">No products selected for comparison</h3>
                <p class="text-xs text-slate-500 mb-6 leading-relaxed">
                    Select 2 or more products above, or click "+ Compare" on any product card in the catalogue to evaluate features side-by-side.
                </p>
                <div class="flex justify-center gap-3">
                    <a href="{{ route('products.chimney') }}" class="btn-dark text-xs py-2 px-4">
                        Compare Chimneys
                    </a>
                    <a href="{{ route('products.ro') }}" class="btn-dark text-xs py-2 px-4">
                        Compare RO Purifiers
                    </a>
                </div>
            </div>
        @else
            <!-- Responsive Comparison Table with Horizontal Scroll -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse min-w-[700px]">
                        <thead>
                            <!-- Product Visual & Basic Info Header Row -->
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="p-5 font-bold uppercase tracking-wider text-slate-500 w-1/4 min-w-[180px] bg-slate-100/70 border-r border-slate-200">
                                    Feature / Spec
                                </th>
                                @foreach($selectedProducts as $prod)
                                    <th class="p-6 text-center w-1/{{ $selectedProducts->count() + 1 }} min-w-[220px] border-r border-slate-200 last:border-r-0">
                                        <div class="h-32 flex items-center justify-center mb-3">
                                            <img src="{{ $prod->display_image }}" alt="{{ $prod->name }}" class="max-h-28 w-auto object-contain">
                                        </div>
                                        <span class="text-[10px] font-mono font-bold text-slate-500 uppercase block mb-1">
                                            {{ $prod->model_code }}
                                        </span>
                                        <h3 class="font-bold text-navy-deep text-sm font-heading mb-2">
                                            <a href="{{ route('products.show', $prod->slug) }}" class="hover:text-gold transition-colors">
                                                {{ $prod->name }}
                                            </a>
                                        </h3>
                                        <div class="text-base font-extrabold text-navy-deep mb-3">
                                            {{ $prod->formatted_price ?? 'Quote on request' }}
                                        </div>
                                        <button type="button" 
                                                data-open-enquiry 
                                                data-enquiry-cat="{{ $prod->category->name }}" 
                                                data-enquiry-model="{{ $prod->model_code }}"
                                                data-enquiry-name="{{ $prod->name }}"
                                                class="btn-gold text-[11px] py-1.5 px-3 w-full justify-center">
                                            Enquire Now
                                        </button>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200">
                            <!-- Category Row -->
                            <tr class="hover:bg-slate-50">
                                <th class="py-3.5 px-5 font-semibold text-slate-700 bg-slate-50 border-r border-slate-200">
                                    Appliance Category
                                </th>
                                @foreach($selectedProducts as $prod)
                                    <td class="py-3.5 px-5 text-center text-slate-700 font-medium border-r border-slate-200 last:border-r-0">
                                        {{ $prod->category->name }}
                                    </td>
                                @endforeach
                            </tr>

                            <!-- Warranty Row -->
                            <tr class="hover:bg-slate-50">
                                <th class="py-3.5 px-5 font-semibold text-slate-700 bg-slate-50 border-r border-slate-200">
                                    Warranty Coverage
                                </th>
                                @foreach($selectedProducts as $prod)
                                    <td class="py-3.5 px-5 text-center text-slate-700 font-medium border-r border-slate-200 last:border-r-0">
                                        {{ $prod->warranty_summary ?? '1 Year Comprehensive' }}
                                    </td>
                                @endforeach
                            </tr>

                            <!-- Dynamic Specs Rows -->
                            @foreach($specKeys as $sKey)
                                <tr class="hover:bg-slate-50">
                                    <th class="py-3.5 px-5 font-semibold text-slate-700 bg-slate-50 border-r border-slate-200">
                                        {{ $sKey }}
                                    </th>
                                    @foreach($selectedProducts as $prod)
                                        @php
                                            $specMatch = $prod->specifications->firstWhere('spec_key', $sKey);
                                        @endphp
                                        <td class="py-3.5 px-5 text-center text-slate-800 font-medium border-r border-slate-200 last:border-r-0">
                                            @if($specMatch)
                                                {{ $specMatch->spec_value }}
                                            @else
                                                <span class="text-slate-400">—</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

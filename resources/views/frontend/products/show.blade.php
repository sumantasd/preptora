@extends('layouts.app')

@section('meta_title', $product->meta_title ?? $product->name . ' (' . $product->model_code . ') | PREPTORA')
@section('meta_description', $product->meta_description ?? $product->short_description)

@section('content')

<!-- =========================================================================
     BREADCRUMBS
========================================================================= -->
<div class="bg-slate-50 border-b border-slate-200 py-3.5 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <nav class="flex items-center space-x-2 text-xs text-slate-500" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Home</a>
            <span>/</span>
            <a href="{{ route('products.category', $product->category->slug) }}" class="hover:text-gold transition-colors">{{ $product->category->name }}</a>
            <span>/</span>
            <span class="text-navy-deep font-bold truncate max-w-xs">{{ $product->name }}</span>
        </nav>
    </div>
</div>

<!-- =========================================================================
     TOP 2-COLUMN SHOWCASE (Matching input_file_1.png)
========================================================================= -->
<section class="py-10 bg-white px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            <!-- Left Column: Gallery + Lifestyle Kitchen Banner (6 cols) -->
            <div class="lg:col-span-6 space-y-4">
                <!-- Main Image Container -->
                <div class="relative bg-slate-50 rounded-3xl border border-slate-200 p-8 flex items-center justify-center min-h-[380px] sm:min-h-[440px] shadow-sm overflow-hidden group">
                    @if($product->badge)
                        <span class="absolute top-5 left-5 z-10 px-3 py-1 rounded-full bg-gold text-navy-deep text-xs font-extrabold uppercase tracking-wider shadow-sm">
                            {{ $product->badge }}
                        </span>
                    @endif

                    <span class="absolute top-5 right-5 z-10 px-3 py-1 rounded-md bg-white border border-slate-200 text-slate-700 text-xs font-mono font-bold">
                        {{ $product->model_code }}
                    </span>

                    <img id="product-main-view-image" 
                         src="{{ $product->main_image }}" 
                         alt="{{ $product->name }}" 
                         class="max-h-[340px] w-auto object-contain transition-all duration-300 transform group-hover:scale-102">
                </div>

                <!-- 4 Thumbnails Row -->
                @if($product->images->isNotEmpty())
                    <div class="grid grid-cols-4 gap-3">
                        @foreach($product->images as $img)
                            <button type="button" 
                                    class="product-thumb-btn rounded-xl bg-slate-50 border-2 {{ $loop->first ? 'border-gold' : 'border-slate-200' }} p-2 flex items-center justify-center h-20 transition-all hover:border-gold"
                                    data-image-target="{{ $img->image_path }}">
                                <img src="{{ $img->image_path }}" alt="Thumbnail" class="max-h-full max-w-full object-contain">
                            </button>
                        @endforeach
                    </div>
                @endif

                <!-- Model-Specific Lifestyle Kitchen Banner -->
                @php
                    $lifestyleMap = [
                        'preptora-galaxy-90-curve-chimney' => '/images/lifestyle/galaxy-bldc-plus-lifestyle.webp',
                        'galaxy-90-75-60-cm-bldc-plus' => '/images/lifestyle/galaxy-bldc-plus-lifestyle.webp',
                        'preptora-galaxy-60-t-shape-chimney' => '/images/lifestyle/galaxy-bldc-lifestyle.webp',
                        'galaxy-90-75-60-cm-bldc' => '/images/lifestyle/galaxy-bldc-lifestyle.webp',
                        'preptora-sleek-incline-90-chimney' => '/images/lifestyle/gold-bldc-lifestyle.webp',
                        'gold-90-75-60-bldc' => '/images/lifestyle/gold-bldc-lifestyle.webp',
                    ];
                    $lifestyleBanner = $lifestyleMap[$product->slug] ?? $product->main_image;
                @endphp
                <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm mt-4 bg-slate-50">
                    <img src="{{ $lifestyleBanner }}"
                         alt="{{ $product->name }} in Modern Modular Kitchen"
                         width="1200"
                         height="600"
                         class="w-full aspect-[2/1] object-cover object-center">
                </div>
            </div>

            <!-- Right Column: Product Title, Price, Size Selector, Bullets, Action Buttons (6 cols) -->
            <div class="lg:col-span-6 space-y-6">
                <div>
                    <span class="text-gold text-xs font-bold uppercase tracking-widest block mb-1">
                        {{ $product->category->name }}
                    </span>
                    <h1 class="text-2xl sm:text-4xl font-black font-heading text-navy-deep uppercase tracking-tight leading-tight">
                        {{ $product->name }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">
                        {{ $product->tagline }}
                    </p>
                </div>

                <!-- Price Display -->
                <div class="pb-4 border-b border-slate-200">
                    @if($product->price)
                        <div class="flex items-baseline gap-3">
                            <span class="text-3xl sm:text-4xl font-black text-navy-deep font-heading">₹{{ number_format($product->price, 2) }}</span>
                            <span class="text-xs text-slate-500 font-medium">(incl. of all taxes)</span>
                        </div>
                        @if($product->mrp)
                            <div class="text-xs text-slate-400 mt-1">
                                MRP: <span class="line-through">₹{{ number_format($product->mrp, 2) }}</span>
                            </div>
                        @endif
                    @else
                        <div class="text-xl font-extrabold text-navy-deep uppercase tracking-wider bg-slate-100 px-4 py-2 rounded-xl inline-block">
                            Price on Request
                        </div>
                    @endif
                </div>

                <!-- Selectable Size Options (Catalogue: 90 / 75 / 60 CM) -->
                @if($product->category->slug === 'kitchen-chimney')
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-navy-deep mb-2.5">
                            Available Sizes
                        </h4>
                        <div class="flex items-center gap-3">
                            <span class="px-4 py-2 rounded-xl text-xs font-bold border-2 border-slate-200 bg-slate-50 text-slate-700">
                                60 CM
                            </span>
                            <span class="px-4 py-2 rounded-xl text-xs font-bold border-2 border-slate-200 bg-slate-50 text-slate-700">
                                75 CM
                            </span>
                            <span class="px-4 py-2 rounded-xl text-xs font-bold border-2 border-gold bg-gold/15 text-navy-deep font-extrabold shadow-sm">
                                90 CM
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-2">Available across all three standard kitchen hood sizes: 90 cm, 75 cm, and 60 cm.</p>
                    </div>
                @endif

                <!-- Key Features List (With Gold Checkmarks) -->
                <div class="space-y-2.5 py-2">
                    @foreach($product->key_features ?? [] as $feat)
                        <div class="flex items-center gap-3 text-xs sm:text-sm text-slate-700 font-medium">
                            <div class="w-5 h-5 rounded-full bg-gold/20 text-gold flex items-center justify-center flex-shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span>{{ $feat }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Action Buttons: ENQUIRE NOW + DOWNLOAD BROCHURE -->
                <div class="pt-4 flex flex-col sm:flex-row items-center gap-4">
                    <button type="button" 
                            data-open-enquiry
                            data-product-name="{{ $product->name }}"
                            data-product-category="{{ $product->category->name }}"
                            class="w-full sm:flex-1 bg-gold hover:bg-gold-light text-navy-deep font-bold text-xs uppercase tracking-wider py-4 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center gap-2">
                        <span>Enquire Now</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>

                    <a href="{{ $product->brochure_file ? asset($product->brochure_file) : route('support.brochures') }}" 
                       target="_blank"
                       download
                       class="w-full sm:flex-1 border-2 border-navy-deep hover:bg-navy-deep hover:text-white text-navy-deep font-bold text-xs uppercase tracking-wider py-3.5 rounded-full transition-colors flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Download Brochure</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- 4-Feature Trust Strip (Matching Reference Image) -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-5 rounded-2xl bg-slate-50 border border-slate-200 mt-12 text-center">
            <div class="flex items-center justify-center gap-2.5">
                <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-xs font-bold text-navy-deep">Free Installation (T&C Apply)</span>
            </div>
            <div class="flex items-center justify-center gap-2.5">
                <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                <span class="text-xs font-bold text-navy-deep">Lifetime Motor Warranty</span>
            </div>
            <div class="flex items-center justify-center gap-2.5">
                <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="text-xs font-bold text-navy-deep">Spare Parts Support</span>
            </div>
            <div class="flex items-center justify-center gap-2.5">
                <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span class="text-xs font-bold text-navy-deep">Pan India Service</span>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     TABBED CONTENT & SPECIFICATIONS TABLE + QUICK ENQUIRY FORM (Split Layout)
========================================================================= -->
<section class="py-14 bg-slate-50 px-4 sm:px-6 lg:px-8 border-t border-slate-200">
    <div class="max-w-7xl mx-auto">
        <!-- Tabs Header Bar -->
        <div class="flex items-center gap-2 sm:gap-4 border-b border-slate-200 pb-px mb-8 overflow-x-auto">
            <button type="button" class="py-3 px-5 text-xs font-bold uppercase tracking-wider text-navy-deep border-b-2 border-gold whitespace-nowrap">
                Overview
            </button>
            <button type="button" class="py-3 px-5 text-xs font-bold uppercase tracking-wider text-slate-500 hover:text-navy-deep whitespace-nowrap">
                Specifications
            </button>
            <button type="button" class="py-3 px-5 text-xs font-bold uppercase tracking-wider text-slate-500 hover:text-navy-deep whitespace-nowrap">
                Features
            </button>
            <button type="button" class="py-3 px-5 text-xs font-bold uppercase tracking-wider text-slate-500 hover:text-navy-deep whitespace-nowrap">
                Installation
            </button>
            <button type="button" class="py-3 px-5 text-xs font-bold uppercase tracking-wider text-slate-500 hover:text-navy-deep whitespace-nowrap">
                Warranty
            </button>
            <button type="button" class="py-3 px-5 text-xs font-bold uppercase tracking-wider text-slate-500 hover:text-navy-deep whitespace-nowrap">
                Brochure
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left (8 cols): Description Narrative + Specs Table -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Description -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-4">
                    <h3 class="text-base font-extrabold text-navy-deep font-heading uppercase">
                        Product Overview
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        {{ $product->description }}
                    </p>

                    <!-- 4 Highlight Icons Strip -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 border-t border-slate-100 text-center">
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                            <span class="text-gold font-bold text-xs block mb-1">Modern Design</span>
                            <span class="text-[11px] text-slate-500">Premium Finish</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                            <span class="text-gold font-bold text-xs block mb-1">Powerful Suction</span>
                            <span class="text-[11px] text-slate-500">High Airflow</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                            <span class="text-gold font-bold text-xs block mb-1">Touch & Motion</span>
                            <span class="text-[11px] text-slate-500">Gesture Control</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                            <span class="text-gold font-bold text-xs block mb-1">Low Noise</span>
                            <span class="text-[11px] text-slate-500">Whisper Quiet</span>
                        </div>
                    </div>
                </div>

                <!-- Technical Specifications Table (Matching Screenshot) -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                    <h3 class="text-base font-extrabold text-navy-deep font-heading uppercase mb-6">
                        Technical Specifications
                    </h3>

                    <div class="divide-y divide-slate-100 text-xs">
                        @foreach($product->specifications as $spec)
                            <div class="py-3 sm:py-3.5 flex items-center justify-between gap-4">
                                <span class="font-bold text-slate-500 w-1/2">{{ $spec->spec_key }}</span>
                                <span class="font-bold text-navy-deep text-right w-1/2">{{ $spec->spec_value }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right (4 cols): Quick Enquiry Lead Form + Need Assistance Box -->
            <div class="lg:col-span-4 space-y-6 sticky top-28">
                <!-- Quick Enquiry Form -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xl p-6 sm:p-7">
                    <h3 class="text-sm font-extrabold text-navy-deep font-heading uppercase tracking-wide mb-1">
                        Quick Enquiry
                    </h3>
                    <p class="text-[11px] text-slate-500 mb-4">Request pricing, home trial or installation support.</p>

                    <form action="{{ route('enquiry.submit') }}" method="POST" class="space-y-3">
                        @csrf
                        <input type="hidden" name="product_name" value="{{ $product->name }}">
                        <input type="hidden" name="product_category" value="{{ $product->category->name }}">
                        <input type="hidden" name="product_model" value="{{ $product->model_code }}">

                        <div>
                            <input type="text" 
                                   name="name" 
                                   required 
                                   placeholder="Your Name" 
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-gold bg-slate-50">
                        </div>

                        <div>
                            <input type="tel" 
                                   name="mobile" 
                                   required 
                                   pattern="[6-9][0-9]{9}" 
                                   placeholder="Mobile Number" 
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-gold bg-slate-50">
                        </div>

                        <div>
                            <input type="text" 
                                   name="city" 
                                   placeholder="City / Pincode" 
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-gold bg-slate-50">
                        </div>

                        <div>
                            <textarea name="message" 
                                      rows="3" 
                                      placeholder="Message (Optional)" 
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-gold bg-slate-50 resize-none"></textarea>
                        </div>

                        <button type="submit" 
                                class="w-full bg-gold hover:bg-gold-light text-navy-deep font-bold text-xs uppercase tracking-wider py-3 rounded-full shadow-md transition-colors flex items-center justify-center gap-2">
                            <span>Send Enquiry</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </form>
                </div>

                <!-- Need Assistance Card with WhatsApp -->
                @php $waNum = \App\Models\WebsiteSetting::get('contact_whatsapp', '917001542993'); @endphp
                <div class="bg-navy-deep text-white rounded-3xl p-6 border border-slate-800 shadow-lg space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-gold">Need Assistance?</h4>
                    <p class="text-xs text-slate-300">Speak directly with a PREPTORA product specialist.</p>
                    <div class="space-y-2 pt-1 text-xs">
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\WebsiteSetting::get('contact_phone', '+917001542993')) }}" class="flex items-center gap-2 text-white font-bold hover:text-gold transition-colors">
                            <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>{{ \App\Models\WebsiteSetting::get('contact_phone', '+91 70015 42993') }}</span>
                        </a>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $waNum) }}?text=Hello%20PREPTORA,%20I%20am%20enquiring%20about%20{{ urlencode($product->name) }}" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs px-4 py-2 rounded-full transition-colors w-full justify-center shadow-md">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                            <span>Chat on WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     RELATED PRODUCTS (Matching input_file_1.png)
========================================================================= -->
@if($relatedProducts->isNotEmpty())
    <section class="py-14 bg-white px-4 sm:px-6 lg:px-8 border-t border-slate-200">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-xl sm:text-2xl font-extrabold text-navy-deep font-heading uppercase mb-8">
                Related Products
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $rel)
                    <div class="rounded-2xl border border-slate-200 bg-white hover:border-gold/60 hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden group">
                        <a href="{{ route('products.show', $rel->slug) }}" class="block p-5 bg-slate-50 flex items-center justify-center h-48 group-hover:bg-slate-100/70 transition-colors">
                            <img src="{{ $rel->main_image }}" 
                                 alt="{{ $rel->name }}" 
                                 class="max-h-36 w-auto object-contain transform group-hover:scale-105 transition-transform duration-500">
                        </a>

                        <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">
                                    {{ $rel->category->name }}
                                </span>
                                <h3 class="text-xs font-bold text-navy-deep font-heading line-clamp-1 group-hover:text-gold transition-colors">
                                    <a href="{{ route('products.show', $rel->slug) }}">
                                        {{ $rel->name }}
                                    </a>
                                </h3>
                            </div>

                            <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-xs font-bold text-navy-deep">
                                    {{ $rel->price ? '₹' . number_format($rel->price, 2) : 'On Request' }}
                                </span>
                                <a href="{{ route('products.show', $rel->slug) }}" class="text-[11px] font-bold text-gold hover:underline">
                                    View Details →
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

@endsection

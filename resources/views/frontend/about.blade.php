@extends('layouts.app')

@section('meta_title', 'About PREPTORA | Smart Living. Pure Living.')
@section('meta_description', 'Learn about PREPTORA — engineering next-generation kitchen chimneys and RO water purifiers designed specifically for Indian cooking and water realities.')

@section('content')

<!-- =========================================================================
     ABOUT HERO BANNER (Matches input_file_1.png)
========================================================================= -->
<section class="bg-navy-deep text-white py-14 lg:py-20 relative overflow-hidden border-b border-slate-800">
    <div class="absolute inset-0 z-0 opacity-30">
        <img src="/images/slides/hero-galaxy-bldc-plus-desktop.webp" alt="About PREPTORA - GALAXY BLDC+ Kitchen Chimney" width="1920" height="850" class="w-full h-full object-cover object-center">
    </div>
    <div class="absolute inset-0 bg-gradient-to-r from-navy-deep via-navy-deep/90 to-transparent z-0"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <nav class="flex items-center space-x-2 text-xs text-slate-400 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Home</a>
            <span>/</span>
            <span class="text-gold font-medium">About Us</span>
        </nav>

        <div class="max-w-2xl">
            <span class="text-gold text-xs font-bold uppercase tracking-widest block mb-2">ABOUT PREPTORA</span>
            <h1 class="text-3xl sm:text-5xl font-black font-heading text-white tracking-tight uppercase mb-3">
                Smart Living. Pure Living.
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                We combine architectural elegance with raw mechanical endurance to build the cleanest, healthiest homes.
            </p>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 1: COMPLETE HOME SOLUTIONS
========================================================================= -->
<section class="py-16 bg-white px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-5">
                <span class="text-xs font-bold uppercase tracking-widest text-gold block">Complete Home Solutions</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-navy-deep font-heading tracking-tight leading-tight">
                    Appliances Built for the Realities of Indian Homes
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Generic international appliance designs frequently struggle in Indian culinary environments. Deep tadkas, mustard oil vapors, turmeric splatters, and heavy frying overload standard wire mesh filters within weeks.
                </p>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Similarly, municipal and borewell water across Indian cities carries fluctuating TDS levels, dissolved salts, and trace impurities that demand adaptive multi-stage filtration rather than one-size-fits-all purifiers.
                </p>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    At PREPTORA, our engineering team designs products with 100% copper BLDC brushless motors, high-suction centrifugal fans, thermal heating coils, and remineralizing RO membranes engineered specifically for these distinct challenges.
                </p>
            </div>

            <div class="rounded-3xl overflow-hidden shadow-xl border border-slate-200">
                <img src="/images/lifestyle/modern-indian-homes-preptora.webp"
                     alt="PREPTORA GALAXY BLDC Kitchen Chimney in Modern Indian Home"
                     width="1280"
                     height="800"
                     class="w-full h-80 lg:h-96 object-cover object-center">
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 2: 3 VALUE CARDS (VISION, MISSION, VALUES)
========================================================================= -->
<section class="py-14 bg-slate-50 border-y border-slate-200 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Vision -->
            <div class="bg-white p-7 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-gold/15 text-gold flex items-center justify-center font-bold text-sm mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-navy-deep font-heading uppercase mb-2">Our Vision</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        To become India's most trusted home appliance brand by delivering uncompromised purity of air and water in every household.
                    </p>
                </div>
            </div>

            <!-- Mission -->
            <div class="bg-white p-7 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-gold/15 text-gold flex items-center justify-center font-bold text-sm mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-navy-deep font-heading uppercase mb-2">Our Mission</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        To manufacture high-performance, energy-efficient kitchen chimneys and RO purifiers combining innovative technologies with enduring aesthetic appeal.
                    </p>
                </div>
            </div>

            <!-- Values -->
            <div class="bg-white p-7 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-gold/15 text-gold flex items-center justify-center font-bold text-sm mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-navy-deep font-heading uppercase mb-2">Our Values</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Precision engineering, absolute transparency in technical specifications, durable build materials, and prompt after-sales support.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 3: OUR JOURNEY (HORIZONTAL TIMELINE MATCHING SCREENSHOT)
========================================================================= -->
<section class="py-16 bg-white px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-deep font-heading uppercase">
                Our Journey
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Growth through engineering excellence and customer trust.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-6 text-center relative">
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 relative group">
                <span class="text-xl sm:text-2xl font-black text-gold font-heading block mb-1">2018</span>
                <h4 class="text-xs font-bold text-navy-deep uppercase mb-1">Foundation</h4>
                <p class="text-[11px] text-slate-500">Established brand vision & R&D lab</p>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 relative group">
                <span class="text-xl sm:text-2xl font-black text-gold font-heading block mb-1">2020</span>
                <h4 class="text-xs font-bold text-navy-deep uppercase mb-1">Product Innovation</h4>
                <p class="text-[11px] text-slate-500">First filterless BLDC series launch</p>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 relative group">
                <span class="text-xl sm:text-2xl font-black text-gold font-heading block mb-1">2022</span>
                <h4 class="text-xs font-bold text-navy-deep uppercase mb-1">Expanding Reach</h4>
                <p class="text-[11px] text-slate-500">National RO purification line rollout</p>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 relative group">
                <span class="text-xl sm:text-2xl font-black text-gold font-heading block mb-1">2024</span>
                <h4 class="text-xs font-bold text-navy-deep uppercase mb-1">Smart Integration</h4>
                <p class="text-[11px] text-slate-500">Gesture sensor & digital indicators</p>
            </div>

            <div class="col-span-2 md:col-span-1 p-4 rounded-2xl bg-navy-deep text-white border border-slate-800 shadow-md">
                <span class="text-xl sm:text-2xl font-black text-gold font-heading block mb-1">2026</span>
                <h4 class="text-xs font-bold text-white uppercase mb-1">Growing Together</h4>
                <p class="text-[11px] text-slate-300">50+ Dealer Network, 1000+ Customers</p>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 4: WHY CHOOSE PREPTORA (5 FEATURE CARDS)
========================================================================= -->
<section class="py-14 bg-slate-50 border-t border-slate-200 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-deep font-heading uppercase">
                Why Choose PREPTORA
            </h2>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-5 text-center">
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-sm">
                <span class="w-10 h-10 rounded-full bg-gold/10 text-gold flex items-center justify-center mx-auto mb-3 font-bold">01</span>
                <h4 class="text-xs font-bold text-navy-deep uppercase">Modern Design</h4>
                <p class="text-[11px] text-slate-500 mt-1">Sleek aesthetics</p>
            </div>
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-sm">
                <span class="w-10 h-10 rounded-full bg-gold/10 text-gold flex items-center justify-center mx-auto mb-3 font-bold">02</span>
                <h4 class="text-xs font-bold text-navy-deep uppercase">Advanced Tech</h4>
                <p class="text-[11px] text-slate-500 mt-1">BLDC & Multi-stage</p>
            </div>
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-sm">
                <span class="w-10 h-10 rounded-full bg-gold/10 text-gold flex items-center justify-center mx-auto mb-3 font-bold">03</span>
                <h4 class="text-xs font-bold text-navy-deep uppercase">Quality Assurance</h4>
                <p class="text-[11px] text-slate-500 mt-1">Rigorous testing</p>
            </div>
            <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-sm">
                <span class="w-10 h-10 rounded-full bg-gold/10 text-gold flex items-center justify-center mx-auto mb-3 font-bold">04</span>
                <h4 class="text-xs font-bold text-navy-deep uppercase">Customer Support</h4>
                <p class="text-[11px] text-slate-500 mt-1">
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\WebsiteSetting::get('contact_phone', '+917001542993')) }}" class="hover:text-gold font-semibold text-navy-deep">
                        {{ \App\Models\WebsiteSetting::get('contact_phone', '+91 70015 42993') }}
                    </a>
                </p>
            </div>
            <div class="col-span-2 sm:col-span-1 p-5 rounded-2xl bg-white border border-slate-200 shadow-sm">
                <span class="w-10 h-10 rounded-full bg-gold/10 text-gold flex items-center justify-center mx-auto mb-3 font-bold">05</span>
                <h4 class="text-xs font-bold text-navy-deep uppercase">Pan India Network</h4>
                <p class="text-[11px] text-slate-500 mt-1">50+ dealer partners</p>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 5: OUR COMMITMENT & CTA
========================================================================= -->
<section class="py-16 bg-navy-deep text-white px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-8">
        <div>
            <span class="text-gold text-xs font-bold uppercase tracking-widest block mb-1">Our Commitment</span>
            <h3 class="text-2xl sm:text-3xl font-extrabold font-heading text-white uppercase">
                Ready to Experience Smart Living?
            </h3>
            <p class="text-xs sm:text-sm text-slate-300 mt-2 max-w-xl">
                Explore our premium collection of filterless kitchen chimneys and multi-stage RO water purifiers.
            </p>
        </div>

        <div class="flex items-center gap-4">
            <a href="{{ route('products.index') }}" 
               class="bg-gold hover:bg-gold-light text-navy-deep font-bold text-xs uppercase px-8 py-3.5 rounded-full shadow-lg transition-all">
                Explore All Products
            </a>
            <a href="{{ route('dealer.index') }}" 
               class="border border-slate-600 hover:border-gold text-white hover:text-gold text-xs font-bold uppercase px-6 py-3.5 rounded-full transition-all">
                Dealer Enquiry
            </a>
        </div>
    </div>
</section>

@endsection

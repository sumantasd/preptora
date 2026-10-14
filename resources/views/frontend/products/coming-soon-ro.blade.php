@extends('layouts.app')

@section('meta_title', 'RO Water Purifier | PREPTORA Smart Living. Pure Living.')
@section('meta_description', 'We’re preparing our next generation of water purification solutions. Stay tuned. Discover PREPTORA pure water solutions.')

@section('content')

<!-- =========================================================================
     BREADCRUMBS
========================================================================= -->
<div class="bg-slate-50 border-b border-slate-200 py-3.5 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <nav class="flex items-center space-x-2 text-xs text-slate-500" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Home</a>
            <span>/</span>
            <a href="{{ route('products.index') }}" class="hover:text-gold transition-colors">Products</a>
            <span>/</span>
            <span class="text-navy-deep font-bold">RO Water Purifier</span>
        </nav>
    </div>
</div>

<!-- =========================================================================
     PREMIUM RO WATER PURIFIER COMING SOON SHOWCASE
     Navy, Royal Blue, White, and Gold Palette Matching PREPTORA Branding
========================================================================= -->
<section class="relative py-16 sm:py-24 lg:py-28 overflow-hidden bg-[#06182B] text-white">
    <!-- Ambient Background Radial Lighting & Water Glow -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#06182B] via-[#023E8A]/30 to-[#06182B] pointer-events-none z-0"></div>
    <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-[#0284C7]/20 blur-3xl pointer-events-none z-0"></div>
    <div class="absolute -bottom-32 -left-32 w-96 h-96 rounded-full bg-[#F5C236]/15 blur-3xl pointer-events-none z-0"></div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <!-- Brand Emblem & Category Badge -->
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 border border-white/20 backdrop-blur-md mb-6 shadow-sm">
            <span class="w-2 h-2 rounded-full bg-[#38BDF8] animate-pulse"></span>
            <span class="text-xs font-black uppercase tracking-[0.25em] text-[#38BDF8] font-mono">
                PREPTORA PURE WATER SOLUTIONS
            </span>
        </div>

        <!-- Required Title -->
        <div class="text-sm sm:text-base font-bold text-gold uppercase tracking-widest font-heading mb-2">
            RO Water Purifier
        </div>

        <!-- Required Main Heading: Coming Soon -->
        <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black font-heading text-white tracking-tight uppercase leading-tight mb-6">
            Coming <span class="text-gradient-gold">Soon</span>
        </h1>

        <div class="w-24 h-1 bg-gradient-gold mx-auto rounded-full mb-6"></div>

        <!-- Required Supporting Text Exactly As Specified -->
        <p class="text-base sm:text-lg lg:text-xl text-slate-200 font-normal leading-relaxed max-w-2xl mx-auto mb-10 drop-shadow-sm">
            We’re preparing our next generation of water purification solutions. Stay tuned.
        </p>

        <!-- Notification & Enquiry Action Strip -->
        <div class="max-w-md mx-auto bg-white/5 border border-white/15 backdrop-blur-md rounded-3xl p-6 sm:p-8 shadow-2xl mb-12">
            <h2 class="text-sm sm:text-base font-extrabold uppercase tracking-wide text-white font-heading mb-2">
                Be the First to Experience Pure Water
            </h2>
            <p class="text-xs text-slate-300 leading-relaxed mb-6">
                Register your enquiry now for priority access, product launch updates, and early dealer booking opportunities.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <button type="button" 
                        data-open-enquiry
                        data-product-category="RO Water Purifier"
                        data-product-name="RO Water Purifier - Launch Notification"
                        class="w-full sm:w-auto bg-gradient-gold hover:bg-gold-light text-navy-deep font-extrabold text-xs sm:text-[13px] tracking-wider uppercase px-7 py-3.5 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5 inline-flex items-center justify-center gap-2">
                    <span>Register Interest</span>
                    <svg class="w-4 h-4 text-navy-deep" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>

                <a href="{{ route('products.chimney') }}" 
                   class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full border border-white/30 bg-black/30 hover:bg-white/10 text-white text-xs sm:text-[13px] font-bold tracking-wider uppercase transition-all duration-300 backdrop-blur-md">
                    <span>Explore Chimneys</span>
                </a>
            </div>
        </div>

        <!-- 4 Anticipated Feature Pillars Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 text-left">
            <div class="p-5 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm hover:border-gold/40 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-sky-500/10 border border-sky-400/30 text-sky-400 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-white font-heading uppercase mb-1">
                    Multi-Stage Purity
                </h3>
                <p class="text-[11px] sm:text-xs text-slate-300 leading-relaxed">
                    Advanced RO, UV, and UF multi-stage filtration engineered for optimal contaminant removal.
                </p>
            </div>

            <div class="p-5 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm hover:border-gold/40 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-sky-500/10 border border-sky-400/30 text-sky-400 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-white font-heading uppercase mb-1">
                    Mineral Enrichment
                </h3>
                <p class="text-[11px] sm:text-xs text-slate-300 leading-relaxed">
                    Post-purification natural mineral infusion ensuring healthy pH and sweet, fresh taste.
                </p>
            </div>

            <div class="p-5 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm hover:border-gold/40 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-gold/10 border border-gold/30 text-gold flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-white font-heading uppercase mb-1">
                    Smart Monitoring
                </h3>
                <p class="text-[11px] sm:text-xs text-slate-300 leading-relaxed">
                    Intelligent status indicators for filter life, purity monitoring, and seamless operation.
                </p>
            </div>

            <div class="p-5 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm hover:border-gold/40 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-gold/10 border border-gold/30 text-gold flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-white font-heading uppercase mb-1">
                    Pan-India Service
                </h3>
                <p class="text-[11px] sm:text-xs text-slate-300 leading-relaxed">
                    Backed by PREPTORA's trained technical network, genuine spare parts, and warranty care.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     DIRECT CONTACT & DEALER STRIP
========================================================================= -->
<section class="py-12 bg-white px-4 sm:px-6 lg:px-8 border-b border-slate-200">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6 p-6 rounded-2xl bg-slate-50 border border-slate-200">
        <div class="space-y-1 text-center md:text-left">
            <h4 class="text-sm font-extrabold text-navy-deep font-heading uppercase">
                Interested in Commercial Supply or Dealership?
            </h4>
            <p class="text-xs text-slate-500">
                Contact our customer support team or submit a dealer inquiry today.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('dealer.index') }}" class="btn-gold text-xs px-5 py-2.5">
                Dealer Expansion
            </a>
            <a href="{{ route('contact.index') }}" class="btn-dark text-xs px-5 py-2.5">
                Contact Support
            </a>
        </div>
    </div>
</section>

@endsection

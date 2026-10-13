@extends('layouts.app')

@section('meta_title', 'Warranty Terms & Policy | PREPTORA Home Appliances')
@section('meta_description', 'Official PREPTORA warranty terms for Kitchen Chimneys and RO Water Purifiers. 5 to 7 years BLDC motor warranty coverage.')

@section('content')
<!-- Header -->
<section class="bg-navy-deep text-white py-16 border-b border-navy-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
        <span class="text-xs font-bold uppercase tracking-widest text-gold mb-2 block">Brand Assurance</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold font-heading text-white tracking-tight mb-4">
            PREPTORA Warranty Policy
        </h1>
        <div class="gold-divider mx-auto my-3"></div>
        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
            Transparent, customer-first protection. Built to guarantee that every component operates at its engineered standard.
        </p>
    </div>
</section>

<!-- Content -->
<section class="py-16 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Chimney Coverage Card -->
        <div class="p-8 rounded-3xl bg-white border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg bg-gold/15 text-gold flex items-center justify-center font-bold text-sm">01</span>
                <h2 class="text-xl font-bold font-heading text-navy-deep">Kitchen Chimney Warranty Coverage</h2>
            </div>
            <p class="text-xs text-slate-600 leading-relaxed">
                PREPTORA Kitchen Chimneys carry a <strong>5 to 7 Year Warranty on the BLDC / Induction Motor</strong> and a <strong>1 Year Comprehensive Warranty</strong> covering printed circuit boards (PCB), gesture sensors, touch modules, and thermal heating elements against manufacturing defects.
            </p>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 space-y-1">
                <div><strong>Motor Coverage:</strong> 5 Years standard, extended to 7 Years on select flagship models.</div>
                <div><strong>Exclusions:</strong> Physical glass breakage due to external impacts, unauthorized third-party tampering, or power surges without adequate surge protection.</div>
            </div>
        </div>

        <!-- RO Water Purifier Coverage Card -->
        <div class="p-8 rounded-3xl bg-white border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center font-bold text-sm">02</span>
                <h2 class="text-xl font-bold font-heading text-navy-deep">RO Water Purifier Warranty Coverage</h2>
            </div>
            <p class="text-xs text-slate-600 leading-relaxed">
                PREPTORA RO Purifiers include a <strong>1 Year Comprehensive Warranty</strong> covering internal booster pumps, solenoid valves (SV), low-pressure switches (LPS), electronic power supplies (SMPS), and UV lamp assemblies.
            </p>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 space-y-1">
                <div><strong>Consumable Components:</strong> Sediment filters, activated carbon cartridges, and RO membranes are consumable elements subject to raw water TDS and sediment load, carrying a 30-day initial installation warranty.</div>
                <div><strong>First Free Service:</strong> Includes complimentary filter inspection within the first 90 days.</div>
            </div>
        </div>

        <!-- Registration CTA -->
        <div class="p-8 rounded-3xl bg-navy-deep text-white border border-gold/30 shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
            <div>
                <h3 class="text-lg font-bold font-heading text-white mb-1">Have a warranty query?</h3>
                <p class="text-xs text-slate-300">Submit a ticket or call our dedicated customer assistance desk.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('support.service-request') }}" class="btn-gold text-xs py-2.5 px-4">
                    Book Service Ticket
                </a>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\WebsiteSetting::get('contact_phone', '+917001542993')) }}" class="btn-dark text-xs py-2.5 px-4 inline-flex items-center gap-1.5 border border-slate-700">
                    <svg class="w-3.5 h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>{{ \App\Models\WebsiteSetting::get('contact_phone', '+91 70015 42993') }}</span>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

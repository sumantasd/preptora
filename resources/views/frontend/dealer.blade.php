@extends('layouts.app')

@section('meta_title', 'Become an Authorized PREPTORA Dealer | Business Expansion')
@section('meta_description', 'Partner with PREPTORA. Expand your retail showroom or distribution business with high-margin premium kitchen chimneys and RO purifiers.')

@section('content')
<!-- Header Banner -->
<section class="relative bg-navy-deep text-white py-16 lg:py-24 border-b border-navy-dark overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="/images/banners/dealer-showroom-preptora.webp" alt="PREPTORA Dealer Showroom" width="1200" height="675" class="w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-gradient-to-r from-navy-deep via-navy-deep/90 to-navy-dark/95"></div>
    </div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
        <span class="inline-block px-3 py-1 rounded-full bg-gold/20 text-gold border border-gold/40 text-xs font-bold uppercase tracking-wider mb-3">
            Channel Expansion
        </span>
        <h1 class="text-3xl sm:text-5xl font-extrabold font-heading text-white tracking-tight mb-4">
            Grow Your Business With PREPTORA
        </h1>
        <div class="gold-divider mx-auto my-3"></div>
        <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
            Join India's forward-thinking premium appliance network. We offer lucrative dealer margins, marketing branding kits, territory exclusivity, and direct technical service support.
        </p>
    </div>
</section>

<!-- Main Form & Benefits Section -->
<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <!-- Left 5 Columns: Partnership Benefits -->
            <div class="lg:col-span-5 space-y-6">
                <div class="p-8 rounded-3xl bg-white border border-slate-200 shadow-sm space-y-6">
                    <h2 class="text-xl font-bold font-heading text-navy-deep">
                        Why Partner with PREPTORA?
                    </h2>

                    <div class="space-y-4 text-xs text-slate-600">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-gold/15 text-gold flex items-center justify-center font-bold flex-shrink-0 mt-0.5">
                                01
                            </div>
                            <div>
                                <h3 class="font-bold text-navy-deep text-sm mb-1">Exceptional Trade Margins</h3>
                                <p>Competitive distributor pricing structures with performance incentives and volume rebates.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-gold/15 text-gold flex items-center justify-center font-bold flex-shrink-0 mt-0.5">
                                02
                            </div>
                            <div>
                                <h3 class="font-bold text-navy-deep text-sm mb-1">Showroom Display Support</h3>
                                <p>Comprehensive backlit modular demo displays, standees, acrylic glow signages, and digital assets.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-gold/15 text-gold flex items-center justify-center font-bold flex-shrink-0 mt-0.5">
                                03
                            </div>
                            <div>
                                <h3 class="font-bold text-navy-deep text-sm mb-1">Zero Service Headaches</h3>
                                <p>All post-sale installation and warranty requests are directly handled by PREPTORA factory technicians.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-gold/15 text-gold flex items-center justify-center font-bold flex-shrink-0 mt-0.5">
                                04
                            </div>
                            <div>
                                <h3 class="font-bold text-navy-deep text-sm mb-1">Protected Territories</h3>
                                <p>Strict territory policy to safeguard your regional market and prevent predatory price cutting.</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 space-y-1">
                        <p class="text-[11px] text-slate-500">
                            Direct Channel Desk: <a href="mailto:{{ \App\Models\WebsiteSetting::get('contact_email', 'preptora@gmail.com') }}" class="text-gold font-semibold underline">{{ \App\Models\WebsiteSetting::get('contact_email', 'preptora@gmail.com') }}</a>
                        </p>
                        <p class="text-[11px] text-slate-500">
                            Partner Helpline: <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\WebsiteSetting::get('contact_phone', '+917001542993')) }}" class="text-navy-deep font-bold hover:text-gold">{{ \App\Models\WebsiteSetting::get('contact_phone', '+91 70015 42993') }}</a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right 7 Columns: Dealer Application Form -->
            <div class="lg:col-span-7">
                <div class="p-8 sm:p-10 rounded-3xl bg-white border border-slate-200 shadow-xl">
                    <h2 class="text-2xl font-bold font-heading text-navy-deep mb-2">
                        Dealer Application Form
                    </h2>
                    <p class="text-xs text-slate-500 mb-8">
                        Please fill out the form below. Our regional sales expansion manager will get in touch within 48 hours.
                    </p>

                    @if ($errors->any())
                        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                            <ul class="list-disc pl-4 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('dealer.store') }}" class="space-y-4 text-xs">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="full_name" class="block font-medium text-slate-700 mb-1">Full Name *</label>
                                <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required placeholder="e.g. Vikram Singhania" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                            </div>
                            <div>
                                <label for="business_name" class="block font-medium text-slate-700 mb-1">Business / Firm Name *</label>
                                <input type="text" id="business_name" name="business_name" value="{{ old('business_name') }}" required placeholder="e.g. Apex Modular Kitchens" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="mobile" class="block font-medium text-slate-700 mb-1">Mobile Number *</label>
                                <input type="tel" id="mobile" name="mobile" value="{{ old('mobile') }}" required pattern="[6-9][0-9]{9}" placeholder="10-digit mobile" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                            </div>
                            <div>
                                <label for="email" class="block font-medium text-slate-700 mb-1">Email Address *</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="vikram@apexhome.in" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="city" class="block font-medium text-slate-700 mb-1">City / District *</label>
                                <input type="text" id="city" name="city" value="{{ old('city') }}" required placeholder="e.g. Jaipur" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                            </div>
                            <div>
                                <label for="state" class="block font-medium text-slate-700 mb-1">State *</label>
                                <input type="text" id="state" name="state" value="{{ old('state') }}" required placeholder="e.g. Rajasthan" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="business_type" class="block font-medium text-slate-700 mb-1">Type of Business *</label>
                                <select id="business_type" name="business_type" required class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                                    <option value="Modular Kitchen Studio" {{ old('business_type') === 'Modular Kitchen Studio' ? 'selected' : '' }}>Modular Kitchen Studio</option>
                                    <option value="Home Appliance Retailer" {{ old('business_type') === 'Home Appliance Retailer' ? 'selected' : '' }}>Home Appliance Retailer</option>
                                    <option value="Hardware & Sanitary Store" {{ old('business_type') === 'Hardware & Sanitary Store' ? 'selected' : '' }}>Hardware & Sanitary Store</option>
                                    <option value="Regional Distributor / Wholesaler" {{ old('business_type') === 'Regional Distributor / Wholesaler' ? 'selected' : '' }}>Regional Distributor / Wholesaler</option>
                                    <option value="Interior Designer / Architect Firm" {{ old('business_type') === 'Interior Designer / Architect Firm' ? 'selected' : '' }}>Interior Designer / Architect Firm</option>
                                </select>
                            </div>
                            <div>
                                <label for="current_brands" class="block font-medium text-slate-700 mb-1">Current Brands Handled (Optional)</label>
                                <input type="text" id="current_brands" name="current_brands" value="{{ old('current_brands') }}" placeholder="e.g. Faber, Hindware, Glen" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block font-medium text-slate-700 mb-1">Tell Us About Your Setup / Showroom *</label>
                            <textarea id="message" name="message" rows="3" placeholder="Number of outlets, showroom size in sq ft, target sales territory..." class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">{{ old('message') }}</textarea>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="btn-gold w-full text-center py-3.5 text-xs">
                                Submit Dealer Application
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

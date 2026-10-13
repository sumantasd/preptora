@extends('layouts.app')

@section('meta_title', 'Contact PREPTORA | Customer Care & Corporate Office')
@section('meta_description', 'Get in touch with PREPTORA. Request product quotes, dealer partnerships, warranty support, or visit our corporate office.')

@section('content')
<!-- Header Banner -->
<section class="bg-navy-deep text-white py-16 lg:py-20 border-b border-navy-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
        <span class="inline-block px-3 py-1 rounded-full bg-gold/20 text-gold border border-gold/40 text-xs font-bold uppercase tracking-wider mb-3">
            Direct Communications
        </span>
        <h1 class="text-3xl sm:text-5xl font-extrabold font-heading text-white tracking-tight mb-4">
            Connect with PREPTORA
        </h1>
        <div class="gold-divider mx-auto my-3"></div>
        <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
            Our corporate advisory, dealer relations, and after-sales customer engineering desks are here to assist you.
        </p>
    </div>
</section>

<!-- Main Contact Section -->
<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <!-- Left 5 Columns: Verified Contact Channels -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Contact Info Card -->
                <div class="p-8 rounded-3xl bg-white border border-slate-200 shadow-sm space-y-6">
                    <h2 class="text-xl font-bold font-heading text-navy-deep">
                        Corporate Headquarters
                    </h2>

                    <div class="space-y-4 text-xs text-slate-600">
                        <!-- Address -->
                        <div class="flex items-start gap-3.5">
                            <div class="w-9 h-9 rounded-xl bg-gold/15 text-gold flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-navy-deep text-xs mb-0.5">Registered Office</h3>
                                <p class="leading-relaxed">{{ \App\Models\WebsiteSetting::get('contact_address', 'Gangnapur, Ranaghat, Nadia, West Bengal – 741238') }}</p>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="flex items-start gap-3.5">
                            <div class="w-9 h-9 rounded-xl bg-gold/15 text-gold flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-navy-deep text-xs mb-0.5">Customer Care Telephone</h3>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\WebsiteSetting::get('contact_phone', '+917001542993')) }}" class="font-bold text-navy-deep hover:text-gold transition-colors">
                                    {{ \App\Models\WebsiteSetting::get('contact_phone', '+91 70015 42993') }}
                                </a>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ \App\Models\WebsiteSetting::get('working_hours', 'Mon - Sat: 9:30 AM - 6:30 PM') }}</p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start gap-3.5">
                            <div class="w-9 h-9 rounded-xl bg-gold/15 text-gold flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-navy-deep text-xs mb-0.5">Email Communications</h3>
                                <a href="mailto:{{ \App\Models\WebsiteSetting::get('contact_email', 'preptora@gmail.com') }}" class="text-gold font-semibold underline block">
                                    {{ \App\Models\WebsiteSetting::get('contact_email', 'preptora@gmail.com') }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Direct Instant Action Buttons -->
                    <div class="pt-4 border-t border-slate-100 flex flex-col gap-2.5">
                        @php $waNum = \App\Models\WebsiteSetting::get('contact_whatsapp', '917001542993'); @endphp
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $waNum) }}?text=Hello%20PREPTORA,%20I%20have%20an%20enquiry" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-colors shadow-sm">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                            Instant WhatsApp Chat
                        </a>

                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\WebsiteSetting::get('contact_phone', '+917001542993')) }}" 
                           class="btn-dark text-xs py-2.5 text-center justify-center">
                            Click to Call Helpline
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right 7 Columns: Validated Enquiry Form -->
            <div class="lg:col-span-7">
                <div class="p-8 sm:p-10 rounded-3xl bg-white border border-slate-200 shadow-xl">
                    <h2 class="text-2xl font-bold font-heading text-navy-deep mb-2">
                        Send Us a Message
                    </h2>
                    <p class="text-xs text-slate-500 mb-8">
                        Whether you need product pricing, dealer referrals, or warranty support, leave your information and we will respond promptly.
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

                    <form method="POST" action="{{ route('contact.store') }}" class="space-y-4 text-xs">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block font-medium text-slate-700 mb-1">Your Full Name *</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. Sunil Mehta" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                            </div>
                            <div>
                                <label for="mobile" class="block font-medium text-slate-700 mb-1">Mobile Number *</label>
                                <input type="tel" id="mobile" name="mobile" value="{{ old('mobile') }}" required pattern="[6-9][0-9]{9}" placeholder="10-digit mobile" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="email" class="block font-medium text-slate-700 mb-1">Email Address (Optional)</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="sunil@example.com" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                            </div>
                            <div>
                                <label for="city" class="block font-medium text-slate-700 mb-1">Your City / Location</label>
                                <input type="text" id="city" name="city" value="{{ old('city') }}" placeholder="e.g. Delhi NCR" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="product_category" class="block font-medium text-slate-700 mb-1">Product Category</label>
                                <select id="product_category" name="product_category" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                                    <option value="Kitchen Chimney">Kitchen Chimney</option>
                                    <option value="RO Water Purifier">RO Water Purifier</option>
                                    <option value="Dealership Enquiry">Dealership Enquiry</option>
                                    <option value="General Question">General Question</option>
                                </select>
                            </div>
                            <div>
                                <label for="product_model" class="block font-medium text-slate-700 mb-1">Specific Model (if known)</label>
                                <input type="text" id="product_model" name="product_model" value="{{ old('product_model') }}" placeholder="e.g. PRP-CH-GLX90" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block font-medium text-slate-700 mb-1">Message / Enquiry Details *</label>
                            <textarea id="message" name="message" rows="4" required placeholder="Tell us what you are looking for..." class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">{{ old('message') }}</textarea>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="btn-gold w-full text-center py-3.5 text-xs">
                                Send Message
                            </button>
                        </div>

                        <p class="text-[11px] text-slate-400 text-center">
                            By submitting this form, you consent to being contacted by verified PREPTORA representatives.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

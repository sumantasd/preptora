@extends('layouts.app')

@section('meta_title', 'Support & Service | PREPTORA Home Appliances')
@section('meta_description', 'PREPTORA customer care hub. Register service tickets, download user manuals and brochures, check warranty coverage, and order genuine spare parts.')

@section('content')

<!-- =========================================================================
     SUPPORT HERO BANNER (Matches input_file_1.png)
========================================================================= -->
<section class="bg-navy-deep text-white py-14 lg:py-16 relative overflow-hidden border-b border-slate-800">
    <div class="absolute inset-0 z-0 opacity-30">
        <img src="/images/banners/service-technician-preptora.webp" alt="PREPTORA Support" width="1200" height="675" class="w-full h-full object-cover object-center">
    </div>
    <div class="absolute inset-0 bg-gradient-to-r from-navy-deep via-navy-deep/90 to-transparent z-0"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <nav class="flex items-center space-x-2 text-xs text-slate-400 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Home</a>
            <span>/</span>
            <span class="text-gold font-medium">Support</span>
        </nav>

        <div class="max-w-2xl mb-8">
            <span class="text-gold text-xs font-bold uppercase tracking-widest block mb-1">EXPERT ASSISTANCE</span>
            <h1 class="text-3xl sm:text-5xl font-black font-heading text-white tracking-tight uppercase mb-2">
                Support & Service
            </h1>
            <p class="text-xs sm:text-sm text-slate-300">
                We are here to help you.
            </p>
        </div>

        <!-- 5 Quick Action Pill Cards in Hero (Matching Reference Screenshot) -->
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('support.warranty') }}" class="px-4 py-2 rounded-full bg-navy-dark/80 hover:bg-gold hover:text-navy-deep border border-slate-700 text-slate-200 text-xs font-bold transition-all backdrop-blur-md">
                Warranty Support
            </a>
            <a href="{{ route('support.service-request') }}" class="px-4 py-2 rounded-full bg-navy-dark/80 hover:bg-gold hover:text-navy-deep border border-slate-700 text-slate-200 text-xs font-bold transition-all backdrop-blur-md">
                Service Request
            </a>
            <a href="{{ route('support.spare-parts') }}" class="px-4 py-2 rounded-full bg-navy-dark/80 hover:bg-gold hover:text-navy-deep border border-slate-700 text-slate-200 text-xs font-bold transition-all backdrop-blur-md">
                Spare Parts
            </a>
            <a href="{{ route('support.brochures') }}" class="px-4 py-2 rounded-full bg-navy-dark/80 hover:bg-gold hover:text-navy-deep border border-slate-700 text-slate-200 text-xs font-bold transition-all backdrop-blur-md">
                Downloads
            </a>
            <a href="{{ route('faqs.index') }}" class="px-4 py-2 rounded-full bg-navy-dark/80 hover:bg-gold hover:text-navy-deep border border-slate-700 text-slate-200 text-xs font-bold transition-all backdrop-blur-md">
                FAQs
            </a>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION: HOW CAN WE HELP YOU? (4 Action Cards)
========================================================================= -->
<section class="py-14 bg-white px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-xl sm:text-2xl font-extrabold text-navy-deep font-heading uppercase mb-8">
            How Can We Help You?
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- 1. Warranty Information -->
            <a href="{{ route('support.warranty') }}" class="p-6 rounded-2xl bg-slate-50 border border-slate-200 hover:border-gold hover:shadow-lg transition-all flex flex-col justify-between group">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-gold/15 text-gold flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-navy-deep font-heading uppercase mb-1">
                        Warranty Information
                    </h3>
                    <p class="text-xs text-slate-500">Check motor and parts warranty guidelines.</p>
                </div>
                <span class="text-xs font-bold text-gold mt-4 block">Learn More →</span>
            </a>

            <!-- 2. Service Request -->
            <a href="{{ route('support.service-request') }}" class="p-6 rounded-2xl bg-slate-50 border border-slate-200 hover:border-gold hover:shadow-lg transition-all flex flex-col justify-between group">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-gold/15 text-gold flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-navy-deep font-heading uppercase mb-1">
                        Service Request
                    </h3>
                    <p class="text-xs text-slate-500">Book installation or repair service online.</p>
                </div>
                <span class="text-xs font-bold text-gold mt-4 block">Book Now →</span>
            </a>

            <!-- 3. Spare Parts Enquiry -->
            <a href="{{ route('support.spare-parts') }}" class="p-6 rounded-2xl bg-slate-50 border border-slate-200 hover:border-gold hover:shadow-lg transition-all flex flex-col justify-between group">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-gold/15 text-gold flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-navy-deep font-heading uppercase mb-1">
                        Spare Parts Enquiry
                    </h3>
                    <p class="text-xs text-slate-500">Find authentic replacement parts & filters.</p>
                </div>
                <span class="text-xs font-bold text-gold mt-4 block">Order Parts →</span>
            </a>

            <!-- 4. Download Brochure -->
            <a href="{{ route('support.brochures') }}" class="p-6 rounded-2xl bg-slate-50 border border-slate-200 hover:border-gold hover:shadow-lg transition-all flex flex-col justify-between group">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-gold/15 text-gold flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-navy-deep font-heading uppercase mb-1">
                        Download Brochure
                    </h3>
                    <p class="text-xs text-slate-500">Access official product specification catalogues.</p>
                </div>
                <span class="text-xs font-bold text-gold mt-4 block">Download PDF →</span>
            </a>
        </div>
    </div>
</section>

<!-- =========================================================================
     SPLIT SECTION: FAQS ACCORDION + NEED MORE HELP? CARD
========================================================================= -->
<section class="py-14 bg-slate-50 border-t border-slate-200 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left (8 cols): Frequently Asked Questions -->
            <div class="lg:col-span-8 bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm">
                <h3 class="text-lg font-extrabold text-navy-deep font-heading uppercase mb-6">
                    Frequently Asked Questions
                </h3>

                <div class="space-y-3" id="faq-accordion-group">
                    <div class="border border-slate-200 rounded-xl overflow-hidden faq-item">
                        <button type="button" class="w-full p-4 text-left font-bold text-xs sm:text-sm text-navy-deep flex items-center justify-between bg-slate-50 hover:bg-slate-100 transition-colors">
                            <span>How do I install my PREPTORA Chimney?</span>
                            <span class="text-gold text-lg font-bold">+</span>
                        </button>
                        <div class="p-4 text-xs text-slate-600 bg-white border-t border-slate-100 leading-relaxed">
                            PREPTORA provides professional doorstep installation through trained service engineers. Once your order arrives or you request service, our team coordinates duct core-drilling, wall mounting, and gesture sensor calibration.
                        </div>
                    </div>

                    <div class="border border-slate-200 rounded-xl overflow-hidden faq-item">
                        <button type="button" class="w-full p-4 text-left font-bold text-xs sm:text-sm text-navy-deep flex items-center justify-between bg-slate-50 hover:bg-slate-100 transition-colors">
                            <span>What is the warranty period?</span>
                            <span class="text-gold text-lg font-bold">+</span>
                        </button>
                        <div class="p-4 text-xs text-slate-600 bg-white border-t border-slate-100 leading-relaxed">
                            All PREPTORA kitchen chimneys come with a Lifetime Warranty on the Brushless BLDC Motor and a 1-Year Comprehensive Product Warranty covering all electrical components.
                        </div>
                    </div>

                    <div class="border border-slate-200 rounded-xl overflow-hidden faq-item">
                        <button type="button" class="w-full p-4 text-left font-bold text-xs sm:text-sm text-navy-deep flex items-center justify-between bg-slate-50 hover:bg-slate-100 transition-colors">
                            <span>How often should I clean the chimney?</span>
                            <span class="text-gold text-lg font-bold">+</span>
                        </button>
                        <div class="p-4 text-xs text-slate-600 bg-white border-t border-slate-100 leading-relaxed">
                            With our advanced Filterless Thermal Auto-Clean technology, simply press the auto-clean button once every 10 to 14 days. Empty the stainless steel oil collector cup every two to three weeks.
                        </div>
                    </div>

                    <div class="border border-slate-200 rounded-xl overflow-hidden faq-item">
                        <button type="button" class="w-full p-4 text-left font-bold text-xs sm:text-sm text-navy-deep flex items-center justify-between bg-slate-50 hover:bg-slate-100 transition-colors">
                            <span>Where can I get spare parts?</span>
                            <span class="text-gold text-lg font-bold">+</span>
                        </button>
                        <div class="p-4 text-xs text-slate-600 bg-white border-t border-slate-100 leading-relaxed">
                            Genuine PREPTORA spare parts, including replacement BLDC motor assemblies, PCB boards, LED spot lamps, and oil collectors, are available through authorized service centers and our online Spare Parts portal.
                        </div>
                    </div>

                    <div class="border border-slate-200 rounded-xl overflow-hidden faq-item">
                        <button type="button" class="w-full p-4 text-left font-bold text-xs sm:text-sm text-navy-deep flex items-center justify-between bg-slate-50 hover:bg-slate-100 transition-colors">
                            <span>Do you provide service outside my city?</span>
                            <span class="text-gold text-lg font-bold">+</span>
                        </button>
                        <div class="p-4 text-xs text-slate-600 bg-white border-t border-slate-100 leading-relaxed">
                            Yes! PREPTORA operates an expanding Pan-India service network covering over 50+ major cities and towns. You can book a service appointment online or call our customer helpline.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right (4 cols): Need More Help? Card (Matching Screenshot) -->
            <div class="lg:col-span-4 bg-navy-deep text-white rounded-3xl p-7 border border-slate-800 shadow-xl space-y-5">
                <div class="flex items-center gap-3">
                    <img src="/images/banners/service-technician-preptora.webp"
                         alt="Support Engineer" 
                         width="1200"
                         height="675"
                         class="w-14 h-14 rounded-full object-cover object-top border-2 border-gold shadow-md">
                    <div>
                        <h4 class="text-sm font-bold text-white font-heading uppercase">Need More Help?</h4>
                        <p class="text-[11px] text-slate-300">Dedicated Service Desk</p>
                    </div>
                </div>

                <div class="space-y-3 pt-2 text-xs">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-gold flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\WebsiteSetting::get('contact_phone', '+917001542993')) }}" class="font-bold text-white hover:text-gold transition-colors">
                            {{ \App\Models\WebsiteSetting::get('contact_phone', '+91 70015 42993') }}
                        </a>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-gold flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:{{ \App\Models\WebsiteSetting::get('contact_email', 'preptora@gmail.com') }}" class="text-slate-300 hover:text-gold transition-colors">
                            {{ \App\Models\WebsiteSetting::get('contact_email', 'preptora@gmail.com') }}
                        </a>
                    </div>
                </div>

                @php $waNum = \App\Models\WebsiteSetting::get('contact_whatsapp', '917001542993'); @endphp
                <div class="pt-3">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $waNum) }}?text=Hello%20PREPTORA,%20I%20need%20support%20for%20my%20appliance" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs uppercase px-5 py-3 rounded-full transition-colors w-full justify-center shadow-md">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        <span>Chat on WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

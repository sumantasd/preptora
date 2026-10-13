<!-- PREPTORA Footer - Luxury Dark Navy (Matching Reference Design) -->
<footer class="bg-navy-deep text-slate-300 border-t border-slate-800 relative z-20">
    <!-- Newsletter Strip -->
    <div class="border-b border-slate-800/80 bg-navy-dark/60 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-4 text-center lg:text-left">
                <div class="w-12 h-12 rounded-xl bg-gold/10 border border-gold/30 flex items-center justify-center text-gold flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <h4 class="text-base font-bold text-white tracking-wide">Stay Updated with PREPTORA</h4>
                    <p class="text-xs text-slate-400 mt-0.5">Get the latest product updates, maintenance tips and exclusive offers.</p>
                </div>
            </div>

            <!-- Email Subscribe Form & Social Media -->
            <div class="flex flex-col sm:flex-row items-center gap-4 w-full lg:w-auto">
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex w-full sm:w-auto">
                    @csrf
                    <div class="flex rounded-full overflow-hidden border border-slate-700 bg-navy-deep focus-within:border-gold w-full sm:w-80 shadow-inner">
                        <input type="email" 
                               name="email" 
                               required 
                               placeholder="Enter your email address" 
                               class="bg-transparent px-4 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none w-full">
                        <button type="submit" 
                                class="bg-gold hover:bg-gold-light text-navy-deep font-bold text-xs uppercase px-5 py-2.5 transition-colors flex items-center gap-1.5 flex-shrink-0">
                            <span>Subscribe</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </form>

                <!-- Social Links -->
                <div class="flex items-center space-x-2.5">
                    @php
                        $fb = \App\Models\WebsiteSetting::get('social_facebook', '#');
                        $ig = \App\Models\WebsiteSetting::get('social_instagram', '#');
                        $yt = \App\Models\WebsiteSetting::get('social_youtube', '#');
                        $li = \App\Models\WebsiteSetting::get('social_linkedin', '#');
                    @endphp
                    <a href="{{ $fb }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-navy-dark flex items-center justify-center text-slate-400 hover:text-gold hover:bg-slate-800 transition-colors" aria-label="Facebook">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
                    </a>
                    <a href="{{ $ig }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-navy-dark flex items-center justify-center text-slate-400 hover:text-gold hover:bg-slate-800 transition-colors" aria-label="Instagram">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="{{ $yt }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-navy-dark flex items-center justify-center text-slate-400 hover:text-gold hover:bg-slate-800 transition-colors" aria-label="YouTube">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                    <a href="{{ $li }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-navy-dark flex items-center justify-center text-slate-400 hover:text-gold hover:bg-slate-800 transition-colors" aria-label="LinkedIn">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.762-2-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Footer 5-Column Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-slate-800">
            <!-- Col 1: Brand -->
            <div class="space-y-4">
                <a href="{{ route('home') }}" class="inline-block" aria-label="PREPTORA Homepage">
                    <img src="/images/brand/preptora-logo-dark.png" alt="PREPTORA - Smart Living. Pure Living." class="h-11 sm:h-12 w-auto object-contain">
                </a>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Your trusted partner for Kitchen Chimneys and RO Water Purifiers. Smart appliances for a cleaner, healthier and better living.
                </p>
                <div class="pt-2">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-navy-dark border border-gold/30 text-[11px] text-gold font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-gold animate-ping"></span>
                        Smart Living • Pure Living
                    </span>
                </div>
            </div>

            <!-- Col 2: Quick Links -->
            <div class="space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-white">
                    Quick Links
                </h3>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('home') }}" class="text-slate-400 hover:text-gold transition-colors">Home</a></li>
                    <li><a href="{{ route('about') }}" class="text-slate-400 hover:text-gold transition-colors">About Us</a></li>
                    <li><a href="{{ route('products.chimney') }}" class="text-slate-400 hover:text-gold transition-colors">Kitchen Chimney</a></li>
                    <li><a href="{{ route('products.ro') }}" class="text-slate-400 hover:text-gold transition-colors">RO Water Purifier</a></li>
                    <li><a href="{{ route('products.compare') }}" class="text-slate-400 hover:text-gold transition-colors">Compare Products</a></li>
                    <li><a href="{{ route('contact.index') }}" class="text-slate-400 hover:text-gold transition-colors">Contact Us</a></li>
                </ul>
            </div>

            <!-- Col 3: Support -->
            <div class="space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-white">
                    Support
                </h3>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('support.warranty') }}" class="text-slate-400 hover:text-gold transition-colors">Warranty</a></li>
                    <li><a href="{{ route('support.service-request') }}" class="text-slate-400 hover:text-gold transition-colors">Service Request</a></li>
                    <li><a href="{{ route('support.spare-parts') }}" class="text-slate-400 hover:text-gold transition-colors">Spare Parts</a></li>
                    <li><a href="{{ route('support.brochures') }}" class="text-slate-400 hover:text-gold transition-colors">Download Brochure</a></li>
                    <li><a href="{{ route('faqs.index') }}" class="text-slate-400 hover:text-gold transition-colors">FAQs</a></li>
                    <li><a href="{{ route('privacy-policy') }}" class="text-slate-400 hover:text-gold transition-colors">Privacy Policy</a></li>
                </ul>
            </div>

            <!-- Col 4: Business -->
            <div class="space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-white">
                    Business
                </h3>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('dealer.index') }}" class="text-slate-400 hover:text-gold transition-colors">Dealer Enquiry</a></li>
                    <li><a href="{{ route('dealer.index') }}" class="text-slate-400 hover:text-gold transition-colors">Distribution Application</a></li>
                    <li><a href="{{ route('terms-conditions') }}" class="text-slate-400 hover:text-gold transition-colors">Terms & Conditions</a></li>
                    <li><a href="{{ route('return-policy') }}" class="text-slate-400 hover:text-gold transition-colors">Return Policy</a></li>
                    <li><a href="{{ route('blog.index') }}" class="text-slate-400 hover:text-gold transition-colors">Blog</a></li>
                </ul>
            </div>

            <!-- Col 5: Contact Info -->
            <div class="space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-white">
                    Contact Info
                </h3>
                <div class="space-y-2 text-xs text-slate-400">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gold flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\WebsiteSetting::get('contact_phone', '+917001542993')) }}" class="hover:text-gold transition-colors text-white font-medium">
                            {{ \App\Models\WebsiteSetting::get('contact_phone', '+91 70015 42993') }}
                        </a>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gold flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:{{ \App\Models\WebsiteSetting::get('contact_email', 'preptora@gmail.com') }}" class="hover:text-gold transition-colors text-slate-300">
                            {{ \App\Models\WebsiteSetting::get('contact_email', 'preptora@gmail.com') }}
                        </a>
                    </div>
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-gold flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span class="text-slate-300 leading-relaxed">{{ \App\Models\WebsiteSetting::get('contact_address', 'Gangnapur, Ranaghat, Nadia, West Bengal – 741238') }}</span>
                    </div>

                    <!-- WhatsApp Button -->
                    @php $waNum = \App\Models\WebsiteSetting::get('contact_whatsapp', '917001542993'); @endphp
                    <div class="pt-2">
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $waNum) }}?text=Hello%20PREPTORA,%20I%20would%20like%20to%20enquire%20about%20your%20appliances" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs px-4 py-2 rounded-full shadow-md transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                            <span>Chat on WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright Bottom Bar -->
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-3">
            <p>© {{ date('Y') }} Preptora. All Rights Reserved.</p>
            <div class="flex items-center gap-4 text-slate-400">
                <span>Designed for Modern Homes</span>
                <span>•</span>
                <span class="text-gold font-medium">Smart Living. Pure Living.</span>
            </div>
        </div>
    </div>
</footer>

<!-- PREPTORA Header - Premium Two-Level Sticky Header Architecture (Reference Match) -->
<header id="preptora-sticky-header" class="sticky top-0 z-50 w-full transition-shadow duration-300">
    <!-- Level 1: Top Utility Bar (Slim Full-Width Deep Navy #06182B) -->
    <div id="preptora-top-utility-bar" class="bg-navy-deep text-slate-200 border-b border-slate-800/90 transition-all duration-300">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-9 sm:h-10 text-[11px] sm:text-xs">
                <!-- Left: Brand Tagline -->
                <div class="flex items-center flex-shrink-0">
                    <span class="font-medium tracking-wide text-slate-200 whitespace-nowrap">Smart Living. Pure Living.</span>
                </div>

                <!-- Right: Utility Links & Social Media Icons -->
                <div class="flex items-center gap-2 sm:gap-3 md:gap-4 font-medium">
                    <!-- Desktop/Tablet Utility Links -->
                    <div class="hidden sm:flex items-center gap-2.5 md:gap-3.5 lg:gap-4">
                        <!-- Warranty Support -->
                        <a href="{{ route('support.warranty') }}" class="inline-flex items-center gap-1.5 hover:text-gold transition-colors text-slate-200 whitespace-nowrap">
                            <svg class="w-3.5 h-3.5 text-gold flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 1.944A11.954 11.954 0 012.166 5C2.056 5.649 2 6.319 2 7c0 5.225 3.34 9.67 8 11.225 4.66-1.555 8-6 8-11.225 0-.68-.056-1.35-.166-2.056A11.954 11.954 0 0110 1.944z" clip-rule="evenodd"/>
                            </svg>
                            <span>Warranty Support</span>
                        </a>

                        <span class="text-slate-600 select-none">|</span>

                        <!-- Dealer Enquiry -->
                        <a href="{{ route('dealer.index') }}" class="inline-flex items-center gap-1.5 hover:text-gold transition-colors text-slate-200 whitespace-nowrap">
                            <svg class="w-3.5 h-3.5 text-gold flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                            </svg>
                            <span>Dealer Enquiry</span>
                        </a>

                        <span class="text-slate-600 select-none">|</span>

                        <!-- Service Request -->
                        <a href="{{ route('support.service-request') }}" class="inline-flex items-center gap-1.5 hover:text-gold transition-colors text-slate-200 whitespace-nowrap">
                            <svg class="w-3.5 h-3.5 text-gold flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
                            </svg>
                            <span>Service Request</span>
                        </a>

                        <span class="text-slate-600 select-none">|</span>

                        <!-- Download Brochure -->
                        <a href="{{ route('support.brochures') }}" class="inline-flex items-center gap-1.5 hover:text-gold transition-colors text-slate-200 whitespace-nowrap">
                            <svg class="w-3.5 h-3.5 text-gold flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z" clip-rule="evenodd"/>
                            </svg>
                            <span>Download Brochure</span>
                        </a>
                    </div>

                    <!-- Mobile compact helpline link (screens < 640px) -->
                    <div class="sm:hidden flex items-center gap-2">
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\WebsiteSetting::get('contact_phone', '+917001542993')) }}" class="text-gold font-semibold flex items-center gap-1 text-[11px] whitespace-nowrap">
                            <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>{{ \App\Models\WebsiteSetting::get('contact_phone', '+91 70015 42993') }}</span>
                        </a>
                    </div>

                    <span class="text-slate-600 select-none">|</span>

                    <!-- Social Media Icons (Reference Match: Circular colored badges) -->
                    @php
                        $fb = \App\Models\WebsiteSetting::get('social_facebook', 'https://facebook.com');
                        $ig = \App\Models\WebsiteSetting::get('social_instagram', 'https://instagram.com');
                        $yt = \App\Models\WebsiteSetting::get('social_youtube', 'https://youtube.com');
                        $li = \App\Models\WebsiteSetting::get('social_linkedin', 'https://linkedin.com');
                    @endphp
                    <div class="flex items-center gap-1.5 flex-shrink-0">
                        <!-- Facebook -->
                        <a href="{{ $fb }}" target="_blank" rel="noopener noreferrer" class="w-5 h-5 rounded-full bg-[#1877F2] text-white flex items-center justify-center hover:opacity-90 transition-opacity flex-shrink-0" aria-label="Facebook">
                            <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <!-- Instagram -->
                        <a href="{{ $ig }}" target="_blank" rel="noopener noreferrer" class="w-5 h-5 rounded-full bg-gradient-to-tr from-[#F58529] via-[#DD2A7B] to-[#8134AF] text-white flex items-center justify-center hover:opacity-90 transition-opacity flex-shrink-0" aria-label="Instagram">
                            <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <!-- YouTube -->
                        <a href="{{ $yt }}" target="_blank" rel="noopener noreferrer" class="w-5 h-5 rounded-full bg-[#FF0000] text-white flex items-center justify-center hover:opacity-90 transition-opacity flex-shrink-0" aria-label="YouTube">
                            <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                        </a>
                        <!-- LinkedIn -->
                        <a href="{{ $li }}" target="_blank" rel="noopener noreferrer" class="w-5 h-5 rounded-full bg-[#0A66C2] text-white flex items-center justify-center hover:opacity-90 transition-opacity flex-shrink-0" aria-label="LinkedIn">
                            <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24"><path d="M4.98 3.5c0 1.381-1.11 2.5-2.48 2.5s-2.48-1.119-2.48-2.5c0-1.38 1.11-2.5 2.48-2.5s2.48 1.12 2.48 2.5zm.02 4.5h-5v16h5v-16zm7.982 0h-4.968v16h4.969v-8.399c0-4.67 6.029-5.052 6.029 0v8.399h4.988v-10.131c0-7.88-8.922-7.593-11.018-3.714v-2.155z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Level 2: Main Navigation Bar (Clean White Background #FFFFFF) -->
    <nav id="preptora-main-nav" class="bg-white/98 backdrop-blur-md border-b border-slate-200/90 transition-all duration-300">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[74px] sm:h-[80px]">
                <!-- Left: Official PREPTORA Full Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center group py-2" aria-label="PREPTORA Homepage">
                        <img src="/images/brand/preptora-logo.png" 
                             alt="PREPTORA - Smart Living. Pure Living." 
                             class="h-10 sm:h-11 xl:h-12 w-auto max-w-[210px] sm:max-w-[260px] object-contain transition-transform duration-300 group-hover:scale-101">
                    </a>
                </div>

                <!-- Center: Desktop Navigation Menu (Single Line, Exact Order from Reference) -->
                <div class="hidden lg:flex items-center gap-4 xl:gap-7 2xl:gap-8 flex-nowrap font-heading" aria-label="Primary Navigation">
                    <!-- 1. HOME -->
                    <a href="{{ route('home') }}" 
                       class="relative py-7 text-xs xl:text-sm font-bold tracking-wider uppercase whitespace-nowrap transition-colors duration-200 {{ request()->routeIs('home') ? 'text-gold' : 'text-navy-deep hover:text-gold' }}">
                        <span>HOME</span>
                        @if(request()->routeIs('home'))
                            <span class="absolute bottom-0 left-0 right-0 h-[3px] bg-gold rounded-t-sm"></span>
                        @endif
                    </a>

                    <!-- 2. ABOUT US -->
                    <a href="{{ route('about') }}" 
                       class="relative py-7 text-xs xl:text-sm font-bold tracking-wider uppercase whitespace-nowrap transition-colors duration-200 {{ request()->routeIs('about') ? 'text-gold' : 'text-navy-deep hover:text-gold' }}">
                        <span>ABOUT US</span>
                        @if(request()->routeIs('about'))
                            <span class="absolute bottom-0 left-0 right-0 h-[3px] bg-gold rounded-t-sm"></span>
                        @endif
                    </a>

                    <!-- 3. PRODUCTS Dropdown (Consolidated: All Products, Kitchen Chimney, RO Water Purifier) -->
                    <div class="relative group py-7">
                        <a href="{{ route('products.index') }}" 
                           class="inline-flex items-center gap-1.5 text-xs xl:text-sm font-bold tracking-wider uppercase whitespace-nowrap transition-colors duration-200 {{ request()->is('products*') || request()->is('product/*') ? 'text-gold' : 'text-navy-deep hover:text-gold' }}"
                           aria-expanded="false"
                           aria-haspopup="true">
                            <span>PRODUCTS</span>
                            <svg class="w-3 h-3 flex-shrink-0 transition-transform duration-200 group-hover:rotate-180 group-focus-within:rotate-180 {{ request()->is('products*') || request()->is('product/*') ? 'text-gold' : 'text-slate-600 group-hover:text-gold' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                            </svg>
                        </a>
                        @if(request()->is('products*') || request()->is('product/*'))
                            <span class="absolute bottom-0 left-0 right-0 h-[3px] bg-gold rounded-t-sm"></span>
                        @endif

                        <!-- Dropdown Box -->
                        <div class="absolute left-0 top-full pt-1 w-56 opacity-0 invisible group-hover:opacity-100 group-hover:visible group-focus-within:opacity-100 group-focus-within:visible transition-all duration-200 z-50 transform origin-top-left pointer-events-none group-hover:pointer-events-auto group-focus-within:pointer-events-auto">
                            <div class="rounded-xl bg-white border border-slate-200 shadow-2xl py-2 overflow-hidden">
                                <a href="{{ route('products.index') }}" class="block px-4 py-2.5 text-xs font-bold text-navy-deep hover:bg-slate-50 hover:text-gold transition-colors {{ request()->routeIs('products.index') ? 'text-gold bg-slate-50/80' : '' }}">
                                    All Products
                                </a>
                                <div class="border-t border-slate-100 my-1"></div>
                                <a href="{{ route('products.chimney') }}" class="block px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-gold transition-colors {{ request()->is('products/kitchen-chimney*') ? 'text-gold bg-slate-50/80 font-bold' : '' }}">
                                    Kitchen Chimney
                                </a>
                                <a href="{{ route('products.ro') }}" class="block px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-gold transition-colors {{ request()->is('products/ro-water-purifier*') ? 'text-gold bg-slate-50/80 font-bold' : '' }}">
                                    RO Water Purifier
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- 4. SUPPORT Dropdown (Warranty Support, Service Request, Spare Parts, Download Brochure, FAQs) -->
                    <div class="relative group py-7">
                        <a href="{{ route('support.index') }}" 
                           class="inline-flex items-center gap-1.5 text-xs xl:text-sm font-bold tracking-wider uppercase whitespace-nowrap transition-colors duration-200 {{ request()->is('support*') || request()->is('faqs*') ? 'text-gold' : 'text-navy-deep hover:text-gold' }}"
                           aria-expanded="false"
                           aria-haspopup="true">
                            <span>SUPPORT</span>
                            <svg class="w-3 h-3 flex-shrink-0 transition-transform duration-200 group-hover:rotate-180 group-focus-within:rotate-180 {{ request()->is('support*') || request()->is('faqs*') ? 'text-gold' : 'text-slate-600 group-hover:text-gold' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                            </svg>
                        </a>
                        @if(request()->is('support*') || request()->is('faqs*'))
                            <span class="absolute bottom-0 left-0 right-0 h-[3px] bg-gold rounded-t-sm"></span>
                        @endif

                        <!-- Dropdown Box -->
                        <div class="absolute left-0 top-full pt-1 w-60 opacity-0 invisible group-hover:opacity-100 group-hover:visible group-focus-within:opacity-100 group-focus-within:visible transition-all duration-200 z-50 transform origin-top-left pointer-events-none group-hover:pointer-events-auto group-focus-within:pointer-events-auto">
                            <div class="rounded-xl bg-white border border-slate-200 shadow-2xl py-2 overflow-hidden">
                                <a href="{{ route('support.warranty') }}" class="block px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-gold transition-colors {{ request()->routeIs('support.warranty') ? 'text-gold bg-slate-50/80 font-bold' : '' }}">
                                    Warranty Support
                                </a>
                                <a href="{{ route('support.service-request') }}" class="block px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-gold transition-colors {{ request()->routeIs('support.service-request') ? 'text-gold bg-slate-50/80 font-bold' : '' }}">
                                    Service Request
                                </a>
                                <a href="{{ route('support.spare-parts') }}" class="block px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-gold transition-colors {{ request()->routeIs('support.spare-parts') ? 'text-gold bg-slate-50/80 font-bold' : '' }}">
                                    Spare Parts Enquiry
                                </a>
                                <a href="{{ route('support.brochures') }}" class="block px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-gold transition-colors {{ request()->routeIs('support.brochures') ? 'text-gold bg-slate-50/80 font-bold' : '' }}">
                                    Download Brochure
                                </a>
                                <div class="border-t border-slate-100 my-1"></div>
                                <a href="{{ route('faqs.index') }}" class="block px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-gold transition-colors {{ request()->routeIs('faqs.index') ? 'text-gold bg-slate-50/80 font-bold' : '' }}">
                                    FAQs
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- 5. DEALER ENQUIRY -->
                    <a href="{{ route('dealer.index') }}" 
                       class="relative py-7 text-xs xl:text-sm font-bold tracking-wider uppercase whitespace-nowrap transition-colors duration-200 {{ request()->routeIs('dealer.index') ? 'text-gold' : 'text-navy-deep hover:text-gold' }}">
                        <span>DEALER ENQUIRY</span>
                        @if(request()->routeIs('dealer.index'))
                            <span class="absolute bottom-0 left-0 right-0 h-[3px] bg-gold rounded-t-sm"></span>
                        @endif
                    </a>

                    <!-- 6. CONTACT -->
                    <a href="{{ route('contact.index') }}" 
                       class="relative py-7 text-xs xl:text-sm font-bold tracking-wider uppercase whitespace-nowrap transition-colors duration-200 {{ request()->routeIs('contact.index') ? 'text-gold' : 'text-navy-deep hover:text-gold' }}">
                        <span>CONTACT</span>
                        @if(request()->routeIs('contact.index'))
                            <span class="absolute bottom-0 left-0 right-0 h-[3px] bg-gold rounded-t-sm"></span>
                        @endif
                    </a>
                </div>

                <!-- Right Action: Divider + Compact Gold "GET ENQUIRY ->" Button -->
                <div class="hidden lg:flex items-center flex-shrink-0">
                    <!-- Subtle vertical separator line from reference image -->
                    <div class="h-7 w-px bg-slate-200 mx-3 xl:mx-4 flex-shrink-0"></div>

                    <!-- GET ENQUIRY Button -->
                    <button type="button" 
                            data-open-enquiry
                            class="inline-flex items-center gap-2 px-5 xl:px-6 py-2.5 xl:py-3 bg-gold hover:bg-gold-light text-navy-deep font-extrabold text-xs xl:text-[13px] tracking-wider uppercase rounded-full shadow-sm hover:shadow-md transition-all duration-200 transform hover:-translate-y-0.5 whitespace-nowrap flex-shrink-0 group">
                        <!-- Chat Bubble Icon with 3 Dots -->
                        <svg class="w-4 h-4 flex-shrink-0 text-navy-deep" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                        <span>GET ENQUIRY</span>
                        <!-- Right Arrow -->
                        <svg class="w-3.5 h-3.5 flex-shrink-0 text-navy-deep transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </button>
                </div>

                <!-- Mobile Header Actions (Visible on screens < 1024px) -->
                <div class="flex lg:hidden items-center gap-2">
                    <button type="button" 
                            data-open-enquiry
                            class="bg-gold hover:bg-gold-light text-navy-deep font-extrabold text-xs px-3.5 py-2 rounded-full shadow-sm flex items-center gap-1.5 whitespace-nowrap">
                        <span>Enquire</span>
                        <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>

                    <button type="button" 
                            id="mobile-menu-toggle"
                            class="p-2 rounded-lg text-navy-deep hover:text-gold hover:bg-slate-100 focus:outline-none transition-colors"
                            aria-label="Open Mobile Navigation">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Drawer Overlay / Backdrop -->
    <div id="mobile-menu-backdrop" class="fixed inset-0 bg-black/70 backdrop-blur-sm z-[60] hidden transition-opacity"></div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-menu-drawer" 
         class="fixed top-0 right-0 bottom-0 w-80 max-w-full bg-white border-l border-slate-200 text-slate-800 z-[70] transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col shadow-2xl">
        <!-- Drawer Header -->
        <div class="p-5 flex items-center justify-between border-b border-slate-100 bg-slate-50">
            <img src="/images/brand/preptora-logo.png" alt="PREPTORA" class="h-9 w-auto object-contain">
            <button type="button" 
                    id="mobile-menu-close" 
                    class="p-2 text-slate-500 hover:text-navy-deep rounded-lg hover:bg-slate-200 transition-colors"
                    aria-label="Close Mobile Navigation">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Drawer Links -->
        <div class="flex-1 overflow-y-auto py-4 px-5 space-y-1 font-heading">
            <!-- 1. HOME -->
            <a href="{{ route('home') }}" class="block px-3 py-2.5 rounded-lg text-sm font-bold text-navy-deep hover:bg-slate-100 hover:text-gold {{ request()->routeIs('home') ? 'text-gold bg-slate-50 font-extrabold' : '' }}">
                HOME
            </a>

            <!-- 2. ABOUT US -->
            <a href="{{ route('about') }}" class="block px-3 py-2.5 rounded-lg text-sm font-bold text-navy-deep hover:bg-slate-100 hover:text-gold {{ request()->routeIs('about') ? 'text-gold bg-slate-50 font-extrabold' : '' }}">
                ABOUT US
            </a>

            <!-- 3. PRODUCTS Expandable Submenu -->
            <div>
                <button type="button" 
                        data-drawer-toggle="drawer-products-menu"
                        class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-bold text-navy-deep hover:bg-slate-100 hover:text-gold transition-colors text-left {{ request()->is('products*') || request()->is('product/*') ? 'text-gold bg-slate-50' : '' }}"
                        aria-expanded="{{ request()->is('products*') || request()->is('product/*') ? 'true' : 'false' }}">
                    <span>PRODUCTS</span>
                    <svg class="drawer-chevron w-4 h-4 text-slate-500 transition-transform duration-200 {{ request()->is('products*') || request()->is('product/*') ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div id="drawer-products-menu" class="pl-4 pr-2 py-1 space-y-1 {{ request()->is('products*') || request()->is('product/*') ? '' : 'hidden' }}">
                    <a href="{{ route('products.index') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-gold {{ request()->routeIs('products.index') ? 'text-gold font-bold' : '' }}">
                        All Products
                    </a>
                    <a href="{{ route('products.chimney') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-gold {{ request()->is('products/kitchen-chimney*') ? 'text-gold font-bold' : '' }}">
                        Kitchen Chimney
                    </a>
                    <a href="{{ route('products.ro') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-gold {{ request()->is('products/ro-water-purifier*') ? 'text-gold font-bold' : '' }}">
                        RO Water Purifier
                    </a>
                </div>
            </div>

            <!-- 4. SUPPORT Expandable Submenu -->
            <div>
                <button type="button" 
                        data-drawer-toggle="drawer-support-menu"
                        class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-bold text-navy-deep hover:bg-slate-100 hover:text-gold transition-colors text-left {{ request()->is('support*') || request()->is('faqs*') ? 'text-gold bg-slate-50' : '' }}"
                        aria-expanded="{{ request()->is('support*') || request()->is('faqs*') ? 'true' : 'false' }}">
                    <span>SUPPORT</span>
                    <svg class="drawer-chevron w-4 h-4 text-slate-500 transition-transform duration-200 {{ request()->is('support*') || request()->is('faqs*') ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div id="drawer-support-menu" class="pl-4 pr-2 py-1 space-y-1 {{ request()->is('support*') || request()->is('faqs*') ? '' : 'hidden' }}">
                    <a href="{{ route('support.warranty') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-gold {{ request()->routeIs('support.warranty') ? 'text-gold font-bold' : '' }}">
                        Warranty Support
                    </a>
                    <a href="{{ route('support.service-request') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-gold {{ request()->routeIs('support.service-request') ? 'text-gold font-bold' : '' }}">
                        Service Request
                    </a>
                    <a href="{{ route('support.spare-parts') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-gold {{ request()->routeIs('support.spare-parts') ? 'text-gold font-bold' : '' }}">
                        Spare Parts Enquiry
                    </a>
                    <a href="{{ route('support.brochures') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-gold {{ request()->routeIs('support.brochures') ? 'text-gold font-bold' : '' }}">
                        Download Brochure
                    </a>
                    <a href="{{ route('faqs.index') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-gold {{ request()->routeIs('faqs.index') ? 'text-gold font-bold' : '' }}">
                        FAQs
                    </a>
                </div>
            </div>

            <!-- 5. DEALER ENQUIRY -->
            <a href="{{ route('dealer.index') }}" class="block px-3 py-2.5 rounded-lg text-sm font-bold text-navy-deep hover:bg-slate-100 hover:text-gold {{ request()->routeIs('dealer.index') ? 'text-gold bg-slate-50 font-extrabold' : '' }}">
                DEALER ENQUIRY
            </a>

            <!-- 6. CONTACT -->
            <a href="{{ route('contact.index') }}" class="block px-3 py-2.5 rounded-lg text-sm font-bold text-navy-deep hover:bg-slate-100 hover:text-gold {{ request()->routeIs('contact.index') ? 'text-gold bg-slate-50 font-extrabold' : '' }}">
                CONTACT
            </a>

            <!-- Secondary Utility in Mobile Menu -->
            <div class="pt-3 pb-1 border-t border-slate-100 text-[11px] uppercase tracking-wider text-slate-400 font-bold px-3">
                More Information
            </div>
            <a href="{{ route('support.index') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-gold">
                Support & Service Hub
            </a>
            <a href="{{ route('blog.index') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-gold">
                Buying Guides & Blog
            </a>
            <a href="{{ route('products.compare') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-gold">
                Compare Products
            </a>
        </div>

        <!-- Drawer Footer Action -->
        <div class="p-5 border-t border-slate-200 bg-slate-50">
            <button type="button" 
                    data-open-enquiry
                    class="bg-gold hover:bg-gold-light text-navy-deep font-extrabold w-full text-center text-xs py-3 rounded-full shadow-md transition-colors flex items-center justify-center gap-2">
                <span>GET ENQUIRY</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
            <div class="mt-4 text-center text-xs text-slate-600">
                Direct Care: <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\WebsiteSetting::get('contact_phone', '+917001542993')) }}" class="text-navy-deep font-bold hover:text-gold">{{ \App\Models\WebsiteSetting::get('contact_phone', '+91 70015 42993') }}</a>
            </div>
        </div>
    </div>
</header>

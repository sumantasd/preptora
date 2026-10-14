@extends('layouts.app')

@section('meta_title', 'PREPTORA | Premium Kitchen Chimneys & RO Water Purifiers')
@section('meta_description', 'Smart Living. Pure Living. Discover PREPTORA premium kitchen chimneys with filterless BLDC motors and advanced multi-stage RO water purifiers.')

@section('content')

<!-- =========================================================================
     SECTION 1: HERO CAROUSEL (EXACTLY THREE SLIDES IN SPECIFIED ORDER)
     Slide 1: All Products | Slide 2: Kitchen Chimney | Slide 3: RO Water Purifier
========================================================================= -->
<section id="preptora-hero-carousel" class="hero-slider-container min-h-[540px] sm:min-h-[600px] lg:min-h-[660px] xl:min-h-[700px] 2xl:min-h-[740px] flex items-center relative overflow-hidden bg-navy-deep" aria-label="Featured Product Showcase">
    <!-- Carousel Slides Track -->
    @foreach($slides as $index => $slide)
        <div class="hero-slide {{ $index === 0 ? 'active' : '' }} w-full min-h-[540px] sm:min-h-[600px] lg:min-h-[660px] xl:min-h-[700px] 2xl:min-h-[740px] flex items-center relative py-12 sm:py-16 lg:py-20" 
             data-slide-index="{{ $index }}"
             aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
            
            <!-- Slide Background Layer -->
            <div class="absolute inset-0 z-0">
                <img src="{{ $slide->image_path }}" 
                     alt="{{ $slide->headline }}" 
                     class="w-full h-full object-cover object-center lg:object-right transform scale-101 transition-transform duration-1000 ease-out">
                
                <!-- Cinematic Vignettes Matching Screenshot -->
                <!-- 1. Left Gradient: Deep Navy & Black covering text area (~55-65%) with smooth feather -->
                <div class="absolute inset-0 bg-gradient-to-r from-[#06182B] via-[#06182B]/95 via-45% to-transparent lg:w-[65%] pointer-events-none z-[1]"></div>
                
                <!-- 2. Ambient Top and Bottom Contrast Shadow -->
                <div class="absolute inset-0 bg-gradient-to-b from-[#06182B]/60 via-transparent to-[#06182B]/80 pointer-events-none z-[1]"></div>

                <!-- 3. Mobile/Tablet contrast overlay -->
                <div class="lg:hidden absolute inset-0 bg-[#06182B]/75 pointer-events-none z-[1]"></div>
            </div>

            <!-- Slide Content Overlay (Positioned exactly on Left Panel ~42-48% width) -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
                <div class="max-w-xl lg:max-w-2xl xl:max-w-[620px] slide-content-fade">
                    
                    <!-- 1. Small PREPTORA Brand Logo (Matching Screenshot) -->
                    <div class="flex items-center gap-2 mb-2 sm:mb-3">
                        <img src="/images/brand/preptora-logo-dark.png" 
                             alt="PREPTORA" 
                             class="h-6 sm:h-7 lg:h-8 w-auto object-contain drop-shadow">
                    </div>

                    <!-- 2. Gold Eyebrow Heading -->
                    <div class="text-gold font-bold text-xs sm:text-[13px] tracking-wider uppercase mb-2 font-heading">
                        {{ $slide->badge }}
                    </div>

                    <!-- 3. Large Bold Cinematic Headline -->
                    @if($index === 0)
                        <h1 class="text-3xl sm:text-5xl lg:text-5xl xl:text-6xl font-black tracking-tight text-white font-heading leading-[1.05] mb-3 sm:mb-4 uppercase drop-shadow-md">
                            SMART LIVING<br>
                            <span class="text-gradient-gold">PURE LIVING</span>
                        </h1>
                    @elseif($index === 1)
                        <h1 class="text-3xl sm:text-5xl lg:text-5xl xl:text-6xl font-black tracking-tight text-white font-heading leading-[1.05] mb-3 sm:mb-4 uppercase drop-shadow-md">
                            POWERFUL PERFORMANCE<br>
                            <span class="text-gradient-gold">ELEGANT DESIGN</span>
                        </h1>
                    @else
                        <h1 class="text-3xl sm:text-5xl lg:text-5xl xl:text-6xl font-black tracking-tight text-white font-heading leading-[1.05] mb-3 sm:mb-4 uppercase drop-shadow-md">
                            PURE WATER<br>
                            <span class="text-sky-400">HEALTHIER LIVING</span>
                        </h1>
                    @endif

                    <!-- 4. Supporting Description -->
                    <p class="text-xs sm:text-sm lg:text-[15px] text-slate-200/90 font-normal leading-relaxed mb-6 sm:mb-8 max-w-lg drop-shadow-sm">
                        {{ $slide->supporting_text }}
                    </p>

                    <!-- 5. Four Feature Highlights with Circular Gold Line Icons (Matching Screenshot) -->
                    <div class="grid grid-cols-4 gap-2 sm:gap-3.5 lg:gap-4 mb-7 sm:mb-9 max-w-lg">
                        @if($index === 0)
                            <!-- Slide 1 Features -->
                            <div class="flex flex-col items-center text-center group">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-gold/70 bg-black/40 flex items-center justify-center text-gold shadow-md backdrop-blur-sm group-hover:border-gold group-hover:scale-105 transition-all">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 3v2m6-2v2M9 19v2m6-2v2M3 9h2m-2 6h2m14-6h2m-2 6h2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                                </div>
                                <span class="text-[10px] sm:text-xs text-slate-200 font-semibold text-center leading-tight mt-1.5 sm:mt-2 min-h-[26px] flex items-center justify-center">Advanced<br>Technology</span>
                            </div>
                            <div class="flex flex-col items-center text-center group">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-gold/70 bg-black/40 flex items-center justify-center text-gold shadow-md backdrop-blur-sm group-hover:border-gold group-hover:scale-105 transition-all">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                </div>
                                <span class="text-[10px] sm:text-xs text-slate-200 font-semibold text-center leading-tight mt-1.5 sm:mt-2 min-h-[26px] flex items-center justify-center">Premium<br>Design</span>
                            </div>
                            <div class="flex flex-col items-center text-center group">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-gold/70 bg-black/40 flex items-center justify-center text-gold shadow-md backdrop-blur-sm group-hover:border-gold group-hover:scale-105 transition-all">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </div>
                                <span class="text-[10px] sm:text-xs text-slate-200 font-semibold text-center leading-tight mt-1.5 sm:mt-2 min-h-[26px] flex items-center justify-center">Better Health<br>&amp; Hygiene</span>
                            </div>
                            <div class="flex flex-col items-center text-center group">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-gold/70 bg-black/40 flex items-center justify-center text-gold shadow-md backdrop-blur-sm group-hover:border-gold group-hover:scale-105 transition-all">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                                </div>
                                <span class="text-[10px] sm:text-xs text-slate-200 font-semibold text-center leading-tight mt-1.5 sm:mt-2 min-h-[26px] flex items-center justify-center">Trusted<br>Quality</span>
                            </div>
                        @elseif($index === 1)
                            <!-- Slide 2 Features -->
                            <div class="flex flex-col items-center text-center group">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-gold/70 bg-black/40 flex items-center justify-center text-gold shadow-md backdrop-blur-sm group-hover:border-gold group-hover:scale-105 transition-all">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                </div>
                                <span class="text-[10px] sm:text-xs text-slate-200 font-semibold text-center leading-tight mt-1.5 sm:mt-2 min-h-[26px] flex items-center justify-center">Filterless<br>Technology</span>
                            </div>
                            <div class="flex flex-col items-center text-center group">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-gold/70 bg-black/40 flex items-center justify-center text-gold shadow-md backdrop-blur-sm group-hover:border-gold group-hover:scale-105 transition-all">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <span class="text-[10px] sm:text-xs text-slate-200 font-semibold text-center leading-tight mt-1.5 sm:mt-2 min-h-[26px] flex items-center justify-center">BLDC<br>Motor</span>
                            </div>
                            <div class="flex flex-col items-center text-center group">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-gold/70 bg-black/40 flex items-center justify-center text-gold shadow-md backdrop-blur-sm group-hover:border-gold group-hover:scale-105 transition-all">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11"/></svg>
                                </div>
                                <span class="text-[10px] sm:text-xs text-slate-200 font-semibold text-center leading-tight mt-1.5 sm:mt-2 min-h-[26px] flex items-center justify-center">Touch &amp; Motion<br>Sensor</span>
                            </div>
                            <div class="flex flex-col items-center text-center group">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-gold/70 bg-black/40 flex items-center justify-center text-gold shadow-md backdrop-blur-sm group-hover:border-gold group-hover:scale-105 transition-all">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                                </div>
                                <span class="text-[10px] sm:text-xs text-slate-200 font-semibold text-center leading-tight mt-1.5 sm:mt-2 min-h-[26px] flex items-center justify-center">Low<br>Noise</span>
                            </div>
                        @else
                            <!-- Slide 3 Features -->
                            <div class="flex flex-col items-center text-center group">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-sky-400/70 bg-black/40 flex items-center justify-center text-sky-400 shadow-md backdrop-blur-sm group-hover:border-sky-400 group-hover:scale-105 transition-all">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                                </div>
                                <span class="text-[10px] sm:text-xs text-slate-200 font-semibold text-center leading-tight mt-1.5 sm:mt-2 min-h-[26px] flex items-center justify-center">Modern<br>Purification</span>
                            </div>
                            <div class="flex flex-col items-center text-center group">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-sky-400/70 bg-black/40 flex items-center justify-center text-sky-400 shadow-md backdrop-blur-sm group-hover:border-sky-400 group-hover:scale-105 transition-all">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                </div>
                                <span class="text-[10px] sm:text-xs text-slate-200 font-semibold text-center leading-tight mt-1.5 sm:mt-2 min-h-[26px] flex items-center justify-center">Thoughtful<br>Design</span>
                            </div>
                            <div class="flex flex-col items-center text-center group">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-sky-400/70 bg-black/40 flex items-center justify-center text-sky-400 shadow-md backdrop-blur-sm group-hover:border-sky-400 group-hover:scale-105 transition-all">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <span class="text-[10px] sm:text-xs text-slate-200 font-semibold text-center leading-tight mt-1.5 sm:mt-2 min-h-[26px] flex items-center justify-center">Everyday<br>Convenience</span>
                            </div>
                            <div class="flex flex-col items-center text-center group">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-sky-400/70 bg-black/40 flex items-center justify-center text-sky-400 shadow-md backdrop-blur-sm group-hover:border-sky-400 group-hover:scale-105 transition-all">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                </div>
                                <span class="text-[10px] sm:text-xs text-slate-200 font-semibold text-center leading-tight mt-1.5 sm:mt-2 min-h-[26px] flex items-center justify-center">Customer<br>Support</span>
                            </div>
                        @endif
                    </div>

                    <!-- 6. Action Buttons (Matching Screenshot) -->
                    <div class="flex flex-wrap items-center gap-3.5 sm:gap-4">
                        <!-- Primary Button (Gold Pill) -->
                        <a href="{{ $slide->primary_button_url }}" 
                           class="bg-gradient-gold hover:bg-gold-light text-navy-deep font-extrabold text-xs sm:text-[13px] tracking-wider uppercase px-6 sm:px-8 py-3.5 sm:py-4 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5 inline-flex items-center gap-2 group whitespace-nowrap">
                            <span>{{ $slide->primary_button_text }}</span>
                            <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>

                        <!-- Secondary Button (Outlined Dark Pill) -->
                        @if($index === 0)
                            <button type="button" 
                                    data-open-video
                                    class="inline-flex items-center gap-2.5 px-6 sm:px-7 py-3.5 sm:py-4 rounded-full border border-gold/70 bg-black/40 hover:bg-gold/15 text-white hover:text-gold text-xs sm:text-[13px] font-bold tracking-wider uppercase transition-all duration-300 backdrop-blur-md whitespace-nowrap group">
                                <span class="w-5 h-5 rounded-full bg-gold text-navy-deep flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                                    <svg class="w-2.5 h-2.5 fill-current ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </span>
                                <span>WATCH VIDEO</span>
                            </button>
                        @elseif($index === 1)
                            <a href="{{ route('products.chimney') }}" 
                               class="inline-flex items-center gap-2.5 px-6 sm:px-7 py-3.5 sm:py-4 rounded-full border border-gold/70 bg-black/40 hover:bg-gold/15 text-white hover:text-gold text-xs sm:text-[13px] font-bold tracking-wider uppercase transition-all duration-300 backdrop-blur-md whitespace-nowrap">
                                <svg class="w-4 h-4 text-gold flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <span>VIEW FEATURES</span>
                            </a>
                        @else
                            <button type="button" 
                                    data-open-enquiry
                                    class="inline-flex items-center gap-2.5 px-6 sm:px-7 py-3.5 sm:py-4 rounded-full border border-gold/70 bg-black/40 hover:bg-gold/15 text-white hover:text-gold text-xs sm:text-[13px] font-bold tracking-wider uppercase transition-all duration-300 backdrop-blur-md whitespace-nowrap">
                                <svg class="w-4 h-4 text-gold flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                <span>GET ENQUIRY</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Carousel Arrow Navigation Controls (Matching Screenshot Circular Glass Buttons) -->
    <div class="absolute inset-y-0 left-3 sm:left-6 lg:left-8 z-30 flex items-center">
        <button type="button" 
                id="carousel-prev" 
                class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-white/30 bg-black/40 hover:bg-gold hover:border-gold hover:text-navy-deep text-white flex items-center justify-center transition-all duration-300 shadow-xl backdrop-blur-md focus:outline-none"
                aria-label="Previous Slide">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
            </svg>
        </button>
    </div>
    <div class="absolute inset-y-0 right-3 sm:right-6 lg:right-8 z-30 flex items-center">
        <button type="button" 
                id="carousel-next" 
                class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-white/30 bg-black/40 hover:bg-gold hover:border-gold hover:text-navy-deep text-white flex items-center justify-center transition-all duration-300 shadow-xl backdrop-blur-md focus:outline-none"
                aria-label="Next Slide">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
            </svg>
        </button>
    </div>

    <!-- EXACT THREE Pagination Dots (Matching Screenshot) -->
    <div class="absolute bottom-6 inset-x-0 z-30 flex justify-center items-center space-x-2.5">
        @foreach($slides as $index => $slide)
            <button type="button" 
                    class="carousel-dot transition-all duration-300 {{ $index === 0 ? 'bg-gold w-8 sm:w-10 h-2.5 rounded-full shadow-md' : 'w-2.5 h-2.5 rounded-full border border-white/60 bg-white/20 hover:bg-white/60' }}" 
                    data-slide-to="{{ $index }}"
                    aria-label="Go to Slide {{ $index + 1 }}"></button>
        @endforeach
    </div>
</section>

<!-- =========================================================================
     SECTION 2: TWO PRODUCT CATEGORY BANNERS (IMMEDIATELY BELOW HERO SLIDER)
     Matching reference design: Equal height, side-by-side desktop, stacked mobile
========================================================================= -->
<section id="category-banners" class="pt-6 pb-4 sm:pt-8 sm:pb-6 bg-slate-50 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5 lg:gap-6">
            <!-- Left Banner: Kitchen Chimney -->
            <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden shadow-lg bg-[#06182B] h-[260px] sm:h-[290px] md:h-[300px] lg:h-[320px] flex items-center p-6 sm:p-8 lg:p-10 group transition-all duration-300 hover:shadow-2xl">
                <!-- Product Background Photography -->
                <img src="/images/banners/banner-kitchen-chimney.jpg" 
                     alt="PREPTORA Kitchen Chimney - Powerful Suction. Smoke-Free Kitchen." 
                     class="absolute inset-0 w-full h-full object-cover object-right group-hover:scale-105 transition-transform duration-700 ease-out">
                <!-- High-readability Dark Navy Gradient Overlay -->
                <div class="absolute inset-0 bg-gradient-to-r from-[#06182B] via-[#06182B]/85 via-45% to-transparent pointer-events-none"></div>
                <div class="absolute inset-0 bg-black/10 pointer-events-none"></div>
                
                <!-- Left-aligned Content -->
                <div class="relative z-10 max-w-xs sm:max-w-sm">
                    <span class="text-[#38BDF8] text-[11px] sm:text-xs font-black uppercase tracking-[0.25em] font-mono block mb-1.5 sm:mb-2 drop-shadow-sm">
                        PREPTORA
                    </span>
                    <h3 class="text-2xl sm:text-3xl lg:text-[28px] xl:text-[32px] font-black text-[#F5C236] font-heading uppercase tracking-tight leading-tight mb-2 sm:mb-2.5 drop-shadow-sm">
                        KITCHEN CHIMNEY
                    </h3>
                    <p class="text-xs sm:text-sm lg:text-[14px] text-white/90 font-medium mb-5 sm:mb-6 leading-relaxed drop-shadow-sm">
                        Powerful Suction. Smoke-Free Kitchen.
                    </p>
                    <a href="{{ url('/products/kitchen-chimney') }}" 
                       class="inline-flex items-center gap-2 bg-[#F5C236] hover:bg-[#F3B728] text-[#06182B] font-extrabold text-xs sm:text-[13px] uppercase tracking-wider px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 transform group-hover:translate-x-1">
                        <span>EXPLORE CHIMNEYS</span>
                        <svg class="w-4 h-4 text-[#06182B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Right Banner: RO Water Purifier -->
            <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden shadow-lg bg-[#0252A2] h-[260px] sm:h-[290px] md:h-[300px] lg:h-[320px] flex items-center p-6 sm:p-8 lg:p-10 group transition-all duration-300 hover:shadow-2xl">
                <!-- Product Background Photography -->
                <img src="/images/banners/banner-ro-water-purifier.jpg" 
                     alt="PREPTORA RO Water Purifier - Pure Water. Healthier Families." 
                     class="absolute inset-0 w-full h-full object-cover object-right group-hover:scale-105 transition-transform duration-700 ease-out">
                <!-- Electric Royal Blue Gradient Overlay -->
                <div class="absolute inset-0 bg-gradient-to-r from-[#024DA6] via-[#024DA6]/85 via-45% to-transparent pointer-events-none"></div>
                <div class="absolute inset-0 bg-sky-500/10 pointer-events-none"></div>
                
                <!-- Left-aligned Content -->
                <div class="relative z-10 max-w-xs sm:max-w-sm">
                    <span class="text-[#38BDF8] text-[11px] sm:text-xs font-black uppercase tracking-[0.25em] font-mono block mb-1.5 sm:mb-2 drop-shadow-sm">
                        PREPTORA
                    </span>
                    <h3 class="text-2xl sm:text-3xl lg:text-[28px] xl:text-[32px] font-black text-white font-heading uppercase tracking-tight leading-tight mb-2 sm:mb-2.5 drop-shadow-sm">
                        RO WATER PURIFIER
                    </h3>
                    <p class="text-xs sm:text-sm lg:text-[14px] text-white/90 font-medium mb-5 sm:mb-6 leading-relaxed drop-shadow-sm">
                        Pure Water. Healthier Families.
                    </p>
                    <a href="{{ url('/products/ro-water-purifier') }}" 
                       class="inline-flex items-center gap-2 bg-[#F5C236] hover:bg-[#F3B728] text-[#06182B] font-extrabold text-xs sm:text-[13px] uppercase tracking-wider px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 transform group-hover:translate-x-1">
                        <span>EXPLORE PURIFIERS</span>
                        <svg class="w-4 h-4 text-[#06182B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 3: TRUST & BENEFITS STRIP (Phase 5)
========================================================================= -->
@include('partials.benefits-strip')

<!-- =========================================================================
     SECTION 4: FEATURED PRODUCTS WITH CATEGORY FILTER TABS (Phase 7)
     Matching the 4 Product Cards Grid in Reference Screenshot
========================================================================= -->
<section id="featured-products" class="py-16 bg-white px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-deep font-heading tracking-tight uppercase">
                Featured Products
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">
                High performance kitchen chimneys and RO water purifiers for modern Indian homes.
            </p>

            <!-- Working Category Filter Tabs -->
            <div class="flex items-center justify-center gap-2 sm:gap-3 mt-8">
                <button type="button" 
                        data-filter="all" 
                        class="category-tab-btn px-6 py-2 rounded-full text-xs font-bold tracking-wider uppercase transition-all duration-200 bg-gold text-navy-deep shadow-md">
                    All Products
                </button>
                <button type="button" 
                        data-filter="kitchen-chimney" 
                        class="category-tab-btn px-6 py-2 rounded-full text-xs font-bold tracking-wider uppercase transition-all duration-200 bg-white text-navy-deep border border-slate-200 hover:border-gold hover:text-gold shadow-sm">
                    Kitchen Chimney
                </button>
                <button type="button" 
                        data-filter="ro-water-purifier" 
                        class="category-tab-btn px-6 py-2 rounded-full text-xs font-bold tracking-wider uppercase transition-all duration-200 bg-white text-navy-deep border border-slate-200 hover:border-gold hover:text-gold shadow-sm inline-flex items-center gap-1.5">
                    <span>RO Water Purifier</span>
                    <span class="text-[9px] font-extrabold uppercase bg-amber-100 text-amber-800 px-1.5 py-0.5 rounded">Coming Soon</span>
                </button>
            </div>
        </div>

        <!-- 3 Product Cards Grid (Matching 3 Approved Chimney Model Families) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 max-w-6xl mx-auto">
            <!-- RO Water Purifier Coming Soon State for Tab Switch -->
            <div id="ro-water-purifier-empty-state" class="col-span-full hidden py-14 px-6 rounded-3xl bg-gradient-to-br from-[#06182B] via-[#0A2540] to-[#0252A2] text-white text-center shadow-xl border border-gold/30">
                <span class="inline-block text-[#38BDF8] text-xs font-mono font-bold uppercase tracking-[0.25em] mb-2">RO Water Purifier</span>
                <h3 class="text-3xl sm:text-4xl font-black font-heading uppercase text-gold tracking-tight mb-3">Coming Soon</h3>
                <p class="text-sm sm:text-base text-slate-200 max-w-lg mx-auto mb-6">We’re preparing our next generation of water purification solutions. Stay tuned.</p>
                <a href="{{ url('/products/ro-water-purifier') }}" class="inline-flex items-center gap-2 bg-gold hover:bg-gold-light text-navy-deep font-extrabold text-xs uppercase tracking-wider px-6 py-3 rounded-xl shadow-md transition-all">
                    <span>View Purifier Page</span>
                    <svg class="w-4 h-4 text-navy-deep" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
            @foreach($featuredProducts as $product)
                <div class="product-item-card rounded-2xl border border-slate-200 bg-white hover:border-gold/60 hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden group relative"
                     data-category="{{ $product->category->slug }}">
                    
                    <!-- Top Badges & Wishlist -->
                    <div class="absolute top-3 inset-x-3 flex items-center justify-between z-10 pointer-events-none">
                        @if($product->badge)
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-gold text-navy-deep shadow-sm">
                                {{ $product->badge }}
                            </span>
                        @else
                            <span></span>
                        @endif

                        <button type="button" class="w-7 h-7 rounded-full bg-white/90 text-slate-400 hover:text-rose-500 flex items-center justify-center shadow-sm pointer-events-auto transition-colors" title="Wishlist">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>

                    <!-- Product Image Container -->
                    <a href="{{ route('products.show', $product->slug) }}" class="block p-6 pt-10 bg-slate-50 flex items-center justify-center h-52 group-hover:bg-slate-100/70 transition-colors">
                        <img src="{{ $product->main_image }}" 
                             alt="{{ $product->name }}" 
                             class="max-h-40 w-auto object-contain transform group-hover:scale-105 transition-transform duration-500">
                    </a>

                    <!-- Product Card Body -->
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">
                                {{ $product->category->name }}
                            </span>
                            <h3 class="text-sm font-bold text-navy-deep font-heading line-clamp-1 group-hover:text-gold transition-colors">
                                <a href="{{ route('products.show', $product->slug) }}">
                                    {{ $product->name }}
                                </a>
                            </h3>

                            <!-- Verified Key Features Bullet List (With Gold Dots) -->
                            <ul class="mt-3 space-y-1.5 text-xs text-slate-600">
                                @foreach(array_slice($product->key_features ?? [], 0, 4) as $feat)
                                    <li class="flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gold flex-shrink-0"></span>
                                        <span class="truncate">{{ $feat }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Price & Action Buttons -->
                        <div class="pt-3 border-t border-slate-100">
                            <div class="mb-3">
                                @if($product->price)
                                    <span class="text-base font-extrabold text-navy-deep">₹{{ number_format($product->price, 2) }}</span>
                                    @if($product->mrp)
                                        <span class="text-xs text-slate-400 line-through ml-2">₹{{ number_format($product->mrp, 2) }}</span>
                                    @endif
                                @else
                                    <span class="text-xs font-bold text-navy-deep uppercase tracking-wider bg-slate-100 px-2.5 py-1 rounded">On Request</span>
                                @endif
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ route('products.show', $product->slug) }}" 
                                   class="bg-gold hover:bg-gold-light text-navy-deep font-bold text-center text-[11px] uppercase tracking-wider py-2.5 rounded-lg shadow-sm transition-colors flex items-center justify-center gap-1">
                                    <span>View Details</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>

                                <button type="button" 
                                        data-open-enquiry
                                        data-product-name="{{ $product->name }}"
                                        data-product-category="{{ $product->category->name }}"
                                        class="bg-navy-deep hover:bg-navy-dark text-white font-bold text-center text-[11px] uppercase tracking-wider py-2.5 rounded-lg shadow-sm transition-colors">
                                    Enquire Now
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 5: 8-ICON FEATURE HIGHLIGHTS STRIP (Matching Reference Design)
========================================================================= -->
<section class="py-8 bg-slate-50 border-y border-slate-200 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-4 text-center">
            @php
                $highlights = [
                    ['Modern & Stylish Design', 'M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z'],
                    ['High Suction Power', 'M13 10V3L4 14h7v7l9-11h-7z'],
                    ['Filterless Technology', 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['Advanced Purification', 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z'],
                    ['Energy Efficient BLDC Motor', 'M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z'],
                    ['Long Life Performance', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['Low Noise Operation', 'M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z'],
                    ['Easy Installation & Service', 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
                ];
            @endphp
            @foreach($highlights as $hl)
                <div class="flex flex-col items-center group p-2">
                    <div class="w-12 h-12 rounded-full border border-gold/40 bg-gold/5 flex items-center justify-center text-gold group-hover:scale-110 group-hover:bg-gold group-hover:text-navy-deep transition-all duration-300 shadow-sm mb-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $hl[1] }}"/></svg>
                    </div>
                    <span class="text-[11px] font-bold text-navy-deep leading-tight">{{ $hl[0] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 6: MODERN INDIAN HOMES LIFESTYLE BANNER (Phase 10)
     Matching the Dark Navy Container with Real Stats Strip
========================================================================= -->
<section id="modern-homes" class="py-14 bg-white px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto rounded-3xl bg-navy-deep text-white overflow-hidden shadow-2xl p-8 sm:p-12 lg:p-14">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <!-- Left Narrative -->
            <div class="space-y-6">
                <span class="text-gold text-xs font-bold uppercase tracking-widest block">ABOUT PREPTORA</span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black font-heading leading-tight uppercase">
                    Designed for<br>
                    <span class="text-gold">MODERN INDIAN HOMES</span>
                </h2>
                <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-lg">
                    Bring home the perfect combination of style, technology and cleanliness. PREPTORA appliances are designed to make everyday living healthier, easier and more enjoyable.
                </p>
                <div>
                    <a href="{{ route('about') }}" 
                       class="inline-flex items-center gap-2 bg-gold hover:bg-gold-light text-navy-deep font-bold text-xs uppercase px-7 py-3.5 rounded-full shadow-lg transition-all duration-300">
                        <span>Our Story</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

            <!-- Right Photographic Visual -->
            <div class="rounded-2xl overflow-hidden shadow-2xl border border-slate-700/80 relative">
                <img src="/images/lifestyle/modern-indian-homes.jpg" 
                     alt="Modern Indian Kitchen by PREPTORA" 
                     class="w-full h-80 object-cover object-center transform hover:scale-102 transition-transform duration-700">
            </div>
        </div>

        <!-- Verified Bottom Statistics Strip -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 pt-12 mt-12 border-t border-slate-800 text-center">
            <div class="space-y-1">
                <span class="text-3xl sm:text-4xl font-black text-gold font-heading">10+</span>
                <p class="text-xs text-slate-400 uppercase font-semibold">Product Models</p>
            </div>
            <div class="space-y-1">
                <span class="text-3xl sm:text-4xl font-black text-gold font-heading">5+</span>
                <p class="text-xs text-slate-400 uppercase font-semibold">Cities Presence</p>
            </div>
            <div class="space-y-1">
                <span class="text-3xl sm:text-4xl font-black text-gold font-heading">1000+</span>
                <p class="text-xs text-slate-400 uppercase font-semibold">Happy Customers</p>
            </div>
            <div class="space-y-1">
                <span class="text-3xl sm:text-4xl font-black text-gold font-heading">50+</span>
                <p class="text-xs text-slate-400 uppercase font-semibold">Dealer Network</p>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 7: TECHNOLOGY THAT MAKES A DIFFERENCE (Matching Screenshot)
     3-Column Layout: Airflow Diagram + 6 Tech Bullets + Lifetime Motor Card
========================================================================= -->
<section class="py-16 bg-slate-50 px-4 sm:px-6 lg:px-8 border-b border-slate-200">
    <div class="max-w-7xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-deep font-heading tracking-tight uppercase">
                Technology That Makes a Difference
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">
                Smart features for a cleaner kitchen and healthier living.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <!-- Left Col (4 cols): Airflow Suction Graphic -->
            <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-slate-200 shadow-md text-center">
                <img src="/images/technology/chimney-airflow-tech.jpg" 
                     alt="Filterless Chimney High-Speed Suction Airflow" 
                     class="w-full h-auto object-contain max-h-72 mx-auto">
                <p class="text-xs text-slate-500 font-semibold mt-4">Powerful Upward Vortex Air Extraction</p>
            </div>

            <!-- Middle Col (4 cols): 6 Tech Features List -->
            <div class="lg:col-span-4 space-y-4">
                <div class="flex items-start gap-3.5 p-3 rounded-2xl bg-white border border-slate-200 shadow-sm">
                    <div class="w-9 h-9 rounded-xl bg-gold/10 text-gold flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-navy-deep uppercase">Filterless Technology</h4>
                        <p class="text-[11px] text-slate-500">Easy cleaning, long lasting performance.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 p-3 rounded-2xl bg-white border border-slate-200 shadow-sm">
                    <div class="w-9 h-9 rounded-xl bg-gold/10 text-gold flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-navy-deep uppercase">BLDC Motor</h4>
                        <p class="text-[11px] text-slate-500">High efficiency with low power consumption.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 p-3 rounded-2xl bg-white border border-slate-200 shadow-sm">
                    <div class="w-9 h-9 rounded-xl bg-gold/10 text-gold flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11"/></svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-navy-deep uppercase">Touch & Motion Sensor</h4>
                        <p class="text-[11px] text-slate-500">Convenient and modern operation.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 p-3 rounded-2xl bg-white border border-slate-200 shadow-sm">
                    <div class="w-9 h-9 rounded-xl bg-gold/10 text-gold flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5"/></svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-navy-deep uppercase">1900 m³/hr Suction Power</h4>
                        <p class="text-[11px] text-slate-500">Powerful suction for a smoke-free kitchen.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 p-3 rounded-2xl bg-white border border-slate-200 shadow-sm">
                    <div class="w-9 h-9 rounded-xl bg-gold/10 text-gold flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-navy-deep uppercase">Low Noise Operation</h4>
                        <p class="text-[11px] text-slate-500">Peaceful cooking experience.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 p-3 rounded-2xl bg-white border border-slate-200 shadow-sm">
                    <div class="w-9 h-9 rounded-xl bg-gold/10 text-gold flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-navy-deep uppercase">Energy Efficient</h4>
                        <p class="text-[11px] text-slate-500">Advanced technology for lower energy usage.</p>
                    </div>
                </div>
            </div>

            <!-- Right Col (4 cols): Dark Lifetime Motor Warranty Card with 3D Motor Render -->
            <div class="lg:col-span-4 bg-navy-deep text-white rounded-3xl p-7 border border-slate-800 shadow-2xl relative overflow-hidden flex flex-col justify-between">
                <div>
                    <h3 class="text-lg font-black font-heading uppercase text-gold">
                        Lifetime Motor Warranty
                    </h3>
                    <p class="text-xs text-slate-300 mt-1">Built for Your Peace of Mind</p>

                    <div class="my-6 bg-navy-dark rounded-2xl p-4 border border-slate-700/80 text-center">
                        <img src="/images/technology/bldc-motor-render.jpg" 
                             alt="3D BLDC Motor Cutaway Render" 
                             class="w-48 h-48 object-contain mx-auto">
                    </div>

                    <ul class="space-y-2 text-xs text-slate-300 mb-6">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>High Efficiency</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Longer Life</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Reliable Performance</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Peace of Mind</span>
                        </li>
                    </ul>
                </div>

                <a href="{{ route('support.warranty') }}" 
                   class="bg-gold hover:bg-gold-light text-navy-deep font-bold text-center text-xs uppercase tracking-wider py-3 rounded-full shadow-md transition-colors flex items-center justify-center gap-2">
                    <span>Learn More</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 8: COMPARE PRODUCTS CALLOUT BANNER (Matching Screenshot)
========================================================================= -->
<section class="py-10 bg-navy-deep text-white px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-gold/10 border border-gold/30 flex items-center justify-center text-gold flex-shrink-0">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <div>
                <h3 class="text-xl sm:text-2xl font-extrabold font-heading uppercase text-white">Compare Products</h3>
                <p class="text-xs sm:text-sm text-slate-300 mt-0.5">Find the perfect chimney or water purifier for your home.</p>
            </div>
        </div>

        <a href="{{ route('products.compare') }}" 
           class="bg-gold hover:bg-gold-light text-navy-deep font-bold text-xs uppercase tracking-wider px-8 py-3.5 rounded-full shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 flex items-center gap-2 flex-shrink-0">
            <span>Compare Now</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
    </div>
</section>

<!-- =========================================================================
     SECTION 9: REAL HOMES. REAL SATISFACTION. (TESTIMONIALS)
     Matching the 3 Customer Review Cards in Reference Screenshot
========================================================================= -->
<section class="py-16 bg-white px-4 sm:px-6 lg:px-8 border-b border-slate-200">
    <div class="max-w-7xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-deep font-heading tracking-tight uppercase">
                Real Homes. Real Satisfaction.
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">
                What our customers say about PREPTORA
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Review 1 -->
            <div class="p-6 rounded-2xl border border-slate-200 bg-white shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
                <div>
                    <!-- 5 Gold Stars -->
                    <div class="flex items-center gap-1 text-gold mb-3">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-xs sm:text-sm text-slate-600 italic leading-relaxed">
                        "Excellent chimney with powerful suction. Looks premium and works smoothly."
                    </p>
                </div>
                <div class="flex items-center gap-3 mt-6 pt-4 border-t border-slate-100">
                    <div class="w-9 h-9 rounded-full bg-navy-deep text-gold font-bold flex items-center justify-center text-xs">
                        RS
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-navy-deep">Rahul S.</h4>
                        <p class="text-[11px] text-slate-400">Kolkata</p>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="p-6 rounded-2xl border border-slate-200 bg-white shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-1 text-gold mb-3">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-xs sm:text-sm text-slate-600 italic leading-relaxed">
                        "Water purifier gives us clean and great tasting water. Very happy with the service."
                    </p>
                </div>
                <div class="flex items-center gap-3 mt-6 pt-4 border-t border-slate-100">
                    <div class="w-9 h-9 rounded-full bg-navy-deep text-gold font-bold flex items-center justify-center text-xs">
                        PM
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-navy-deep">Priya M.</h4>
                        <p class="text-[11px] text-slate-400">Bengaluru</p>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="p-6 rounded-2xl border border-slate-200 bg-white shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-1 text-gold mb-3">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-xs sm:text-sm text-slate-600 italic leading-relaxed">
                        "Premium quality and stylish design. Perfect for modern kitchen."
                    </p>
                </div>
                <div class="flex items-center gap-3 mt-6 pt-4 border-t border-slate-100">
                    <div class="w-9 h-9 rounded-full bg-navy-deep text-gold font-bold flex items-center justify-center text-xs">
                        AB
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-navy-deep">Amit B.</h4>
                        <p class="text-[11px] text-slate-400">Durgapur</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 10: DUAL SPLIT BANNERS (DEALER & SERVICE)
     Matching Left Dealer Card & Right Service Card in Reference Screenshot
========================================================================= -->
<section class="py-14 bg-slate-50 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Left Banner: Become a PREPTORA Dealer -->
            <div class="rounded-3xl bg-navy-deep text-white p-8 sm:p-10 relative overflow-hidden shadow-xl flex flex-col justify-between min-h-[300px]">
                <img src="/images/banners/dealer-showroom.jpg" 
                     alt="Dealer Kitchen Showroom" 
                     class="absolute inset-0 w-full h-full object-cover object-center opacity-30">
                <div class="absolute inset-0 bg-gradient-to-r from-navy-deep via-navy-deep/90 to-transparent"></div>

                <div class="relative z-10 space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-gold/10 border border-gold/40 flex items-center justify-center text-gold">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-black font-heading text-white uppercase">
                        Become a PREPTORA Dealer
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-300">
                        Grow your business with a trusted brand.
                    </p>
                    <ul class="space-y-1.5 text-xs text-slate-200">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Attractive Dealer Margin</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Marketing Support</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Pan India Opportunity</span>
                        </li>
                    </ul>
                </div>

                <div class="relative z-10 pt-6">
                    <a href="{{ route('dealer.index') }}" 
                       class="inline-flex items-center gap-2 bg-gold hover:bg-gold-light text-navy-deep font-bold text-xs uppercase px-7 py-3.5 rounded-full shadow-md transition-all">
                        <span>Dealer Enquiry</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

            <!-- Right Banner: Need Service or Support? -->
            <div class="rounded-3xl bg-navy-deep text-white p-8 sm:p-10 relative overflow-hidden shadow-xl flex flex-col justify-between min-h-[300px]">
                <img src="/images/banners/service-technician.jpg" 
                     alt="Service Expert" 
                     class="absolute inset-0 w-full h-full object-cover object-center opacity-30">
                <div class="absolute inset-0 bg-gradient-to-r from-navy-deep via-navy-deep/90 to-transparent"></div>

                <div class="relative z-10 space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-gold/10 border border-gold/40 flex items-center justify-center text-gold">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-black font-heading text-white uppercase">
                        Need Service or Support?
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-300">
                        Installation, warranty support, spare parts and expert assistance.
                    </p>
                    <ul class="space-y-1.5 text-xs text-slate-200">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Genuine Spare Parts</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Trained Service Team</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Pan India Service</span>
                        </li>
                    </ul>
                </div>

                <div class="relative z-10 pt-6">
                    <a href="{{ route('support.service-request') }}" 
                       class="inline-flex items-center gap-2 bg-gold hover:bg-gold-light text-navy-deep font-bold text-xs uppercase px-7 py-3.5 rounded-full shadow-md transition-all">
                        <span>Service Request</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 11: LATEST NEWS & BUYING GUIDES + QUICK ENQUIRY FORM (Split)
     Matching the 2/3 Guides + 1/3 Quick Enquiry Box in Reference Screenshot
========================================================================= -->
<section class="py-16 bg-white px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left (8 cols): Latest News & Buying Guides -->
            <div class="lg:col-span-8">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-navy-deep font-heading uppercase">
                            Latest News & Buying Guides
                        </h2>
                        <p class="text-xs text-slate-500 mt-1">Tips, maintenance guides and latest updates.</p>
                    </div>
                    <a href="{{ route('blog.index') }}" 
                       class="inline-flex items-center gap-1.5 text-xs font-bold text-navy-deep hover:text-gold uppercase tracking-wider">
                        <span>View All</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    @foreach($latestPosts as $post)
                        <article class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-sm hover:shadow-md hover:border-gold/50 transition-all duration-300 flex flex-col group">
                            <a href="{{ route('blog.show', $post->slug) }}" class="block overflow-hidden h-36 bg-slate-100">
                                <img src="{{ $post->featured_image }}" 
                                     alt="{{ $post->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </a>
                            <div class="p-4 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="text-xs font-bold text-navy-deep font-heading leading-snug line-clamp-2 group-hover:text-gold transition-colors">
                                        <a href="{{ route('blog.show', $post->slug) }}">
                                            {{ $post->title }}
                                        </a>
                                    </h3>
                                </div>
                                <div class="mt-4 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                                    <span>{{ $post->published_at ? $post->published_at->format('d M Y') : date('d M Y') }}</span>
                                    <span class="text-gold font-bold group-hover:translate-x-1 transition-transform">→</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <!-- Right (4 cols): Quick Enquiry Box (Matching Screenshot) -->
            <div class="lg:col-span-4 bg-white rounded-3xl border border-slate-200 shadow-xl p-6 sm:p-7 flex flex-col justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-navy-deep font-heading uppercase tracking-wide mb-1">
                        Quick Enquiry
                    </h3>
                    <p class="text-xs text-slate-500 mb-5">Leave your details for direct product assistance.</p>

                    <form action="{{ route('enquiry.submit') }}" method="POST" class="space-y-3.5">
                        @csrf
                        <div>
                            <input type="text" 
                                   name="name" 
                                   required 
                                   placeholder="Your Name" 
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold bg-slate-50">
                        </div>

                        <div>
                            <input type="tel" 
                                   name="mobile" 
                                   required 
                                   pattern="[6-9][0-9]{9}" 
                                   placeholder="Mobile Number" 
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold bg-slate-50">
                        </div>

                        <div>
                            <select name="product_name" 
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold bg-slate-50">
                                <option value="">Select Product...</option>
                                @foreach($allProducts as $p)
                                    <option value="{{ $p->name }}">{{ $p->name }} ({{ $p->category->name }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <textarea name="message" 
                                      rows="3" 
                                      placeholder="Message (Optional)" 
                                      class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold bg-slate-50 resize-none"></textarea>
                        </div>

                        <button type="submit" 
                                class="w-full bg-gold hover:bg-gold-light text-navy-deep font-bold text-xs uppercase tracking-wider py-3 rounded-full shadow-md hover:shadow-lg transition-all duration-300 flex items-center justify-center gap-2">
                            <span>Send Enquiry</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </form>

                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                        <span>Direct Assistance:</span>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\WebsiteSetting::get('contact_phone', '+917001542993')) }}" class="font-bold text-navy-deep hover:text-gold transition-colors">
                            {{ \App\Models\WebsiteSetting::get('contact_phone', '+91 70015 42993') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

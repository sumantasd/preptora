<!-- PREPTORA Brand Showcase Video Modal -->
<div id="hero-video-modal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4">
    <!-- Backdrop -->
    <div id="hero-video-backdrop" class="fixed inset-0 bg-black/85 backdrop-blur-md transition-opacity"></div>

    <!-- Modal Box -->
    <div class="relative w-full max-w-4xl bg-navy-dark rounded-2xl border border-gold/40 overflow-hidden shadow-2xl z-10 animate-fade-in">
        <!-- Modal Header -->
        <div class="px-5 py-4 bg-navy-deep border-b border-slate-700/80 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="/images/brand/preptora-logo-dark.png" alt="PREPTORA" class="h-6 w-auto object-contain">
                <span class="text-xs uppercase font-bold tracking-wider text-gold">Brand Showcase • Smart Living. Pure Living.</span>
            </div>
            <button type="button" id="hero-video-close" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition-colors" aria-label="Close video">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Video Player Body -->
        <div class="relative w-full aspect-video bg-black flex items-center justify-center">
            <iframe id="hero-video-player" 
                    class="w-full h-full"
                    src="https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?enablejsapi=1" 
                    title="PREPTORA Luxury Home Appliances" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
            </iframe>
        </div>

        <!-- Modal Footer -->
        <div class="px-5 py-3.5 bg-navy-deep border-t border-slate-800 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-400">
            <span>Discover PREPTORA's engineering excellence across India.</span>
            <a href="{{ route('products.index') }}" class="text-gold font-bold hover:underline flex items-center gap-1">
                <span>Explore Appliances</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</div>

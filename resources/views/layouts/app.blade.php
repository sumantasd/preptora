<!DOCTYPE html>
<html lang="en" class="scroll-smooth scroll-pt-28 lg:scroll-pt-32">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('meta_title', \App\Models\WebsiteSetting::get('meta_default_title', 'PREPTORA | Premium Kitchen Chimneys & RO Water Purifiers'))</title>
    <meta name="description" content="@yield('meta_description', \App\Models\WebsiteSetting::get('meta_default_description', 'Discover PREPTORA premium home appliances. High-suction BLDC filterless chimneys and advanced multi-stage RO water purifiers for modern Indian homes.'))">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph Metadata -->
    <meta property="og:site_name" content="PREPTORA">
    <meta property="og:title" content="@yield('meta_title', 'PREPTORA | Premium Kitchen Chimneys & RO Water Purifiers')">
    <meta property="og:description" content="@yield('meta_description', 'Smart Living. Pure Living. Premium Kitchen Chimneys and RO Water Purifiers.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ url('/images/slides/hero-galaxy-bldc-plus-desktop.webp') }}">

    <!-- Favicon & Device Icons (Official PREPTORA P Emblem) -->
    <link rel="icon" type="image/png" sizes="32x32" href="/images/brand/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/images/brand/favicon-16x16.png">
    <link rel="icon" type="image/png" href="/images/brand/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/images/brand/apple-touch-icon.png">
    <link rel="shortcut icon" href="/favicon.ico">

    <!-- Fonts & Preload -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Structured Data (JSON-LD Organization Schema) -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "Brand",
      "name": "PREPTORA",
      "slogan": "Smart Living. Pure Living.",
      "url": "{{ url('/') }}",
      "logo": "{{ url('/images/brand/preptora-logo.png') }}",
      "description": "Premium Indian home appliance brand specializing in high-performance Kitchen Chimneys and multi-stage RO Water Purifiers."
    }
    </script>

    @stack('styles')
</head>
<body class="bg-white text-slate-800 antialiased selection:bg-gold selection:text-navy-deep flex flex-col min-h-screen">

    <!-- Header Component -->
    @include('partials.header')

    <!-- Flash Message Notification -->
    @if(session('success'))
        <div class="bg-emerald-600 text-white py-3 px-4 shadow-md relative z-30" role="alert">
            <div class="max-w-7xl mx-auto flex items-center justify-between text-xs sm:text-sm font-medium">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                    @if(session('ticket_number'))
                        <span class="font-bold underline ml-1">Ticket #: {{ session('ticket_number') }}</span>
                    @endif
                </div>
                <button type="button" onclick="this.parentElement.parentElement.remove()" class="p-1 hover:text-slate-200" aria-label="Dismiss">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-600 text-white py-3 px-4 shadow-md relative z-30" role="alert">
            <div class="max-w-7xl mx-auto flex items-center justify-between text-xs sm:text-sm font-medium">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.parentElement.remove()" class="p-1 hover:text-slate-200" aria-label="Dismiss">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        </div>
    @endif

    <!-- Main Page Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer Component -->
    @include('partials.footer')

    <!-- Quick Enquiry Modal Component -->
    @include('partials.enquiry-modal')

    <!-- Brand Video Modal Component -->
    @include('partials.video-modal')

    <!-- Floating WhatsApp Action Button -->
    @php $waNum = \App\Models\WebsiteSetting::get('contact_whatsapp', '917001542993'); @endphp
    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $waNum) }}?text=Hello%20PREPTORA,%20I%20would%20like%20to%20enquire%20about%20your%20appliances" 
       target="_blank" 
       rel="noopener noreferrer" 
       class="fixed bottom-6 right-6 z-40 w-14 h-14 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white flex items-center justify-center shadow-2xl transition-all duration-300 hover:scale-110 focus:outline-none focus:ring-4 focus:ring-emerald-300 group" 
       aria-label="Direct WhatsApp Consultation" 
       title="Chat with PREPTORA Support">
        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
        </svg>
        <span class="absolute right-16 bg-navy-dark text-white text-xs font-semibold px-3 py-1.5 rounded-lg opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity whitespace-nowrap shadow-lg border border-slate-700">
            Chat with us
        </span>
    </a>

    @stack('scripts')
</body>
</html>

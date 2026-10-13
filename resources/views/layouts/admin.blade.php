<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard') | PREPTORA Operations Portal</title>

    <!-- Favicon & Device Icons -->
    <link rel="icon" type="image/png" sizes="32x32" href="/images/brand/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/images/brand/favicon-16x16.png">
    <link rel="icon" type="image/png" href="/images/brand/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/images/brand/apple-touch-icon.png">
    <link rel="shortcut icon" href="/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="h-full flex overflow-hidden text-slate-800 antialiased font-sans">

    <!-- Admin Sidebar (Deep Navy Theme) -->
    <aside class="w-64 bg-navy-deep text-slate-300 flex-shrink-0 flex flex-col justify-between border-r border-navy-dark z-30 hidden md:flex">
        <div>
            <!-- Admin Logo Header -->
            <div class="h-20 flex items-center px-6 border-b border-navy-dark bg-navy-deep/80">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <img src="/images/brand/preptora-logo-dark.png" alt="PREPTORA Admin" class="h-9 w-auto object-contain">
                </a>
            </div>

            <!-- Navigation Links -->
            <nav class="p-4 space-y-1 overflow-y-auto max-h-[calc(100vh-140px)] text-xs font-semibold">
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-gold text-navy-deep shadow-md' : 'text-slate-300 hover:text-gold hover:bg-navy-dark' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard</span>
                </a>

                <div class="pt-3 pb-1 text-[10px] uppercase font-bold tracking-wider text-slate-500 px-3">
                    Catalogue
                </div>

                <a href="{{ route('admin.products.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->is('admin/products*') ? 'bg-gold text-navy-deep shadow-md' : 'text-slate-300 hover:text-gold hover:bg-navy-dark' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span>Products</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->is('admin/categories*') ? 'bg-gold text-navy-deep shadow-md' : 'text-slate-300 hover:text-gold hover:bg-navy-dark' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                    <span>Categories</span>
                </a>

                <a href="{{ route('admin.slides.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->is('admin/slides*') ? 'bg-gold text-navy-deep shadow-md' : 'text-slate-300 hover:text-gold hover:bg-navy-dark' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Hero Slides (3)</span>
                </a>

                <div class="pt-3 pb-1 text-[10px] uppercase font-bold tracking-wider text-slate-500 px-3">
                    CRM & Enquiries
                </div>

                <a href="{{ route('admin.enquiries.index') }}" 
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-colors {{ request()->is('admin/enquiries*') ? 'bg-gold text-navy-deep shadow-md' : 'text-slate-300 hover:text-gold hover:bg-navy-dark' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        <span>Customer Enquiries</span>
                    </div>
                    @php $newEnq = \App\Models\CustomerEnquiry::where('status', 'new')->count(); @endphp
                    @if($newEnq > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-navy-deep">{{ $newEnq }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.dealer-applications.index') }}" 
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-colors {{ request()->is('admin/dealer-applications*') ? 'bg-gold text-navy-deep shadow-md' : 'text-slate-300 hover:text-gold hover:bg-navy-dark' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span>Dealer Applications</span>
                    </div>
                    @php $newDl = \App\Models\DealerApplication::where('status', 'new')->count(); @endphp
                    @if($newDl > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-navy-deep">{{ $newDl }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.service-requests.index') }}" 
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-colors {{ request()->is('admin/service-requests*') ? 'bg-gold text-navy-deep shadow-md' : 'text-slate-300 hover:text-gold hover:bg-navy-dark' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        <span>Service Requests</span>
                    </div>
                    @php $newSr = \App\Models\ServiceRequest::where('status', 'new')->count(); @endphp
                    @if($newSr > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-navy-deep">{{ $newSr }}</span>
                    @endif
                </a>

                <div class="pt-3 pb-1 text-[10px] uppercase font-bold tracking-wider text-slate-500 px-3">
                    Content & Settings
                </div>

                <a href="{{ route('admin.blogs.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->is('admin/blogs*') ? 'bg-gold text-navy-deep shadow-md' : 'text-slate-300 hover:text-gold hover:bg-navy-dark' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <span>Blog & Guides</span>
                </a>

                <a href="{{ route('admin.faqs.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->is('admin/faqs*') ? 'bg-gold text-navy-deep shadow-md' : 'text-slate-300 hover:text-gold hover:bg-navy-dark' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>FAQs</span>
                </a>

                <a href="{{ route('admin.settings.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->is('admin/settings*') ? 'bg-gold text-navy-deep shadow-md' : 'text-slate-300 hover:text-gold hover:bg-navy-dark' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Website Settings</span>
                </a>
            </nav>
        </div>

        <!-- Sidebar Footer Admin User & Public Site Link -->
        <div class="p-4 border-t border-navy-dark bg-navy-dark/40 text-xs">
            <div class="flex items-center justify-between mb-3">
                <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-2 hover:text-gold">
                    <span class="w-7 h-7 rounded-full bg-gold/20 text-gold flex items-center justify-center font-bold">
                        A
                    </span>
                    <span class="font-medium truncate max-w-[120px]">{{ auth()->user()->name ?? 'Admin' }}</span>
                </a>
                
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="text-slate-400 hover:text-rose-400 p-1" title="Log Out">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
            <a href="{{ route('home') }}" target="_blank" class="block text-center py-1.5 rounded-lg bg-navy-dark hover:bg-navy-medium text-slate-300 hover:text-gold transition-colors text-[11px]">
                ↗ View Live Website
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        <!-- Top App Bar -->
        <header class="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="md:hidden flex-shrink-0" aria-label="Admin Home">
                    <img src="/images/brand/preptora-icon.png" alt="PREPTORA" class="h-8 w-8 object-contain">
                </a>
                <h1 class="text-lg font-bold text-navy-deep font-heading">
                    @yield('title', 'Admin Dashboard')
                </h1>
            </div>

            <div class="flex items-center gap-4 text-xs">
                <a href="{{ route('home') }}" target="_blank" class="text-slate-500 hover:text-navy-deep font-medium hidden sm:inline-block">
                    View Website ↗
                </a>
                <a href="{{ route('admin.profile.edit') }}" class="font-semibold text-slate-700 hover:text-gold flex items-center gap-1.5">
                    <span>{{ auth()->user()->name ?? 'Administrator' }}</span>
                </a>
            </div>
        </header>

        <!-- Flash Notifications -->
        @if(session('success'))
            <div class="bg-emerald-600 text-white px-6 py-2.5 text-xs font-semibold flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="p-1">✕</button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-600 text-white px-6 py-2.5 text-xs font-semibold flex items-center justify-between">
                <span>{{ session('error') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="p-1">✕</button>
            </div>
        @endif

        <!-- Scrollable Main View Container -->
        <main class="flex-1 overflow-y-auto p-6 sm:p-8">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>

@extends('layouts.app')

@section('meta_title', 'Buying Guides & Expert Articles | PREPTORA')
@section('meta_description', 'Expert appliance buying guides, maintenance best practices, and technology breakdowns for kitchen chimneys and RO purifiers.')

@section('content')
<!-- Header -->
<section class="bg-navy-deep text-white py-16 border-b border-navy-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
        <span class="text-xs font-bold uppercase tracking-widest text-gold mb-2 block">Technical Advisory</span>
        <h1 class="text-3xl sm:text-5xl font-extrabold font-heading text-white tracking-tight mb-4">
            Appliance Guides & Articles
        </h1>
        <div class="gold-divider mx-auto my-3"></div>
        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
            Unbiased engineering insights to help you select the optimal suction capacity, understand reverse osmosis science, and maintain your appliances for decades.
        </p>
    </div>
</section>

<!-- Blog Grid Section -->
<section class="py-16 bg-slate-50 min-h-[600px]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Filter and Search Toolbar -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm mb-10 flex flex-col sm:flex-row items-center justify-between gap-4">
            <!-- Categories -->
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('blog.index') }}" 
                   class="px-3.5 py-1.5 rounded-lg text-xs font-bold {{ !request('category') ? 'bg-gold text-navy-deep' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    All Topics
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('blog.index', ['category' => $cat]) }}" 
                       class="px-3.5 py-1.5 rounded-lg text-xs font-bold {{ request('category') === $cat ? 'bg-gold text-navy-deep' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <!-- Search -->
            <form method="GET" action="{{ route('blog.index') }}" class="w-full sm:w-72">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Search guides..." 
                       class="w-full px-3.5 py-1.5 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-gold text-slate-800">
            </form>
        </div>

        @if($posts->isEmpty())
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-sm max-w-lg mx-auto">
                <h3 class="text-lg font-bold text-navy-deep font-heading mb-2">No articles found</h3>
                <p class="text-xs text-slate-500 mb-4">No published articles matched your search query.</p>
                <a href="{{ route('blog.index') }}" class="btn-dark text-xs py-2 px-4">
                    Reset Filter
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($posts as $post)
                    <article class="preptora-card rounded-2xl border border-slate-200 overflow-hidden bg-white shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="relative h-48 overflow-hidden bg-slate-100">
                                <img src="{{ $post->featured_image ?? '/images/categories/kitchen-chimney-preptora.webp' }}"
                                     alt="{{ $post->title }}" 
                                     class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded bg-navy-deep text-gold text-[10px] font-bold uppercase tracking-wider">
                                    {{ $post->category }}
                                </span>
                            </div>

                            <div class="p-6">
                                <div class="text-[11px] text-slate-400 mb-2 flex items-center gap-2">
                                    <span>{{ $post->read_time }}</span>
                                    <span>•</span>
                                    <span>{{ $post->created_at->format('M d, Y') }}</span>
                                </div>
                                <h2 class="text-base font-bold text-navy-deep hover:text-gold transition-colors font-heading mb-2 line-clamp-2">
                                    <a href="{{ route('blog.show', $post->slug) }}">
                                        {{ $post->title }}
                                    </a>
                                </h2>
                                <p class="text-xs text-slate-500 line-clamp-3 leading-relaxed">
                                    {{ $post->excerpt }}
                                </p>
                            </div>
                        </div>

                        <div class="p-6 pt-0">
                            <a href="{{ route('blog.show', $post->slug) }}" class="text-xs font-bold text-navy-deep hover:text-gold transition-colors inline-flex items-center gap-1">
                                <span>Read Complete Article</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-12 flex justify-center">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
</section>
@endsection

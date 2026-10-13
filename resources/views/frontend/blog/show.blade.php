@extends('layouts.app')

@section('meta_title', $post->meta_title ?? $post->title . ' | PREPTORA Guide')
@section('meta_description', $post->meta_description ?? $post->excerpt)

@section('content')
<!-- Header & Title -->
<section class="bg-navy-deep text-white py-14 border-b border-navy-dark">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center space-x-2 text-xs text-slate-400 mb-6" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Home</a>
            <span>/</span>
            <a href="{{ route('blog.index') }}" class="hover:text-gold transition-colors">Guides</a>
            <span>/</span>
            <span class="text-gold font-medium truncate max-w-xs">{{ $post->title }}</span>
        </nav>

        <span class="inline-block px-3 py-1 rounded-full bg-gold/20 text-gold border border-gold/40 text-xs font-bold uppercase tracking-wider mb-4">
            {{ $post->category }}
        </span>

        <h1 class="text-3xl sm:text-5xl font-extrabold font-heading text-white tracking-tight leading-tight mb-4">
            {{ $post->title }}
        </h1>

        <div class="flex items-center gap-4 text-xs text-slate-400 pt-2 border-t border-slate-700/60">
            <span>By <strong class="text-white">{{ $post->author }}</strong></span>
            <span>•</span>
            <span>{{ $post->read_time }}</span>
            <span>•</span>
            <span>{{ $post->published_at ? $post->published_at->format('M d, Y') : $post->created_at->format('M d, Y') }}</span>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Featured Image -->
        @if($post->featured_image)
            <div class="rounded-3xl overflow-hidden mb-12 shadow-lg max-h-[440px] bg-slate-100">
                <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <!-- Article Lead / Excerpt -->
        <div class="text-base sm:text-lg text-slate-700 font-medium leading-relaxed mb-8 pb-8 border-b border-slate-200">
            {{ $post->excerpt }}
        </div>

        <!-- Main Body HTML Content -->
        <div class="prose prose-slate max-w-none text-slate-700 text-sm leading-relaxed space-y-6">
            {!! $post->content !!}
        </div>

        <!-- Help / Consultation Box -->
        <div class="my-12 p-8 rounded-3xl bg-slate-50 border border-slate-200 text-center">
            <h3 class="text-lg font-bold font-heading text-navy-deep mb-2">
                Need Help Selecting the Right Appliance?
            </h3>
            <p class="text-xs text-slate-600 mb-6 max-w-md mx-auto">
                Our application engineers provide free advice on kitchen duct calculations, suction requirements, and raw water TDS analysis.
            </p>
            <button type="button" data-open-enquiry class="btn-gold text-xs py-2.5 px-6">
                Request Free Guidance Callback
            </button>
        </div>

        <!-- Related Articles -->
        @if($relatedPosts->isNotEmpty())
            <div class="pt-12 border-t border-slate-200">
                <h3 class="text-xl font-bold font-heading text-navy-deep mb-6">
                    Related Buying Guides
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach($relatedPosts as $rel)
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col justify-between">
                            <div>
                                <span class="text-[10px] font-bold text-gold uppercase tracking-wider block mb-1">
                                    {{ $rel->category }}
                                </span>
                                <h4 class="text-xs font-bold text-navy-deep hover:text-gold line-clamp-2 mb-2 font-heading">
                                    <a href="{{ route('blog.show', $rel->slug) }}">{{ $rel->title }}</a>
                                </h4>
                            </div>
                            <a href="{{ route('blog.show', $rel->slug) }}" class="text-[11px] font-bold text-navy-deep hover:text-gold pt-2 border-t border-slate-200">
                                Read Guide →
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

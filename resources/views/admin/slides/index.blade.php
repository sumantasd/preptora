@extends('layouts.admin')

@section('title', 'Homepage Hero Slides (3)')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold font-heading text-navy-deep">Hero Slides Configuration</h2>
            <p class="text-xs text-slate-500">Configure the exactly THREE mandated hero carousel slides, headlines, buttons, and visual banners.</p>
        </div>
        <a href="{{ route('home') }}" target="_blank" class="btn-dark text-xs py-2 px-3">
            👁 View Live Slides
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @foreach($slides as $slide)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between">
                <div>
                    <!-- Slide Preview Container -->
                    <div class="relative h-48 bg-navy-deep overflow-hidden">
                        <img src="{{ $slide->image_path }}" alt="{{ $slide->headline }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-navy-deep/60"></div>
                        <div class="absolute top-3 left-3 flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded bg-navy-dark border border-gold/40 text-gold text-[10px] font-bold uppercase">
                                Slide #{{ $slide->slide_order }}
                            </span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $slide->theme === 'blue' ? 'bg-sky-900 text-sky-200' : 'bg-slate-800 text-slate-200' }}">
                                {{ $slide->theme }} theme
                            </span>
                        </div>
                    </div>

                    <div class="p-6">
                        <span class="text-[10px] font-bold text-gold uppercase tracking-wider block mb-1">
                            {{ $slide->badge }}
                        </span>
                        <h3 class="text-base font-bold font-heading text-navy-deep mb-2 line-clamp-2">
                            {!! strip_tags($slide->headline) !!}
                        </h3>
                        <p class="text-xs text-slate-500 line-clamp-3 mb-4 leading-relaxed">
                            {{ $slide->supporting_text }}
                        </p>

                        <!-- Highlights -->
                        @if(!empty($slide->features))
                            <div class="flex flex-wrap gap-1.5 mb-4">
                                @foreach($slide->features as $feat)
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-[10px] font-medium text-slate-700">
                                        {{ $feat }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <div class="text-[11px] text-slate-500 space-y-1 pt-3 border-t border-slate-100">
                            <div>Primary CTA: <strong class="text-slate-800">{{ $slide->primary_button_text }}</strong> → <span class="font-mono text-slate-400">{{ $slide->primary_button_url }}</span></div>
                            @if($slide->secondary_button_text)
                                <div>Secondary CTA: <strong class="text-slate-800">{{ $slide->secondary_button_text }}</strong> → <span class="font-mono text-slate-400">{{ $slide->secondary_button_url }}</span></div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="p-6 pt-0 flex items-center justify-between border-t border-slate-100 mt-4">
                    <form method="POST" action="{{ route('admin.slides.toggle-status', $slide->id) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-2.5 py-1 rounded text-[10px] font-bold uppercase {{ $slide->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                            {{ $slide->is_active ? 'Active' : 'Disabled' }}
                        </button>
                    </form>

                    <a href="{{ route('admin.slides.edit', $slide->id) }}" class="btn-gold text-xs py-1.5 px-4">
                        Edit Slide Content
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

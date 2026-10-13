@extends('layouts.app')

@section('meta_title', 'Download Product Brochures & User Manuals | PREPTORA')
@section('meta_description', 'Download official product catalogues, technical specification sheets, and installation manuals for PREPTORA kitchen appliances.')

@section('content')
<!-- Header -->
<section class="bg-navy-deep text-white py-16 border-b border-navy-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
        <span class="text-xs font-bold uppercase tracking-widest text-gold mb-2 block">Technical Literature</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold font-heading text-white tracking-tight mb-4">
            Download Brochures & Manuals
        </h1>
        <div class="gold-divider mx-auto my-3"></div>
        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
            Detailed dimensions, ducting guidelines, installation drawings, and warranty registrations available for instant viewing and download.
        </p>
    </div>
</section>

<!-- Brochures Grid -->
<section class="py-16 bg-slate-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($products as $prod)
                <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="px-2.5 py-1 rounded bg-slate-100 text-[10px] font-mono font-bold text-slate-600 uppercase">
                                {{ $prod->model_code }}
                            </span>
                            <span class="text-[10px] font-bold text-gold uppercase tracking-wider">
                                {{ $prod->category->name }}
                            </span>
                        </div>

                        <div class="h-32 flex items-center justify-center bg-slate-50 rounded-xl mb-4 p-2">
                            <img src="{{ $prod->display_image }}" alt="{{ $prod->name }}" class="max-h-28 w-auto object-contain">
                        </div>

                        <h3 class="font-bold text-sm text-navy-deep font-heading mb-1 line-clamp-1">
                            {{ $prod->name }}
                        </h3>
                        <p class="text-xs text-slate-500 line-clamp-2 mb-4">
                            {{ $prod->short_description }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        @if($prod->brochure_file)
                            <a href="{{ $prod->brochure_file }}" download class="btn-dark text-xs py-2 px-3 w-full justify-center">
                                Download Brochure (PDF)
                            </a>
                        @else
                            <button type="button" 
                                    data-open-enquiry 
                                    data-enquiry-cat="{{ $prod->category->name }}" 
                                    data-enquiry-model="{{ $prod->model_code }}"
                                    data-enquiry-name="{{ $prod->name }}"
                                    class="btn-gold text-xs py-2 px-3 w-full justify-center">
                                Request Digital Specsheet
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

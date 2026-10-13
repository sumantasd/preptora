@extends('layouts.app')

@section('meta_title', 'Frequently Asked Questions (FAQs) | PREPTORA')
@section('meta_description', 'Clear answers to common questions about kitchen chimneys, suction capacities, filterless auto-clean, RO water purification, and warranty.')

@section('content')
<!-- Header -->
<section class="bg-navy-deep text-white py-16 border-b border-navy-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
        <span class="text-xs font-bold uppercase tracking-widest text-gold mb-2 block">Help & Knowledge Base</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold font-heading text-white tracking-tight mb-4">
            Frequently Asked Questions
        </h1>
        <div class="gold-divider mx-auto my-3"></div>
        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
            Everything you need to know about choosing, installing, operating, and servicing your PREPTORA appliances.
        </p>
    </div>
</section>

<!-- FAQs Body -->
<section class="py-16 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        @foreach($faqs as $categoryName => $faqList)
            <div class="space-y-4">
                <div class="flex items-center gap-2.5 pb-2 border-b border-slate-200">
                    <span class="w-2.5 h-2.5 rounded-full bg-gold"></span>
                    <h2 class="text-lg font-bold font-heading text-navy-deep uppercase tracking-wider">
                        {{ $categoryName }}
                    </h2>
                </div>

                <div class="space-y-3">
                    @foreach($faqList as $faq)
                        <div class="faq-accordion-item rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-sm">
                            <button type="button" class="faq-question-btn w-full p-5 text-left flex items-center justify-between gap-4 font-semibold text-xs sm:text-sm text-navy-deep hover:text-gold transition-colors focus:outline-none">
                                <span>{{ $faq->question }}</span>
                                <svg class="faq-icon w-4 h-4 text-slate-400 transition-transform duration-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div class="faq-answer-body hidden px-5 pb-5 pt-0 text-xs text-slate-600 leading-relaxed border-t border-slate-100">
                                <p class="pt-3">{{ $faq->answer }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <!-- Still have questions banner -->
        <div class="p-8 rounded-3xl bg-navy-deep text-white border border-gold/30 text-center space-y-4">
            <h3 class="text-xl font-bold font-heading text-white">Still Have Questions?</h3>
            <p class="text-xs text-slate-300 max-w-md mx-auto">
                Our support team is available Monday to Saturday to answer your technical and purchasing inquiries.
            </p>
            <div class="pt-2 flex justify-center gap-4">
                <button type="button" data-open-enquiry class="btn-gold text-xs py-2.5 px-5">
                    Ask an Engineer
                </button>
                <a href="{{ route('contact.index') }}" class="btn-outline-gold text-xs py-2.5 px-5">
                    Contact Details
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

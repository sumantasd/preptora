@extends('layouts.admin')

@section('title', 'Operations Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Top Stats Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Products Stat -->
        <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-1">Products Catalogue</span>
                <span class="text-3xl font-extrabold text-navy-deep font-heading">{{ $stats['products_count'] }}</span>
                <span class="text-xs text-slate-400 block mt-1">Across {{ $stats['categories_count'] }} categories</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-navy-dark text-gold flex items-center justify-center font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
        </div>

        <!-- Customer Enquiries Stat -->
        <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-1">Customer Enquiries</span>
                <span class="text-3xl font-extrabold text-navy-deep font-heading">{{ $stats['enquiries_count'] }}</span>
                <span class="text-xs text-amber-600 font-bold block mt-1">{{ $stats['enquiries_new'] }} pending follow-up</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            </div>
        </div>

        <!-- Dealer Applications Stat -->
        <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-1">Dealer Applications</span>
                <span class="text-3xl font-extrabold text-navy-deep font-heading">{{ $stats['dealer_apps_count'] }}</span>
                <span class="text-xs text-emerald-600 font-bold block mt-1">{{ $stats['dealer_apps_new'] }} new applications</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
        </div>

        <!-- Service Requests Stat -->
        <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-1">Service Requests</span>
                <span class="text-3xl font-extrabold text-navy-deep font-heading">{{ $stats['service_reqs_count'] }}</span>
                <span class="text-xs text-sky-600 font-bold block mt-1">{{ $stats['service_reqs_new'] }} pending assignment</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </div>
        </div>
    </div>

    <!-- Quick Operations Toolbar -->
    <div class="p-6 rounded-2xl bg-navy-deep text-white shadow-lg flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold font-heading text-white">Management Shortcuts</h2>
            <p class="text-xs text-slate-300">Quickly add or configure core website assets and banners.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.products.create') }}" class="btn-gold text-xs py-2 px-4">
                + Add New Product
            </a>
            <a href="{{ route('admin.slides.index') }}" class="btn-outline-gold text-xs py-2 px-4">
                Configure 3 Hero Slides
            </a>
            <a href="{{ route('admin.blogs.create') }}" class="btn-dark text-xs py-2 px-4 border border-slate-700">
                + Add Buying Guide
            </a>
            <a href="{{ route('admin.settings.index') }}" class="btn-dark text-xs py-2 px-4 border border-slate-700">
                Website Settings
            </a>
        </div>
    </div>

    <!-- Recent Data Tables Grid (2 cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Customer Enquiries -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-bold font-heading text-navy-deep uppercase tracking-wider">
                    Recent Customer Enquiries
                </h3>
                <a href="{{ route('admin.enquiries.index') }}" class="text-xs font-bold text-navy-deep hover:text-gold">
                    View All →
                </a>
            </div>

            @if($recentEnquiries->isEmpty())
                <p class="text-xs text-slate-400 py-4 text-center">No customer enquiries logged yet.</p>
            @else
                <div class="divide-y divide-slate-100 text-xs">
                    @foreach($recentEnquiries as $enq)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div>
                                <span class="font-bold text-navy-deep block">{{ $enq->name }} ({{ $enq->mobile }})</span>
                                <span class="text-slate-500">{{ $enq->product_category ?? 'General' }} • {{ $enq->city ?? 'Location N/A' }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $enq->status === 'new' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                    {{ $enq->status }}
                                </span>
                                <a href="{{ route('admin.enquiries.show', $enq->id) }}" class="text-navy-deep hover:text-gold font-bold">
                                    Details
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Recent Service Requests -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-bold font-heading text-navy-deep uppercase tracking-wider">
                    Recent Service Requests
                </h3>
                <a href="{{ route('admin.service-requests.index') }}" class="text-xs font-bold text-navy-deep hover:text-gold">
                    View All →
                </a>
            </div>

            @if($recentServiceReqs->isEmpty())
                <p class="text-xs text-slate-400 py-4 text-center">No service requests logged yet.</p>
            @else
                <div class="divide-y divide-slate-100 text-xs">
                    @foreach($recentServiceReqs as $sr)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div>
                                <span class="font-bold text-navy-deep block">#{{ $sr->ticket_number }} — {{ $sr->name }}</span>
                                <span class="text-slate-500">{{ $sr->product_category }} • {{ $sr->city }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $sr->status === 'new' ? 'bg-amber-100 text-amber-800' : 'bg-sky-100 text-sky-800' }}">
                                    {{ $sr->status }}
                                </span>
                                <a href="{{ route('admin.service-requests.show', $sr->id) }}" class="text-navy-deep hover:text-gold font-bold">
                                    Manage
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Dealer Applications & Active Products -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Dealer Applications -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-bold font-heading text-navy-deep uppercase tracking-wider">
                    Recent Dealer Applications
                </h3>
                <a href="{{ route('admin.dealer-applications.index') }}" class="text-xs font-bold text-navy-deep hover:text-gold">
                    View All →
                </a>
            </div>

            @if($recentDealerApps->isEmpty())
                <p class="text-xs text-slate-400 py-4 text-center">No dealer applications yet.</p>
            @else
                <div class="divide-y divide-slate-100 text-xs">
                    @foreach($recentDealerApps as $da)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div>
                                <span class="font-bold text-navy-deep block">{{ $da->business_name }} ({{ $da->full_name }})</span>
                                <span class="text-slate-500">{{ $da->city }}, {{ $da->state }} • {{ $da->business_type }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $da->status === 'new' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                    {{ $da->status }}
                                </span>
                                <a href="{{ route('admin.dealer-applications.show', $da->id) }}" class="text-navy-deep hover:text-gold font-bold">
                                    View
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Featured Products Quick Glance -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-bold font-heading text-navy-deep uppercase tracking-wider">
                    Featured Storefront Products
                </h3>
                <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-navy-deep hover:text-gold">
                    All Products →
                </a>
            </div>

            <div class="divide-y divide-slate-100 text-xs">
                @foreach($featuredProducts as $fp)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <img src="{{ $fp->display_image }}" alt="{{ $fp->name }}" class="w-9 h-9 object-contain bg-slate-50 rounded-lg p-1">
                            <div>
                                <span class="font-bold text-navy-deep block">{{ $fp->name }}</span>
                                <span class="text-slate-500 font-mono">{{ $fp->model_code }} • {{ $fp->formatted_price ?? 'N/A' }}</span>
                            </div>
                        </div>
                        <a href="{{ route('admin.products.edit', $fp->id) }}" class="text-navy-deep hover:text-gold font-bold">
                            Edit
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

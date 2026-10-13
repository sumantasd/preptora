@extends('layouts.admin')

@section('title', 'Customer Enquiries')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-heading text-navy-deep">Customer Inquiries</h2>
            <p class="text-xs text-slate-500">Track and follow up on customer product inquiries from website forms.</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.enquiries.index') }}" class="w-full sm:w-72">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customer, mobile, model..." class="w-full px-3.5 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-gold text-slate-800">
        </form>

        <form method="GET" action="{{ route('admin.enquiries.index') }}">
            <select name="status" onchange="this.form.submit()" class="py-2 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700">
                <option value="">All Statuses</option>
                <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>New (Uncontacted)</option>
                <option value="contacted" {{ request('status') === 'contacted' ? 'selected' : '' }}>Contacted</option>
                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
            </select>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Date</th>
                        <th class="py-3.5 px-4">Customer</th>
                        <th class="py-3.5 px-4">Contact</th>
                        <th class="py-3.5 px-4">Appliance / Model</th>
                        <th class="py-3.5 px-4">City</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($enquiries as $enq)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3 px-4 text-slate-500 whitespace-nowrap">
                                {{ $enq->created_at->format('M d, Y') }}
                            </td>
                            <td class="py-3 px-4 font-bold text-navy-deep">
                                {{ $enq->name }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-mono text-slate-800 block">{{ $enq->mobile }}</span>
                                @if($enq->email)
                                    <span class="text-slate-400 text-[11px] block">{{ $enq->email }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-semibold text-slate-800 block">{{ $enq->product_name ?? $enq->product_category }}</span>
                                @if($enq->product_model)
                                    <span class="font-mono text-[11px] text-gold font-bold block">{{ $enq->product_model }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                {{ $enq->city ?? '—' }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase 
                                    @if($enq->status === 'new') bg-amber-100 text-amber-800
                                    @elseif($enq->status === 'contacted') bg-sky-100 text-sky-800
                                    @elseif($enq->status === 'in_progress') bg-indigo-100 text-indigo-800
                                    @else bg-emerald-100 text-emerald-800 @endif">
                                    {{ $enq->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.enquiries.show', $enq->id) }}" class="btn-dark text-[11px] py-1.5 px-3">
                                    View & Follow Up
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">
                                No enquiries logged matching current filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200">
            {{ $enquiries->links() }}
        </div>
    </div>
</div>
@endsection

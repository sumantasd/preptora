@extends('layouts.admin')

@section('title', 'Service Requests')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-xl font-bold font-heading text-navy-deep">Service Tickets & Maintenance</h2>
        <p class="text-xs text-slate-500">Track appliance repair, installation, and filter replacement tickets.</p>
    </div>

    <!-- Toolbar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.service-requests.index') }}" class="w-full sm:w-72">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ticket #, customer, mobile..." class="w-full px-3.5 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-gold text-slate-800">
        </form>

        <form method="GET" action="{{ route('admin.service-requests.index') }}">
            <select name="status" onchange="this.form.submit()" class="py-2 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700">
                <option value="">All Statuses</option>
                <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>New</option>
                <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Ticket #</th>
                        <th class="py-3.5 px-4">Date</th>
                        <th class="py-3.5 px-4">Customer</th>
                        <th class="py-3.5 px-4">Contact</th>
                        <th class="py-3.5 px-4">Appliance</th>
                        <th class="py-3.5 px-4">City / Pincode</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($requests as $sr)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-navy-deep whitespace-nowrap">
                                #{{ $sr->ticket_number }}
                            </td>
                            <td class="py-3 px-4 text-slate-500 whitespace-nowrap">
                                {{ $sr->created_at->format('M d, Y') }}
                            </td>
                            <td class="py-3 px-4 font-bold text-slate-800">
                                {{ $sr->name }}
                            </td>
                            <td class="py-3 px-4 font-mono">
                                {{ $sr->mobile }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-semibold text-slate-800 block">{{ $sr->product_category }}</span>
                                @if($sr->model_number)
                                    <span class="text-[11px] text-slate-500 block">{{ $sr->model_number }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                {{ $sr->city }} {{ $sr->pincode ? '(' . $sr->pincode . ')' : '' }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase 
                                    @if($sr->status === 'new') bg-amber-100 text-amber-800
                                    @elseif($sr->status === 'scheduled') bg-sky-100 text-sky-800
                                    @elseif($sr->status === 'in_progress') bg-indigo-100 text-indigo-800
                                    @elseif($sr->status === 'completed') bg-emerald-100 text-emerald-800
                                    @else bg-rose-100 text-rose-800 @endif">
                                    {{ $sr->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('admin.service-requests.show', $sr->id) }}" class="btn-dark text-[11px] py-1.5 px-3">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">
                                No service tickets found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200">
            {{ $requests->links() }}
        </div>
    </div>
</div>
@endsection

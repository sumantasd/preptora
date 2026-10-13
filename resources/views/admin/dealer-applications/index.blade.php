@extends('layouts.admin')

@section('title', 'Dealer Applications')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-xl font-bold font-heading text-navy-deep">Dealership & Distribution Inquiries</h2>
        <p class="text-xs text-slate-500">Review business applications from kitchen showrooms, distributors, and retailers.</p>
    </div>

    <!-- Toolbar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.dealer-applications.index') }}" class="w-full sm:w-72">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search business, owner, city..." class="w-full px-3.5 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-gold text-slate-800">
        </form>

        <form method="GET" action="{{ route('admin.dealer-applications.index') }}">
            <select name="status" onchange="this.form.submit()" class="py-2 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700">
                <option value="">All Statuses</option>
                <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>New</option>
                <option value="reviewing" {{ request('status') === 'reviewing' ? 'selected' : '' }}>Under Review</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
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
                        <th class="py-3.5 px-4">Business / Firm</th>
                        <th class="py-3.5 px-4">Applicant</th>
                        <th class="py-3.5 px-4">Contact</th>
                        <th class="py-3.5 px-4">Location</th>
                        <th class="py-3.5 px-4">Business Type</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($applications as $app)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3 px-4 text-slate-500 whitespace-nowrap">
                                {{ $app->created_at->format('M d, Y') }}
                            </td>
                            <td class="py-3 px-4 font-bold text-navy-deep">
                                {{ $app->business_name }}
                            </td>
                            <td class="py-3 px-4 font-medium text-slate-700">
                                {{ $app->full_name }}
                            </td>
                            <td class="py-3 px-4 font-mono">
                                {{ $app->mobile }}
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                {{ $app->city }}, {{ $app->state }}
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                {{ $app->business_type }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase 
                                    @if($app->status === 'new') bg-amber-100 text-amber-800
                                    @elseif($app->status === 'reviewing') bg-sky-100 text-sky-800
                                    @elseif($app->status === 'approved') bg-emerald-100 text-emerald-800
                                    @else bg-rose-100 text-rose-800 @endif">
                                    {{ $app->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('admin.dealer-applications.show', $app->id) }}" class="btn-dark text-[11px] py-1.5 px-3">
                                    Review
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">
                                No dealer applications found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200">
            {{ $applications->links() }}
        </div>
    </div>
</div>
@endsection

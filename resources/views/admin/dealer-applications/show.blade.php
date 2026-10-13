@extends('layouts.admin')

@section('title', 'Application: ' . $application->business_name)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold font-heading text-navy-deep">{{ $application->business_name }}</h2>
            <p class="text-xs text-slate-500">Applicant: {{ $application->full_name }} • Received on {{ $application->created_at->format('M d, Y') }}</p>
        </div>
        <a href="{{ route('admin.dealer-applications.index') }}" class="btn-dark text-xs py-2 px-3">
            ← Back to Applications
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-6 text-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pb-6 border-b border-slate-100">
            <div>
                <span class="text-slate-400 block mb-1">Owner / Decision Maker</span>
                <span class="text-base font-bold text-navy-deep">{{ $application->full_name }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">Mobile Phone</span>
                <a href="tel:{{ $application->mobile }}" class="text-base font-bold text-navy-deep hover:text-gold font-mono">{{ $application->mobile }}</a>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">Email Address</span>
                <span class="text-slate-700 font-medium">{{ $application->email }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">Territory / Location</span>
                <span class="text-slate-700 font-medium">{{ $application->city }}, {{ $application->state }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pb-6 border-b border-slate-100">
            <div>
                <span class="text-slate-400 block mb-1">Business Nature</span>
                <span class="font-bold text-navy-deep">{{ $application->business_type }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">Existing Appliance Brands Handled</span>
                <span class="text-slate-700 font-medium">{{ $application->current_brands ?? 'None listed' }}</span>
            </div>
        </div>

        <div>
            <span class="text-slate-400 block mb-1">Showroom & Distribution Details</span>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-800 leading-relaxed">
                {{ $application->message ?? 'No additional comments.' }}
            </div>
        </div>

        <!-- Status update form -->
        <div class="pt-6 border-t border-slate-100">
            <h3 class="text-sm font-bold uppercase tracking-wider text-navy-deep mb-3 font-heading">
                Update Status & Review Notes
            </h3>

            <form method="POST" action="{{ route('admin.dealer-applications.update-status', $application->id) }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Application Status</label>
                    <select name="status" class="w-full sm:w-60 px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                        <option value="new" {{ $application->status === 'new' ? 'selected' : '' }}>New</option>
                        <option value="reviewing" {{ $application->status === 'reviewing' ? 'selected' : '' }}>Under Review</option>
                        <option value="approved" {{ $application->status === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ $application->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Commercial Notes / Agreement Terms</label>
                    <textarea name="admin_notes" rows="3" placeholder="Trade margin offered: 28%... territory assigned: Jaipur North..." class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">{{ $application->admin_notes }}</textarea>
                </div>

                <button type="submit" class="btn-gold text-xs py-2 px-5">
                    Save Dealer Status
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

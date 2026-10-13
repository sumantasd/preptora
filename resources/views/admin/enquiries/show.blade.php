@extends('layouts.admin')

@section('title', 'Enquiry #' . $enquiry->id . ' — ' . $enquiry->name)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold font-heading text-navy-deep">Customer Enquiry Details</h2>
            <p class="text-xs text-slate-500">Logged on {{ $enquiry->created_at->format('M d, Y h:i A') }}</p>
        </div>
        <a href="{{ route('admin.enquiries.index') }}" class="btn-dark text-xs py-2 px-3">
            ← Back to Enquiries
        </a>
    </div>

    <!-- Details Card -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pb-6 border-b border-slate-100 text-xs">
            <div>
                <span class="text-slate-400 block mb-1">Customer Full Name</span>
                <span class="text-base font-bold text-navy-deep">{{ $enquiry->name }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">Mobile Contact</span>
                <a href="tel:{{ $enquiry->mobile }}" class="text-base font-bold text-navy-deep hover:text-gold font-mono">{{ $enquiry->mobile }}</a>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">Email Address</span>
                <span class="text-slate-700 font-medium">{{ $enquiry->email ?? 'Not provided' }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">City / Region</span>
                <span class="text-slate-700 font-medium">{{ $enquiry->city ?? 'Not provided' }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pb-6 border-b border-slate-100 text-xs">
            <div>
                <span class="text-slate-400 block mb-1">Requested Appliance</span>
                <span class="font-bold text-navy-deep">{{ $enquiry->product_name ?? $enquiry->product_category }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">Model Code</span>
                <span class="font-mono font-bold text-gold">{{ $enquiry->product_model ?? 'General' }}</span>
            </div>
        </div>

        <div>
            <span class="text-slate-400 text-xs block mb-1">Customer Message / Requirements</span>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 leading-relaxed">
                {{ $enquiry->message }}
            </div>
        </div>

        <!-- Follow-up Status Form -->
        <div class="pt-6 border-t border-slate-100">
            <h3 class="text-sm font-bold uppercase tracking-wider text-navy-deep mb-3 font-heading">
                Update Follow-up Status & Admin Notes
            </h3>

            <form method="POST" action="{{ route('admin.enquiries.update-status', $enquiry->id) }}" class="space-y-4 text-xs">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Enquiry Status</label>
                    <select name="status" class="w-full sm:w-60 px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                        <option value="new" {{ $enquiry->status === 'new' ? 'selected' : '' }}>New (Uncontacted)</option>
                        <option value="contacted" {{ $enquiry->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                        <option value="in_progress" {{ $enquiry->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="resolved" {{ $enquiry->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Internal Admin Notes / Action Taken</label>
                    <textarea name="admin_notes" rows="3" placeholder="Called customer on date... assigned dealer in Jaipur... quote provided..." class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">{{ $enquiry->admin_notes }}</textarea>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <button type="submit" class="btn-gold text-xs py-2 px-5">
                        Save Status & Notes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Service Ticket: #' . $serviceRequest->ticket_number)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold font-heading text-navy-deep">Ticket #{{ $serviceRequest->ticket_number }}</h2>
            <p class="text-xs text-slate-500">Customer: {{ $serviceRequest->name }} • Created {{ $serviceRequest->created_at->format('M d, Y h:i A') }}</p>
        </div>
        <a href="{{ route('admin.service-requests.index') }}" class="btn-dark text-xs py-2 px-3">
            ← Back to Tickets
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-6 text-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pb-6 border-b border-slate-100">
            <div>
                <span class="text-slate-400 block mb-1">Customer Full Name</span>
                <span class="text-base font-bold text-navy-deep">{{ $serviceRequest->name }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">Mobile Contact</span>
                <a href="tel:{{ $serviceRequest->mobile }}" class="text-base font-bold text-navy-deep hover:text-gold font-mono">{{ $serviceRequest->mobile }}</a>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">Email Address</span>
                <span class="text-slate-700 font-medium">{{ $serviceRequest->email ?? 'Not provided' }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">Location / Pin Code</span>
                <span class="text-slate-700 font-medium">{{ $serviceRequest->city }} ({{ $serviceRequest->pincode ?? 'N/A' }})</span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pb-6 border-b border-slate-100">
            <div>
                <span class="text-slate-400 block mb-1">Appliance Category</span>
                <span class="font-bold text-navy-deep">{{ $serviceRequest->product_category }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">Model Number</span>
                <span class="font-mono font-bold text-gold">{{ $serviceRequest->model_number ?? 'Not specified' }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">Date of Purchase</span>
                <span class="text-slate-700 font-medium">{{ $serviceRequest->purchase_date ? $serviceRequest->purchase_date->format('M d, Y') : 'N/A' }}</span>
            </div>
        </div>

        @if($serviceRequest->address)
            <div>
                <span class="text-slate-400 block mb-1">Service Address</span>
                <p class="text-slate-700 font-medium">{{ $serviceRequest->address }}</p>
            </div>
        @endif

        <div>
            <span class="text-slate-400 block mb-1">Customer Reported Issue / Service Requirement</span>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-800 leading-relaxed">
                {{ $serviceRequest->issue_description }}
            </div>
        </div>

        <!-- Status update form -->
        <div class="pt-6 border-t border-slate-100">
            <h3 class="text-sm font-bold uppercase tracking-wider text-navy-deep mb-3 font-heading">
                Update Service Status & Assign Technician
            </h3>

            <form method="POST" action="{{ route('admin.service-requests.update-status', $serviceRequest->id) }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Ticket Status</label>
                    <select name="status" class="w-full sm:w-60 px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                        <option value="new" {{ $serviceRequest->status === 'new' ? 'selected' : '' }}>New</option>
                        <option value="scheduled" {{ $serviceRequest->status === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="in_progress" {{ $serviceRequest->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed" {{ $serviceRequest->status === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $serviceRequest->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Technician Assignment / Dispatch Notes</label>
                    <textarea name="admin_notes" rows="3" placeholder="Assigned to technician Rajesh (ph: 9812345678) for Thursday 11 AM..." class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">{{ $serviceRequest->admin_notes }}</textarea>
                </div>

                <button type="submit" class="btn-blue text-xs py-2 px-5">
                    Update Service Ticket
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

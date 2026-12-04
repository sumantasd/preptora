@extends('layouts.app')

@section('meta_title', 'Book Service & Support Request | PREPTORA')
@section('meta_description', 'Log a service or maintenance appointment for your PREPTORA kitchen chimney or RO water purifier. Instant tracking ticket generated.')

@section('content')
<!-- Header Banner -->
<section class="relative bg-navy-deep text-white py-16 lg:py-24 border-b border-navy-dark overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="/images/banners/service-technician-preptora.webp" alt="PREPTORA Certified Service Technician" width="1200" height="675" class="w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-gradient-to-r from-navy-deep via-navy-deep/90 to-navy-dark/95"></div>
    </div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
        <span class="inline-block px-3 py-1 rounded-full bg-gold/20 text-gold border border-gold/40 text-xs font-bold uppercase tracking-wider mb-3">
            Authorized Service Portal
        </span>
        <h1 class="text-3xl sm:text-5xl font-extrabold font-heading text-white tracking-tight mb-4">
            Book Appliance Service Request
        </h1>
        <div class="gold-divider mx-auto my-3"></div>
        <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
            Register your installation, periodic maintenance, or repair ticket. Our certified service technicians will confirm appointment timing.
        </p>
    </div>
</section>

<!-- Form & Instructions Section -->
<section class="py-16 bg-slate-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Service Notice -->
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs mb-8 flex items-start gap-3">
            <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div>
                <strong>Service Availability Notice:</strong> On-site technician visits are scheduled based on service center coverage in your municipal pin code. For remote areas, our engineering team provides phone diagnostic guidance and direct parts dispatch.
            </div>
        </div>

        <div class="bg-white p-8 sm:p-12 rounded-3xl border border-slate-200 shadow-xl">
            <div class="mb-8">
                <h2 class="text-2xl font-bold font-heading text-navy-deep mb-2">
                    Service Ticket Details
                </h2>
                <p class="text-xs text-slate-500">
                    Fields marked with an asterisk (*) are mandatory to generate your service ticket.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('support.service-request.store') }}" class="space-y-6 text-xs">
                @csrf

                <!-- Personal Information -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block font-medium text-slate-700 mb-1.5">Full Customer Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. Ananya Verma" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                    </div>

                    <div>
                        <label for="mobile" class="block font-medium text-slate-700 mb-1.5">Contact Mobile Number *</label>
                        <input type="tel" id="mobile" name="mobile" value="{{ old('mobile') }}" required pattern="[6-9][0-9]{9}" placeholder="10-digit mobile" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="email" class="block font-medium text-slate-700 mb-1.5">Email Address (Optional)</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="ananya@example.com" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                    </div>

                    <div>
                        <label for="product_category" class="block font-medium text-slate-700 mb-1.5">Appliance Category *</label>
                        <select id="product_category" name="product_category" required class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                            <option value="Kitchen Chimney" {{ old('product_category') === 'Kitchen Chimney' ? 'selected' : '' }}>Kitchen Chimney</option>
                            <option value="RO Water Purifier" {{ old('product_category') === 'RO Water Purifier' ? 'selected' : '' }}>RO Water Purifier</option>
                            <option value="Other Appliance" {{ old('product_category') === 'Other Appliance' ? 'selected' : '' }}>Other Appliance</option>
                        </select>
                    </div>
                </div>

                <!-- Product Details -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="model_number" class="block font-medium text-slate-700 mb-1.5">Model Code / Name (if known)</label>
                        <input type="text" id="model_number" name="model_number" value="{{ old('model_number') }}" placeholder="e.g. PRP-CH-GLX90 or PRP-RO-AQ10" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                    </div>

                    <div>
                        <label for="purchase_date" class="block font-medium text-slate-700 mb-1.5">Approx. Date of Purchase (if applicable)</label>
                        <input type="date" id="purchase_date" name="purchase_date" value="{{ old('purchase_date') }}" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                    </div>
                </div>

                <!-- Address Information -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div class="sm:col-span-2">
                        <label for="address" class="block font-medium text-slate-700 mb-1.5">Installation / Service Address</label>
                        <input type="text" id="address" name="address" value="{{ old('address') }}" placeholder="Flat / House No., Street, Building" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                    </div>

                    <div>
                        <label for="city" class="block font-medium text-slate-700 mb-1.5">City *</label>
                        <input type="text" id="city" name="city" value="{{ old('city') }}" required placeholder="e.g. Bengaluru" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                    </div>
                </div>

                <div class="w-full sm:w-1/3">
                    <label for="pincode" class="block font-medium text-slate-700 mb-1.5">6-Digit Pin Code</label>
                    <input type="text" id="pincode" name="pincode" value="{{ old('pincode') }}" pattern="[0-9]{6}" placeholder="e.g. 560034" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                </div>

                <!-- Issue Description -->
                <div>
                    <label for="issue_description" class="block font-medium text-slate-700 mb-1.5">Nature of Service / Issue Description *</label>
                    <textarea id="issue_description" name="issue_description" rows="4" required placeholder="Please describe the requirement (e.g. New chimney duct installation, low water flow from RO purifier, unusual sound, routine filter check)..." class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">{{ old('issue_description') }}</textarea>
                </div>

                <div class="pt-4">
                    <button type="submit" class="btn-blue w-full text-center py-3.5 text-xs">
                        Generate Service Request Ticket
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

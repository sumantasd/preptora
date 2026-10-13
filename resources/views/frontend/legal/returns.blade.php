@extends('layouts.app')

@section('meta_title', 'Return & Replacement Policy | PREPTORA Home Appliances')
@section('meta_description', 'Official PREPTORA Return, Replacement, and Cancellation Policy for Kitchen Chimneys and RO Water Purifiers.')

@section('content')
<!-- Header Banner -->
<section class="bg-navy-deep text-white py-16 border-b border-navy-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
        <span class="inline-block px-3 py-1 rounded-full bg-gold/20 text-gold border border-gold/40 text-xs font-bold uppercase tracking-wider mb-3">
            Customer Satisfaction Guarantee
        </span>
        <h1 class="text-3xl sm:text-4xl font-extrabold font-heading text-white tracking-tight mb-4">
            Return & Replacement Policy
        </h1>
        <div class="gold-divider mx-auto my-3"></div>
        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
            Our commitment is to deliver factory-sealed, pristine appliances. Here are our guidelines for replacements, transit damage, and cancellations.
        </p>
    </div>
</section>

<!-- Content -->
<section class="py-16 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 shadow-sm space-y-8 text-xs sm:text-sm text-slate-600 leading-relaxed">
            <div>
                <span class="text-xs text-slate-400 block mb-1">Policy Scope: All Certified Retail & Channel Deliveries</span>
                <h2 class="text-lg font-bold font-heading text-navy-deep">1. 7-Day Replacement for Damaged or Defective Deliveries</h2>
                <p class="mt-2">
                    In the unlikely event that your PREPTORA kitchen chimney or RO water purifier arrives with transit damage, manufacturing defects, or missing components:
                </p>
                <ul class="list-disc pl-5 mt-2 space-y-1 text-slate-700">
                    <li>Notify our customer service desk within <strong>7 days</strong> of delivery or initial unboxing.</li>
                    <li>Keep the original manufacturer packaging, barcode labels, and warranty registration card intact.</li>
                    <li>A certified PREPTORA service engineer will inspect the unit on-site to verify the defect and immediately initiate a replacement unit authorization.</li>
                </ul>
            </div>

            <div class="border-t border-slate-100 pt-6">
                <h2 class="text-lg font-bold font-heading text-navy-deep">2. Installation Guidelines</h2>
                <p class="mt-2">
                    Kitchen chimneys and RO water purifiers require professional installation. We strongly recommend having your unit unboxed and mounted by an authorized PREPTORA technician. Damages incurred during unauthorized DIY unboxing or third-party improper electrical wiring are not eligible for replacement.
                </p>
            </div>

            <div class="border-t border-slate-100 pt-6">
                <h2 class="text-lg font-bold font-heading text-navy-deep">3. Consumable Items</h2>
                <p class="mt-2">
                    RO purifier filter cartridges (Sediment, Carbon, Membrane, Alkaline/Copper mineral cartridges) that have been flushed and used are considered non-returnable hygiene items, except in verified cases of factory defects reported during the first 30 days of installation.
                </p>
            </div>

            <div class="border-t border-slate-100 pt-6">
                <h2 class="text-lg font-bold font-heading text-navy-deep">4. How to Request Assistance</h2>
                <p class="mt-2">
                    To log a return, replacement, or transit discrepancy, contact us with your invoice and photos:
                </p>
                <div class="mt-4 flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('support.service-request') }}" class="btn-gold text-xs py-2.5 px-4 text-center justify-center">
                        Submit Service Ticket
                    </a>
                    <a href="{{ route('contact.index') }}" class="btn-dark text-xs py-2.5 px-4 text-center justify-center">
                        Contact Support Team
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@extends('layouts.app')

@section('meta_title', 'Genuine Spare Parts | PREPTORA Home Appliances')
@section('meta_description', 'Order certified factory-genuine replacement parts and consumables for your PREPTORA kitchen chimney and RO water purifier.')

@section('content')
<!-- Header -->
<section class="bg-navy-deep text-white py-16 border-b border-navy-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
        <span class="text-xs font-bold uppercase tracking-widest text-gold mb-2 block">Direct Factory Spares</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold font-heading text-white tracking-tight mb-4">
            Authentic PREPTORA Spare Parts
        </h1>
        <div class="gold-divider mx-auto my-3"></div>
        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
            Ensure your appliances maintain peak performance and safety by using exclusively certified, factory-inspected replacement parts.
        </p>
    </div>
</section>

<!-- Content -->
<section class="py-16 bg-slate-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
            <!-- Kitchen Chimney Spares -->
            <div class="p-8 rounded-3xl bg-white border border-slate-200 shadow-sm space-y-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gold/15 text-gold flex items-center justify-center font-bold">
                        CH
                    </div>
                    <div>
                        <h2 class="text-lg font-bold font-heading text-navy-deep">Kitchen Chimney Spares</h2>
                        <span class="text-xs text-slate-400">Motor, Filters, Sensors & Ducting</span>
                    </div>
                </div>

                <ul class="space-y-3 text-xs text-slate-600 divide-y divide-slate-100">
                    <li class="pt-2 flex justify-between items-center">
                        <span>100% Copper BLDC Motor Assemblies</span>
                        <span class="text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded">Genuine OEM</span>
                    </li>
                    <li class="pt-2 flex justify-between items-center">
                        <span>Thermal Heating Coil Elements</span>
                        <span class="text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded">Genuine OEM</span>
                    </li>
                    <li class="pt-2 flex justify-between items-center">
                        <span>Stainless Steel Oil Collector Cups</span>
                        <span class="text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded">Genuine OEM</span>
                    </li>
                    <li class="pt-2 flex justify-between items-center">
                        <span>Gesture Sensing Infrared PCBs</span>
                        <span class="text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded">Genuine OEM</span>
                    </li>
                    <li class="pt-2 flex justify-between items-center">
                        <span>150mm Flexible Aluminum Exhaust Duct Pipes</span>
                        <span class="text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded">Genuine OEM</span>
                    </li>
                </ul>

                <button type="button" data-open-enquiry data-enquiry-cat="Kitchen Chimney Spares" class="btn-dark text-xs py-2.5 w-full justify-center">
                    Enquire for Chimney Parts
                </button>
            </div>

            <!-- RO Water Purifier Spares -->
            <div class="p-8 rounded-3xl bg-white border border-slate-200 shadow-sm space-y-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center font-bold">
                        RO
                    </div>
                    <div>
                        <h2 class="text-lg font-bold font-heading text-navy-deep">RO Purifier Consumables</h2>
                        <span class="text-xs text-slate-400">Cartridges, Membranes & Pumps</span>
                    </div>
                </div>

                <ul class="space-y-3 text-xs text-slate-600 divide-y divide-slate-100">
                    <li class="pt-2 flex justify-between items-center">
                        <span>Thin-Film Composite (TFC) 80 GPD RO Membranes</span>
                        <span class="text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded">Genuine OEM</span>
                    </li>
                    <li class="pt-2 flex justify-between items-center">
                        <span>Spun Polypropylene 5-Micron Sediment Filters</span>
                        <span class="text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded">Genuine OEM</span>
                    </li>
                    <li class="pt-2 flex justify-between items-center">
                        <span>Active Coconut Shell Carbon Blocks</span>
                        <span class="text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded">Genuine OEM</span>
                    </li>
                    <li class="pt-2 flex justify-between items-center">
                        <span>Alkaline Mineral & Copper Infusion Cartridges</span>
                        <span class="text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded">Genuine OEM</span>
                    </li>
                    <li class="pt-2 flex justify-between items-center">
                        <span>24V High-Pressure Vibration-Damped Booster Pumps</span>
                        <span class="text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded">Genuine OEM</span>
                    </li>
                </ul>

                <button type="button" data-open-enquiry data-enquiry-cat="RO Purifier Spares" class="btn-blue text-xs py-2.5 w-full justify-center">
                    Order RO Filter Replacements
                </button>
            </div>
        </div>
    </div>
</section>
@endsection

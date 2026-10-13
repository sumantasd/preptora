@extends('layouts.app')

@section('meta_title', 'Privacy Policy | PREPTORA Home Appliances')
@section('meta_description', 'Official PREPTORA Privacy Policy. Learn how we safeguard your personal information, service addresses, and customer communications.')

@section('content')
<!-- Header Banner -->
<section class="bg-navy-deep text-white py-16 border-b border-navy-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
        <span class="inline-block px-3 py-1 rounded-full bg-gold/20 text-gold border border-gold/40 text-xs font-bold uppercase tracking-wider mb-3">
            Data Transparency & Security
        </span>
        <h1 class="text-3xl sm:text-4xl font-extrabold font-heading text-white tracking-tight mb-4">
            Privacy Policy
        </h1>
        <div class="gold-divider mx-auto my-3"></div>
        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
            Your trust is our paramount commitment. Here is how PREPTORA collects, protects, and handles your data.
        </p>
    </div>
</section>

<!-- Content -->
<section class="py-16 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 shadow-sm space-y-8 text-xs sm:text-sm text-slate-600 leading-relaxed">
            <div>
                <span class="text-xs text-slate-400 block mb-1">Effective Date: October 2026</span>
                <h2 class="text-lg font-bold font-heading text-navy-deep">1. Information We Collect</h2>
                <p class="mt-2">
                    When you browse our website, request a product quote, register a warranty, apply for a dealership, or log a service ticket, PREPTORA may collect:
                </p>
                <ul class="list-disc pl-5 mt-2 space-y-1 text-slate-700">
                    <li>Contact details: Name, mobile number, email address, and residential city.</li>
                    <li>Service details: Appliance installation address, model serial numbers, and invoice purchase dates.</li>
                    <li>Commercial details: Business firm names, GST numbers, and showroom locations for authorized dealer applicants.</li>
                    <li>Technical details: IP addresses and browser diagnostics to maintain security and prevent abusive form submissions.</li>
                </ul>
            </div>

            <div class="border-t border-slate-100 pt-6">
                <h2 class="text-lg font-bold font-heading text-navy-deep">2. How We Use Your Information</h2>
                <p class="mt-2">
                    Information gathered by PREPTORA is used exclusively for legitimate business and customer service purposes:
                </p>
                <ul class="list-disc pl-5 mt-2 space-y-1 text-slate-700">
                    <li>Fulfilling customer inquiries, product pricing quotes, and brochure download requests.</li>
                    <li>Dispatching certified service engineers for chimney ducting installation, filter replacement, or warranty repair.</li>
                    <li>Communicating critical product safety updates and preventive maintenance schedules.</li>
                    <li>Evaluating regional dealership and distributor partnerships.</li>
                </ul>
            </div>

            <div class="border-t border-slate-100 pt-6">
                <h2 class="text-lg font-bold font-heading text-navy-deep">3. Data Sharing & Third Parties</h2>
                <p class="mt-2">
                    PREPTORA does <strong>never sell, lease, or monetize customer personal information</strong>. We only share operational data with:
                </p>
                <ul class="list-disc pl-5 mt-2 space-y-1 text-slate-700">
                    <li>Authorized regional service centers and factory technicians assigned to fulfill your specific installation or repair appointment.</li>
                    <li>Logistics partners delivering genuine spare parts or product consignments.</li>
                    <li>Statutory Indian legal authorities when mandated by applicable law.</li>
                </ul>
            </div>

            <div class="border-t border-slate-100 pt-6">
                <h2 class="text-lg font-bold font-heading text-navy-deep">4. Data Security</h2>
                <p class="mt-2">
                    All transmissions across preptora.com are encrypted using TLS/HTTPS. Our databases enforce role-based access restrictions, and administrative accounts require multi-factor verification.
                </p>
            </div>

            <div class="border-t border-slate-100 pt-6">
                <h2 class="text-lg font-bold font-heading text-navy-deep">5. Contact Our Privacy Desk</h2>
                <p class="mt-2">
                    If you wish to review, correct, or delete your contact records from our advisory system, please contact:
                </p>
                <div class="mt-3 p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="font-bold text-navy-deep">PREPTORA Customer Privacy Compliance Desk</p>
                    <p class="text-slate-600 mt-1">Email: <a href="mailto:{{ \App\Models\WebsiteSetting::get('contact_email', 'preptora@gmail.com') }}" class="text-gold font-semibold underline">{{ \App\Models\WebsiteSetting::get('contact_email', 'preptora@gmail.com') }}</a></p>
                    <p class="text-slate-600">Phone: <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\WebsiteSetting::get('contact_phone', '+917001542993')) }}" class="hover:text-gold">{{ \App\Models\WebsiteSetting::get('contact_phone', '+91 70015 42993') }}</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

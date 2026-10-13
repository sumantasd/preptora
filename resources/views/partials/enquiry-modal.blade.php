<!-- PREPTORA Quick Enquiry Modal -->
<div id="quick-enquiry-modal" 
     class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden" 
     role="dialog" 
     aria-modal="true" 
     aria-labelledby="enquiry-modal-title">
    
    <!-- Modal Backdrop -->
    <div id="enquiry-modal-backdrop" class="fixed inset-0 bg-black/75 backdrop-blur-sm transition-opacity"></div>

    <!-- Modal Content Card -->
    <div class="relative w-full max-w-lg bg-navy-deep border border-gold/30 rounded-2xl shadow-2xl p-6 sm:p-8 z-10 text-white max-h-[90vh] overflow-y-auto">
        <!-- Close Button -->
        <button type="button" 
                id="enquiry-modal-close" 
                class="absolute top-5 right-5 text-slate-400 hover:text-gold p-1 rounded-lg hover:bg-navy-dark transition-colors"
                aria-label="Close dialog">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <!-- Header -->
        <div class="mb-6">
            <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-gold mb-1">
                <span>PREPTORA Direct Connect</span>
            </div>
            <h2 id="enquiry-modal-title" class="text-2xl font-bold font-heading text-white">
                Request Product Enquiry
            </h2>
            <p class="text-xs text-slate-400 mt-1">
                Connect with our certified product specialists for pricing, dealer locations, and live demos.
            </p>
        </div>

        <!-- Feedback Box -->
        <div id="enquiry-modal-feedback" class="hidden mb-4"></div>

        <!-- Enquiry Form -->
        <form id="quick-enquiry-form" method="POST" action="{{ route('enquiry.quick.submit') }}" class="space-y-4 text-xs">
            @csrf

            <!-- Hidden / Prefill Inputs -->
            <input type="hidden" id="enquiry-input-prodname" name="product_name" value="">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Full Name -->
                <div>
                    <label for="enquiry-name" class="block font-medium text-slate-300 mb-1">Your Full Name *</label>
                    <input type="text" 
                           id="enquiry-name" 
                           name="name" 
                           required 
                           placeholder="e.g. Rajesh Kumar" 
                           class="w-full px-3.5 py-2.5 rounded-lg bg-navy-dark border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                </div>

                <!-- Mobile Number -->
                <div>
                    <label for="enquiry-mobile" class="block font-medium text-slate-300 mb-1">Mobile Number (10 digits) *</label>
                    <input type="tel" 
                           id="enquiry-mobile" 
                           name="mobile" 
                           required 
                           pattern="[6-9][0-9]{9}" 
                           placeholder="e.g. 9800012345" 
                           class="w-full px-3.5 py-2.5 rounded-lg bg-navy-dark border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Email Address -->
                <div>
                    <label for="enquiry-email" class="block font-medium text-slate-300 mb-1">Email Address (Optional)</label>
                    <input type="email" 
                           id="enquiry-email" 
                           name="email" 
                           placeholder="rajesh@example.com" 
                           class="w-full px-3.5 py-2.5 rounded-lg bg-navy-dark border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                </div>

                <!-- City / Location -->
                <div>
                    <label for="enquiry-city" class="block font-medium text-slate-300 mb-1">Your City / State *</label>
                    <input type="text" 
                           id="enquiry-city" 
                           name="city" 
                           required 
                           placeholder="e.g. Mumbai, Delhi, Bengaluru" 
                           class="w-full px-3.5 py-2.5 rounded-lg bg-navy-dark border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Product Category -->
                <div>
                    <label for="enquiry-input-cat" class="block font-medium text-slate-300 mb-1">Product Category</label>
                    <select id="enquiry-input-cat" 
                            name="product_category" 
                            class="w-full px-3.5 py-2.5 rounded-lg bg-navy-dark border border-slate-700 text-white focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                        <option value="General Appliance Enquiry">General Appliance Enquiry</option>
                        <option value="Kitchen Chimney">Kitchen Chimney</option>
                        <option value="RO Water Purifier">RO Water Purifier</option>
                    </select>
                </div>

                <!-- Model Code -->
                <div>
                    <label for="enquiry-input-model" class="block font-medium text-slate-300 mb-1">Model Code (if known)</label>
                    <input type="text" 
                           id="enquiry-input-model" 
                           name="product_model" 
                           placeholder="e.g. PRP-CH-GLX90" 
                           class="w-full px-3.5 py-2.5 rounded-lg bg-navy-dark border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                </div>
            </div>

            <!-- Message / Requirement -->
            <div>
                <label for="enquiry-message" class="block font-medium text-slate-300 mb-1">Your Requirement / Message *</label>
                <textarea id="enquiry-message" 
                          name="message" 
                          rows="3" 
                          required 
                          placeholder="Please provide details about your kitchen layout, family size, or enquiry..." 
                          class="w-full px-3.5 py-2.5 rounded-lg bg-navy-dark border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs"></textarea>
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-gold w-full text-center py-3 text-xs">
                    Submit Enquiry Now
                </button>
            </div>

            <p class="text-[11px] text-slate-400 text-center">
                We respect your privacy. No spam. You will only be contacted by authorized PREPTORA personnel.
            </p>
        </form>
    </div>
</div>

@extends('layouts.admin')

@section('title', 'Add New FAQ')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold font-heading text-navy-deep">Add FAQ</h2>
            <p class="text-xs text-slate-500">Add an informative answer to assist prospective buyers and existing users.</p>
        </div>
        <a href="{{ route('admin.faqs.index') }}" class="btn-dark text-xs py-2 px-3">
            ← Back to FAQs
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
        <form method="POST" action="{{ route('admin.faqs.store') }}" class="space-y-4 text-xs">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Category *</label>
                    <select name="category" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                        <option value="Kitchen Chimney">Kitchen Chimney</option>
                        <option value="RO Water Purifier">RO Water Purifier</option>
                        <option value="Warranty & Service">Warranty & Service</option>
                        <option value="Dealer Enquiry">Dealer Enquiry</option>
                        <option value="General">General</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Display Order</label>
                    <input type="number" name="display_order" value="{{ old('display_order', 0) }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Question Text *</label>
                <input type="text" name="question" value="{{ old('question') }}" required placeholder="e.g. What is the benefit of a filterless chimney?" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Answer Text *</label>
                <textarea name="answer" rows="5" required placeholder="Clear, accurate answer..." class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">{{ old('answer') }}</textarea>
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-2 cursor-pointer font-medium text-slate-700">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded text-gold">
                    <span>Active FAQ</span>
                </label>
            </div>

            <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('admin.faqs.index') }}" class="btn-dark text-xs py-2 px-4">Cancel</a>
                <button type="submit" class="btn-gold text-xs py-2 px-5">Save FAQ</button>
            </div>
        </form>
    </div>
</div>
@endsection

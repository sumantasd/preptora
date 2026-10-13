@extends('layouts.admin')

@section('title', 'Edit FAQ')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold font-heading text-navy-deep">Edit FAQ</h2>
            <p class="text-xs text-slate-500">Update the question or answer.</p>
        </div>
        <a href="{{ route('admin.faqs.index') }}" class="btn-dark text-xs py-2 px-3">
            ← Back to FAQs
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
        <form method="POST" action="{{ route('admin.faqs.update', $faq->id) }}" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Category *</label>
                    <select name="category" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                        <option value="Kitchen Chimney" {{ $faq->category === 'Kitchen Chimney' ? 'selected' : '' }}>Kitchen Chimney</option>
                        <option value="RO Water Purifier" {{ $faq->category === 'RO Water Purifier' ? 'selected' : '' }}>RO Water Purifier</option>
                        <option value="Warranty & Service" {{ $faq->category === 'Warranty & Service' ? 'selected' : '' }}>Warranty & Service</option>
                        <option value="Dealer Enquiry" {{ $faq->category === 'Dealer Enquiry' ? 'selected' : '' }}>Dealer Enquiry</option>
                        <option value="General" {{ $faq->category === 'General' ? 'selected' : '' }}>General</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Display Order</label>
                    <input type="number" name="display_order" value="{{ old('display_order', $faq->display_order) }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Question Text *</label>
                <input type="text" name="question" value="{{ old('question', $faq->question) }}" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Answer Text *</label>
                <textarea name="answer" rows="5" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">{{ old('answer', $faq->answer) }}</textarea>
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-2 cursor-pointer font-medium text-slate-700">
                    <input type="checkbox" name="is_active" value="1" {{ $faq->is_active ? 'checked' : '' }} class="rounded text-gold">
                    <span>Active FAQ</span>
                </label>
            </div>

            <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('admin.faqs.index') }}" class="btn-dark text-xs py-2 px-4">Cancel</a>
                <button type="submit" class="btn-gold text-xs py-2 px-5">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

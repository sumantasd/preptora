@extends('layouts.admin')

@section('title', 'Edit Slide #' . $slide->slide_order)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold font-heading text-navy-deep">Edit Slide #{{ $slide->slide_order }}</h2>
            <p class="text-xs text-slate-500">Configure text, buttons, and banner image for this homepage carousel slide.</p>
        </div>
        <a href="{{ route('admin.slides.index') }}" class="btn-dark text-xs py-2 px-3">
            ← Back to Slides
        </a>
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <ul class="list-disc pl-4 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
        <form method="POST" action="{{ route('admin.slides.update', $slide->id) }}" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Slide Display Order *</label>
                    <input type="number" name="slide_order" value="{{ old('slide_order', $slide->slide_order) }}" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Slide Theme *</label>
                    <select name="theme" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                        <option value="dark" {{ $slide->theme === 'dark' ? 'selected' : '' }}>Dark Premium (Navy & Gold)</option>
                        <option value="blue" {{ $slide->theme === 'blue' ? 'selected' : '' }}>Water Blue Accent (Pure Living)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Badge Title (e.g. SMART LIVING • PURE LIVING)</label>
                <input type="text" name="badge" value="{{ old('badge', $slide->badge) }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Headline Text *</label>
                <input type="text" name="headline" value="{{ old('headline', $slide->headline) }}" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Supporting Description *</label>
                <textarea name="supporting_text" rows="3" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">{{ old('supporting_text', $slide->supporting_text) }}</textarea>
            </div>

            <!-- Buttons -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Primary Button Text *</label>
                    <input type="text" name="primary_button_text" value="{{ old('primary_button_text', $slide->primary_button_text) }}" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Primary Button URL *</label>
                    <input type="text" name="primary_button_url" value="{{ old('primary_button_url', $slide->primary_button_url) }}" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Secondary Button Text</label>
                    <input type="text" name="secondary_button_text" value="{{ old('secondary_button_text', $slide->secondary_button_text) }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Secondary Button URL</label>
                    <input type="text" name="secondary_button_url" value="{{ old('secondary_button_url', $slide->secondary_button_url) }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>
            </div>

            <!-- Features Highlights Textarea -->
            <div>
                <label class="block font-medium text-slate-700 mb-1">Feature Badges (One per line)</label>
                <textarea name="features_text" rows="4" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs font-mono">{{ old('features_text', is_array($slide->features) ? implode("\n", $slide->features) : '') }}</textarea>
            </div>

            <!-- Banner Image Upload -->
            <div>
                <label class="block font-medium text-slate-700 mb-1">Hero Background Banner Image</label>
                @if($slide->image_path)
                    <div class="mb-2 h-28 rounded-xl overflow-hidden bg-navy-deep">
                        <img src="{{ $slide->image_path }}" alt="Current Slide Banner" class="w-full h-full object-cover">
                    </div>
                @endif
                <input type="file" name="image_file" accept="image/*" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                <span class="text-[11px] text-slate-400 mt-1 block">Upload high-res banner image (1920x1080 recommended)</span>
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-2 cursor-pointer font-medium text-slate-700">
                    <input type="checkbox" name="is_active" value="1" {{ $slide->is_active ? 'checked' : '' }} class="rounded text-gold">
                    <span>Active in Homepage Carousel</span>
                </label>
            </div>

            <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('admin.slides.index') }}" class="btn-dark text-xs py-2 px-4">Cancel</a>
                <button type="submit" class="btn-gold text-xs py-2 px-5">Save Slide Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

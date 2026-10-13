@extends('layouts.admin')

@section('title', 'Edit Category: ' . $category->name)

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold font-heading text-navy-deep">Edit Category</h2>
            <p class="text-xs text-slate-500">{{ $category->name }} ({{ $category->slug }})</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="btn-dark text-xs py-2 px-3">
            ← Back
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
        <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium text-slate-700 mb-1">Category Name *</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Tagline</label>
                <input type="text" name="tagline" value="{{ old('tagline', $category->tagline) }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Category Description</label>
                <textarea name="description" rows="4" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">{{ old('description', $category->description) }}</textarea>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Category Image</label>
                @if($category->image)
                    <div class="mb-2">
                        <img src="{{ $category->image }}" alt="{{ $category->name }}" class="h-20 w-auto rounded-lg object-cover">
                    </div>
                @endif
                <input type="file" name="image_file" accept="image/*" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                <span class="text-[11px] text-slate-400 mt-1 block">Upload replacement banner image</span>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Display Order</label>
                    <input type="number" name="display_order" value="{{ old('display_order', $category->display_order) }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>
                <div class="flex items-center pt-6">
                    <label class="flex items-center gap-2 cursor-pointer font-medium text-slate-700">
                        <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} class="rounded text-gold">
                        <span>Active Category</span>
                    </label>
                </div>
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="{{ route('admin.categories.index') }}" class="btn-dark text-xs py-2 px-4">Cancel</a>
                <button type="submit" class="btn-gold text-xs py-2 px-5">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

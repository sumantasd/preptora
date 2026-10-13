@extends('layouts.admin')

@section('title', 'Write Article / Buying Guide')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold font-heading text-navy-deep">Write New Guide</h2>
            <p class="text-xs text-slate-500">Publish educational content on appliance technology.</p>
        </div>
        <a href="{{ route('admin.blogs.index') }}" class="btn-dark text-xs py-2 px-3">
            ← Back to Articles
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
        <form method="POST" action="{{ route('admin.blogs.store') }}" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf

            <div>
                <label class="block font-medium text-slate-700 mb-1">Article Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. How to Choose the Right Kitchen Chimney" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Category *</label>
                    <select name="category" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                        <option value="Buying Guide">Buying Guide</option>
                        <option value="Technology">Technology</option>
                        <option value="Maintenance">Maintenance</option>
                        <option value="Installation">Installation</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Author Name</label>
                    <input type="text" name="author" value="{{ old('author', 'PREPTORA Technical Advisory') }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Estimated Read Time</label>
                    <input type="text" name="read_time" value="{{ old('read_time', '5 min read') }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Short Excerpt *</label>
                <textarea name="excerpt" rows="2" required placeholder="Brief 1-2 sentence lead summary..." class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">{{ old('excerpt') }}</textarea>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Full Article Content (HTML allowed) *</label>
                <textarea name="content" rows="10" required placeholder="Write article content using <p>, <h3>, <ul>, etc." class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs font-mono">{{ old('content') }}</textarea>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Featured Header Image</label>
                <input type="file" name="featured_image_file" accept="image/*" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-2 cursor-pointer font-medium text-slate-700">
                    <input type="checkbox" name="is_published" value="1" checked class="rounded text-gold">
                    <span>Publish Immediately</span>
                </label>
            </div>

            <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('admin.blogs.index') }}" class="btn-dark text-xs py-2 px-4">Cancel</a>
                <button type="submit" class="btn-gold text-xs py-2 px-5">Publish Article</button>
            </div>
        </form>
    </div>
</div>
@endsection

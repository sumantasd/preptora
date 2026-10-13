@extends('layouts.admin')

@section('title', 'Edit Article: ' . $blog->title)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold font-heading text-navy-deep">Edit Guide: {{ $blog->title }}</h2>
            <p class="text-xs text-slate-500">Slug: <span class="font-mono">{{ $blog->slug }}</span></p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="btn-dark text-xs py-2 px-3">
                👁 View Live
            </a>
            <a href="{{ route('admin.blogs.index') }}" class="btn-dark text-xs py-2 px-3">
                ← Back
            </a>
        </div>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
        <form method="POST" action="{{ route('admin.blogs.update', $blog->id) }}" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium text-slate-700 mb-1">Article Title *</label>
                <input type="text" name="title" value="{{ old('title', $blog->title) }}" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Category *</label>
                    <select name="category" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                        <option value="Buying Guide" {{ $blog->category === 'Buying Guide' ? 'selected' : '' }}>Buying Guide</option>
                        <option value="Technology" {{ $blog->category === 'Technology' ? 'selected' : '' }}>Technology</option>
                        <option value="Maintenance" {{ $blog->category === 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                        <option value="Installation" {{ $blog->category === 'Installation' ? 'selected' : '' }}>Installation</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Author Name</label>
                    <input type="text" name="author" value="{{ old('author', $blog->author) }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>

                <div>
                    <label class="block font-medium text-slate-700 mb-1">Estimated Read Time</label>
                    <input type="text" name="read_time" value="{{ old('read_time', $blog->read_time) }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                </div>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Short Excerpt *</label>
                <textarea name="excerpt" rows="2" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">{{ old('excerpt', $blog->excerpt) }}</textarea>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Full Article Content (HTML allowed) *</label>
                <textarea name="content" rows="10" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs font-mono">{{ old('content', $blog->content) }}</textarea>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Featured Header Image</label>
                @if($blog->featured_image)
                    <div class="mb-2 h-20 w-32 rounded-lg overflow-hidden bg-slate-100">
                        <img src="{{ $blog->featured_image }}" alt="Current Image" class="w-full h-full object-cover">
                    </div>
                @endif
                <input type="file" name="featured_image_file" accept="image/*" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-2 cursor-pointer font-medium text-slate-700">
                    <input type="checkbox" name="is_published" value="1" {{ $blog->is_published ? 'checked' : '' }} class="rounded text-gold">
                    <span>Published</span>
                </label>
            </div>

            <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('admin.blogs.index') }}" class="btn-dark text-xs py-2 px-4">Cancel</a>
                <button type="submit" class="btn-gold text-xs py-2 px-5">Update Article</button>
            </div>
        </form>
    </div>
</div>
@endsection

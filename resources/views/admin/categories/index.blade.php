@extends('layouts.admin')

@section('title', 'Product Categories')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-xl font-bold font-heading text-navy-deep">Product Categories</h2>
        <p class="text-xs text-slate-500">Configure descriptions, images, and banners for Kitchen Chimneys and RO Purifiers.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($categories as $cat)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between">
                <div>
                    <div class="h-40 bg-slate-50 rounded-xl overflow-hidden mb-4 relative">
                        <img src="{{ $cat->image ?? '/images/categories/' . $cat->slug . '.jpg' }}" alt="{{ $cat->name }}" class="w-full h-full object-cover">
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded bg-navy-deep text-gold text-[10px] font-bold uppercase">
                            {{ $cat->products_count }} Active Models
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-navy-deep font-heading mb-1">{{ $cat->name }}</h3>
                    <p class="text-xs text-gold font-semibold mb-2">{{ $cat->tagline }}</p>
                    <p class="text-xs text-slate-500 line-clamp-3 mb-4">{{ $cat->description }}</p>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <a href="{{ route('products.category', $cat->slug) }}" target="_blank" class="text-xs font-semibold text-slate-500 hover:text-navy-deep">
                        View Category Page ↗
                    </a>
                    <a href="{{ route('admin.categories.edit', $cat->id) }}" class="btn-dark text-xs py-2 px-4">
                        Edit Category
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

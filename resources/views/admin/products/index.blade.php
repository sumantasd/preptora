@extends('layouts.admin')

@section('title', 'Product Management')

@section('content')
<div class="space-y-6">
    <!-- Header Controls -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-heading text-navy-deep">Products Catalogue</h2>
            <p class="text-xs text-slate-500">Manage all Kitchen Chimneys and RO Water Purifier models.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn-gold text-xs py-2.5 px-4 self-start sm:self-auto">
            + Add New Product
        </a>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.products.index') }}" class="w-full md:w-80">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or model code..." class="w-full px-3.5 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-gold text-slate-800">
        </form>

        <form method="GET" action="{{ route('admin.products.index') }}" class="flex items-center gap-3">
            <select name="category_id" onchange="this.form.submit()" class="py-2 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Image</th>
                        <th class="py-3.5 px-4">Model & Name</th>
                        <th class="py-3.5 px-4">Category</th>
                        <th class="py-3.5 px-4">Price / MRP</th>
                        <th class="py-3.5 px-4 text-center">Featured</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $prod)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3 px-4 w-16">
                                <img src="{{ $prod->display_image }}" alt="{{ $prod->name }}" class="w-12 h-12 object-contain bg-slate-50 rounded-lg p-1 border border-slate-200">
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-mono text-[11px] font-bold text-slate-500 uppercase block">{{ $prod->model_code }}</span>
                                <span class="font-bold text-navy-deep text-sm block">{{ $prod->name }}</span>
                                @if($prod->badge)
                                    <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-[10px] font-semibold text-slate-600 mt-0.5">
                                        {{ $prod->badge }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-semibold text-slate-700">
                                {{ $prod->category->name }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-navy-deep">{{ $prod->formatted_price ?? 'N/A' }}</span>
                                @if($prod->mrp)
                                    <span class="text-slate-400 text-[11px] line-through block">{{ $prod->formatted_mrp }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <form method="POST" action="{{ route('admin.products.toggle-featured', $prod->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $prod->is_featured ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $prod->is_featured ? 'Featured' : 'Standard' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <form method="POST" action="{{ route('admin.products.toggle-status', $prod->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $prod->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                        {{ $prod->is_active ? 'Active' : 'Draft' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('products.show', $prod->slug) }}" target="_blank" class="p-1 text-slate-400 hover:text-navy-deep" title="Preview Live">
                                        👁
                                    </a>
                                    <a href="{{ route('admin.products.edit', $prod->id) }}" class="p-1 text-slate-600 hover:text-gold font-bold" title="Edit">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $prod->id) }}" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 text-rose-500 hover:text-rose-700 font-bold" title="Delete">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">
                                No products found. Click "+ Add New Product" to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection

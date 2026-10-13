@extends('layouts.admin')

@section('title', 'Articles & Buying Guides')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold font-heading text-navy-deep">Buying Guides & Technical Articles</h2>
            <p class="text-xs text-slate-500">Manage educational articles and appliance maintenance guides.</p>
        </div>
        <a href="{{ route('admin.blogs.create') }}" class="btn-gold text-xs py-2 px-4">
            + Write New Article
        </a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Article Title</th>
                        <th class="py-3.5 px-4">Category</th>
                        <th class="py-3.5 px-4">Author</th>
                        <th class="py-3.5 px-4">Read Time</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($posts as $p)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3 px-4 font-bold text-navy-deep">
                                <a href="{{ route('admin.blogs.edit', $p->id) }}" class="hover:text-gold">
                                    {{ $p->title }}
                                </a>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded bg-slate-100 font-semibold text-slate-700">
                                    {{ $p->category }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                {{ $p->author }}
                            </td>
                            <td class="py-3 px-4 text-slate-500">
                                {{ $p->read_time }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $p->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $p->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('blog.show', $p->slug) }}" target="_blank" class="p-1 text-slate-400 hover:text-navy-deep" title="Preview">
                                        👁
                                    </a>
                                    <a href="{{ route('admin.blogs.edit', $p->id) }}" class="p-1 text-slate-600 hover:text-gold font-bold">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.blogs.destroy', $p->id) }}" onsubmit="return confirm('Delete this article?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 text-rose-500 hover:text-rose-700 font-bold">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">
                                No articles found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200">
            {{ $posts->links() }}
        </div>
    </div>
</div>
@endsection

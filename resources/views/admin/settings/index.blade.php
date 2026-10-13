@extends('layouts.admin')

@section('title', 'Website Settings')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <h2 class="text-xl font-bold font-heading text-navy-deep">Website Settings & Verified Business Data</h2>
        <p class="text-xs text-slate-500">Configure public business details, support numbers, WhatsApp links, and default SEO tags.</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6 text-xs">
        @csrf
        @method('PUT')

        @foreach($settings as $groupName => $groupSettings)
            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                    <span class="w-2.5 h-2.5 rounded-full bg-gold"></span>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-navy-deep font-heading">
                        {{ ucfirst($groupName) }} Configuration
                    </h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($groupSettings as $setting)
                        <div class="{{ Str::contains($setting->key, ['address', 'meta_default_description']) ? 'sm:col-span-2' : '' }}">
                            <label class="block font-medium text-slate-700 mb-1">
                                {{ $setting->description ?? ucwords(str_replace('_', ' ', $setting->key)) }}
                                <span class="font-mono text-[10px] text-slate-400 block font-normal">key: {{ $setting->key }}</span>
                            </label>

                            @if(Str::contains($setting->key, ['address', 'meta_default_description']))
                                <textarea name="{{ $setting->key }}" rows="2" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">{{ old($setting->key, $setting->value) }}</textarea>
                            @else
                                <input type="text" name="{{ $setting->key }}" value="{{ old($setting->key, $setting->value) }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="flex justify-end gap-3 pt-2">
            <button type="submit" class="btn-gold text-xs py-3 px-8">
                Save All Settings
            </button>
        </div>
    </form>
</div>
@endsection

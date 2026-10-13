@extends('layouts.admin')

@section('title', 'Admin Profile & Security')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <div>
        <h2 class="text-xl font-bold font-heading text-navy-deep">Administrator Security & Profile</h2>
        <p class="text-xs text-slate-500">Update account credentials and login password.</p>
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
        <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium text-slate-700 mb-1">Administrator Name *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Login Email Address *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
            </div>

            <div class="pt-4 border-t border-slate-100">
                <h3 class="text-xs font-bold uppercase tracking-wider text-navy-deep mb-3">
                    Change Password (Optional)
                </h3>

                <div class="space-y-3">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Current Password</label>
                        <input type="password" name="current_password" placeholder="Required if changing password" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-700 mb-1">New Password</label>
                            <input type="password" name="new_password" placeholder="Min 8 characters" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-700 mb-1">Confirm New Password</label>
                            <input type="password" name="new_password_confirmation" placeholder="Repeat password" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-800 text-xs">
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="btn-gold text-xs py-2.5 px-6">
                    Update Profile & Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

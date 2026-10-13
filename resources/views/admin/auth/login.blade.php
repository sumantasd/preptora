<!DOCTYPE html>
<html lang="en" class="h-full bg-navy-deep">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Portal Login | PREPTORA</title>
    <!-- Favicon & Device Icons -->
    <link rel="icon" type="image/png" sizes="32x32" href="/images/brand/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/images/brand/favicon-16x16.png">
    <link rel="icon" type="image/png" href="/images/brand/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/images/brand/apple-touch-icon.png">
    <link rel="shortcut icon" href="/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full flex items-center justify-center p-4 bg-navy-deep antialiased font-sans">
    <div class="w-full max-w-md bg-navy-dark border border-gold/30 rounded-3xl p-8 sm:p-10 shadow-2xl text-white">
        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-block" aria-label="PREPTORA Homepage">
                <img src="/images/brand/preptora-logo-dark.png" alt="PREPTORA - Smart Living. Pure Living." class="h-12 w-auto mx-auto mb-3 object-contain">
            </a>
            <span class="text-[11px] font-bold uppercase tracking-widest text-gold block">
                Administrative Operations Console
            </span>
        </div>

        @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-rose-900/60 border border-rose-500 text-rose-200 text-xs font-medium">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-900/60 border border-rose-500 text-rose-200 text-xs">
                @foreach($errors->all() as $err)
                    <p>{{ $err }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-5 text-xs">
            @csrf

            <div>
                <label for="email" class="block font-medium text-slate-300 mb-1.5">Admin Email</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       autofocus
                       placeholder="admin@example.com" 
                       class="w-full px-4 py-3 rounded-xl bg-navy-deep border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block font-medium text-slate-300">Password</label>
                </div>
                <div class="relative">
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           placeholder="Enter your password" 
                           class="w-full pl-4 pr-11 py-3 rounded-xl bg-navy-deep border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold text-xs">
                    <button type="button" 
                            id="toggle-password" 
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-gold transition-colors focus:outline-none" 
                            aria-label="Toggle password visibility">
                        <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg id="eye-off-icon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 cursor-pointer text-slate-300">
                    <input type="checkbox" name="remember" class="rounded bg-navy-deep border-slate-700 text-gold focus:ring-0">
                    <span>Keep me logged in</span>
                </label>
            </div>

            <button type="submit" class="btn-gold w-full text-center py-3.5 text-xs">
                Authenticate & Access Dashboard
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-slate-700/60 text-center text-xs text-slate-400">
            <a href="{{ route('home') }}" class="text-gold hover:underline inline-flex items-center gap-1.5 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Return to PREPTORA Website</span>
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('toggle-password');
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            const eyeOffIcon = document.getElementById('eye-off-icon');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    eyeIcon.classList.toggle('hidden', isPassword);
                    eyeOffIcon.classList.toggle('hidden', !isPassword);
                });
            }
        });
    </script>
</body>
</html>

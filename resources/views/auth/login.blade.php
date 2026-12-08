<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign in | USTED Alumni Association</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Montserrat', ui-sans-serif, system-ui, sans-serif; }
        .brand-panel { background: linear-gradient(155deg, #7d1650 0%, #9E1C60 55%, #c0742a 130%); }
        .field:focus { border-color: #9E1C60; box-shadow: 0 0 0 4px rgba(158, 28, 96, .15); }
    </style>
</head>
{{-- Normal page scrolling: no overflow lock, so short screens and zoomed browsers can always reach the form. --}}
<body class="min-h-screen bg-white antialiased">
<div class="grid min-h-screen lg:grid-cols-2">

    <!-- Brand panel -->
    <aside class="brand-panel relative hidden overflow-hidden px-12 py-14 text-white lg:flex lg:flex-col lg:justify-between">
        <img src="{{ asset('images/pgrc-1.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-15 mix-blend-luminosity">
        <div class="absolute -bottom-32 -right-24 h-96 w-96 rounded-full" style="background:rgba(245,173,24,.22)"></div>
        <div class="absolute -top-24 -left-20 h-72 w-72 rounded-full bg-white/10"></div>

        <a href="{{ route('home') }}" class="relative flex items-center gap-4">
            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white p-1.5 shadow-lg"><img src="{{ asset('images/logos/aamusted_logo.jpg') }}" alt="USTED" class="h-full w-full object-contain"></span>
            <span><span class="block text-xl font-extrabold leading-tight">USTED Alumni</span><span class="block text-xs font-semibold uppercase tracking-widest text-white/70">Connect. Grow. Make a Difference.</span></span>
        </a>

        <div class="relative">
            <h2 class="text-4xl font-extrabold leading-tight xl:text-5xl">Welcome back<br>to the <span style="color:#F5AD18">network</span>.</h2>
            <p class="mt-4 max-w-md text-white/85">The digital home for graduates of the University of Skills Training and Entrepreneurial Development.</p>
            <ul class="mt-10 space-y-5 text-sm font-medium">
                <li class="flex items-center gap-4"><span class="flex h-10 w-10 items-center justify-center rounded-full bg-white/15"><i class="fas fa-user-friends" style="color:#F5AD18"></i></span>Find mentors and fellow alumni</li>
                <li class="flex items-center gap-4"><span class="flex h-10 w-10 items-center justify-center rounded-full bg-white/15"><i class="fas fa-briefcase" style="color:#F5AD18"></i></span>Access job opportunities as a paid-up member</li>
                <li class="flex items-center gap-4"><span class="flex h-10 w-10 items-center justify-center rounded-full bg-white/15"><i class="fas fa-credit-card" style="color:#F5AD18"></i></span>Pay your dues securely with Mobile Money</li>
            </ul>
        </div>

        <p class="relative text-xs text-white/60">&copy; {{ date('Y') }} USTED Alumni Association. All rights reserved.</p>
    </aside>

    <!-- Form -->
    <main class="flex items-center justify-center px-6 py-12 sm:px-10">
        <div class="w-full max-w-md">
            <a href="{{ route('home') }}" class="mb-8 flex items-center gap-3 lg:hidden">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl p-1 shadow ring-1 ring-gray-100"><img src="{{ asset('images/logos/aamusted_logo.jpg') }}" alt="USTED" class="h-full w-full object-contain"></span>
                <span class="text-lg font-extrabold" style="color:#9E1C60">USTED Alumni</span>
            </a>

            <h1 class="text-3xl font-extrabold text-gray-900">Sign in</h1>
            <p class="mt-2 text-gray-500">Use your email address or index number. <span class="block mt-1 text-sm">First time here? Your index number is both your username and your password; you will then add your email and phone and choose a new password.</span></p>

            @if (session('status'))
                <div class="mt-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800"><i class="fas fa-check-circle mt-0.5 text-green-500"></i><span>{{ session('status') }}</span></div>
            @endif
            @if ($errors->any())
                <div class="mt-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <i class="fas fa-exclamation-circle mt-0.5 text-red-500"></i>
                    <ul class="space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5" x-data="{ showPassword: false }">
                @csrf
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-gray-700">Email or index number</label>
                    <div class="relative">
                        <i class="fas fa-user pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input id="email" name="email" type="text" value="{{ old('email') }}" required autofocus autocomplete="username" autocapitalize="off" autocorrect="off" spellcheck="false"
                               class="field w-full rounded-xl border border-gray-200 bg-gray-50 py-3.5 pl-11 pr-4 text-gray-900 outline-none transition focus:bg-white"
                               placeholder="e.g. 5191040302 or you@example.com"
                               onpaste="setTimeout(() => this.value = this.value.trim(), 0)" onchange="this.value = this.value.trim()">
                    </div>
                </div>

                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm font-semibold hover:underline" style="color:#9E1C60">Forgot password?</a>
                        @endif
                    </div>
                    <div class="relative">
                        <i class="fas fa-lock pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input id="password" name="password" :type="showPassword ? 'text' : 'password'" required autocomplete="current-password"
                               class="field w-full rounded-xl border border-gray-200 bg-gray-50 py-3.5 pl-11 pr-12 text-gray-900 outline-none transition focus:bg-white" placeholder="Enter your password">
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600" aria-label="Show or hide password">
                            <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <label class="flex items-center gap-3 text-sm font-medium text-gray-700">
                    <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 rounded border-gray-300" style="accent-color:#9E1C60"> Keep me signed in
                </label>

                <button type="submit" class="w-full rounded-xl py-3.5 font-bold text-white shadow-lg transition hover:opacity-95 hover:shadow-xl focus:outline-none focus:ring-4" style="background:linear-gradient(135deg,#9E1C60,#8B1854); --tw-ring-color:rgba(158,28,96,.25)">
                    <i class="fas fa-sign-in-alt mr-2"></i>Sign in
                </button>
            </form>

            <div class="mt-8 rounded-xl p-5 text-center text-sm" style="background:rgba(245,173,24,.12)">
                <p class="font-semibold text-gray-800">New to the Alumni Association?</p>
                <a href="{{ route('alumni.register') }}" class="mt-1 inline-block font-bold hover:underline" style="color:#9E1C60">Register as an alumnus &rarr;</a>
            </div>
            <p class="mt-6 text-center text-sm"><a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-700"><i class="fas fa-arrow-left mr-1"></i>Back to home</a></p>
        </div>
    </main>
</div>
</body>
</html>

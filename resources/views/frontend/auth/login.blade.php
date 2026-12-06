@extends('layouts.app')

@section('title', 'Sign In')

@section('content')
<div class="auth-portal-wrap min-h-[calc(100vh-140px)] flex items-center justify-center py-10 md:py-16 px-4">
    <div class="auth-portal-card w-full max-w-4xl bg-white border border-stone-200 overflow-hidden flex flex-col md:flex-row">

        <!-- Left Editorial Brand Panel -->
        <div class="auth-visual-panel w-full md:w-[46%] p-8 md:p-12 flex flex-col justify-between text-white min-h-[260px] md:min-h-[560px]">
            <img
                src="{{ asset('frontend/images/hodie-1.jpeg') }}"
                alt="Marvique Menswear"
                class="absolute inset-0 w-full h-full object-cover object-center opacity-50"
            >

            <div class="relative z-10">
                <span class="inline-block border border-amber-400/40 bg-amber-400/10 text-amber-300 text-[10px] font-bold uppercase tracking-[0.28em] px-3.5 py-1.5 mb-6">
                    Marvique Portal
                </span>
                <h2 class="text-3xl md:text-4xl font-serif leading-tight text-white mb-4">
                    Tailored Access.<br>
                    <span class="italic text-amber-300 font-normal">One Destination.</span>
                </h2>
                <p class="text-xs md:text-sm text-slate-300 font-light leading-relaxed max-w-xs">
                    Sign in seamlessly to track your orders, manage your wardrobe, or access the administration suite.
                </p>
            </div>

            <div class="relative z-10 mt-8 pt-6 border-t border-white/15">
                <p class="text-[9px] uppercase tracking-[0.25em] text-slate-400 font-bold mb-3">Unified Sign-In For</p>
                <div class="flex flex-wrap gap-2">
                    <span class="auth-role-pill">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                        Customer
                    </span>
                    <span class="auth-role-pill">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                        Admin
                    </span>
                    <span class="auth-role-pill">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                        Super Admin
                    </span>
                </div>
            </div>
        </div>

        <!-- Right Sign-In Form Panel -->
        <div class="w-full md:w-[54%] p-8 sm:p-10 md:p-12 flex flex-col justify-center bg-white">
            <div class="mb-7">
                <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-700 mb-2">Welcome Back</p>
                <h1 class="text-3xl font-serif text-stone-900 mb-2">Sign In</h1>
                <p class="text-xs text-stone-500 font-light leading-relaxed">
                    Enter your email and password. You will be redirected automatically to your Customer Account or Admin Dashboard.
                </p>
            </div>

            @if(session('error'))
                <div class="mb-5 flex items-start gap-2.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium px-4 py-3">
                    <svg class="w-4 h-4 shrink-0 mt-0.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 flex items-start gap-2.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium px-4 py-3">
                    <svg class="w-4 h-4 shrink-0 mt-0.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('user.login.submit') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-[10px] font-bold uppercase tracking-[0.18em] text-stone-700 mb-2">
                        Email Address
                    </label>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="you@example.com"
                            class="auth-input"
                        >
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-[10px] font-bold uppercase tracking-[0.18em] text-stone-700 mb-2">
                        Password
                    </label>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                            class="auth-input"
                            style="padding-right: 2.75rem;"
                        >
                        <button type="button" data-toggle-password="password" class="auth-pwd-toggle" aria-label="Toggle password visibility">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="inline-flex items-center cursor-pointer text-xs text-stone-600 select-none">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} class="border-stone-300 text-stone-900 focus:ring-0 mr-2">
                        <span>Keep me signed in</span>
                    </label>
                </div>

                <button type="submit" class="auth-submit-btn w-full text-white py-4 text-[11px] font-bold uppercase tracking-[0.22em] flex items-center justify-center gap-2 cursor-pointer">
                    <span>Sign In</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </button>
            </form>

            <!-- Customer-Only Registration Section -->
            <div class="mt-8 pt-6 border-t border-stone-100">
                <div class="bg-[#FAF9F6] border border-stone-200/80 p-5 text-center">
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-stone-900 mb-1">New Customer?</p>
                    <p class="text-[11px] text-stone-500 font-light mb-4">
                        Create a customer account to track orders &amp; checkout faster.
                    </p>
                    <a href="{{ route('user.register') }}" class="inline-flex items-center justify-center w-full border border-stone-900 bg-white text-stone-900 py-3 px-5 text-[10px] font-bold uppercase tracking-[0.2em] hover:bg-stone-900 hover:text-white transition">
                        Create Customer Account
                    </a>
                </div>
                <p class="text-[10px] text-stone-400 text-center mt-4 tracking-wide">
                    Admin &amp; Super Admin accounts are provisioned internally and can sign in directly above.
                </p>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.getAttribute('data-toggle-password'));
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });
</script>
@endpush

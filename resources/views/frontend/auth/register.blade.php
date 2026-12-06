@extends('layouts.app')

@section('title', 'Create Customer Account')

@section('content')
<div class="auth-portal-wrap min-h-[calc(100vh-140px)] flex items-center justify-center py-10 md:py-16 px-4">
    <div class="auth-portal-card w-full max-w-4xl bg-white border border-stone-200 overflow-hidden flex flex-col md:flex-row">

        <!-- Left Editorial Brand Panel -->
        <div class="auth-visual-panel w-full md:w-[44%] p-8 md:p-12 flex flex-col justify-between text-white min-h-[240px] md:min-h-[580px]">
            <img
                src="{{ asset('frontend/images/hodie-1.jpeg') }}"
                alt="Marvique Customer Membership"
                class="absolute inset-0 w-full h-full object-cover object-center opacity-50"
            >

            <div class="relative z-10">
                <span class="inline-block border border-amber-400/40 bg-amber-400/10 text-amber-300 text-[10px] font-bold uppercase tracking-[0.28em] px-3.5 py-1.5 mb-6">
                    Customer Membership
                </span>
                <h2 class="text-3xl md:text-4xl font-serif leading-tight text-white mb-4">
                    Join The<br>
                    <span class="italic text-amber-300 font-normal">Marvique Club.</span>
                </h2>
                <p class="text-xs md:text-sm text-slate-300 font-light leading-relaxed max-w-xs">
                    Register as a customer to enjoy faster checkout, order history tracking, and early access to seasonal drops.
                </p>
            </div>

            <div class="relative z-10 mt-8 pt-6 border-t border-white/15 space-y-2 text-[11px] text-slate-300">
                <p class="flex items-center gap-2"><span class="text-amber-400">✓</span> Seamless order tracking</p>
                <p class="flex items-center gap-2"><span class="text-amber-400">✓</span> Faster Cash on Delivery checkout</p>
                <p class="flex items-center gap-2"><span class="text-amber-400">✓</span> Exclusive member offers</p>
            </div>
        </div>

        <!-- Right Registration Form Panel -->
        <div class="w-full md:w-[56%] p-8 sm:p-10 md:p-12 flex flex-col justify-center bg-white">
            <div class="mb-7">
                <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-700 mb-2">Customer Registration</p>
                <h1 class="text-3xl font-serif text-stone-900 mb-2">Create Account</h1>
                <p class="text-xs text-stone-500 font-light">
                    Fill in your details below to create your personal Marvique customer account.
                </p>
            </div>

            @if($errors->any())
                <div class="mb-5 flex items-start gap-2.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium px-4 py-3">
                    <svg class="w-4 h-4 shrink-0 mt-0.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('user.register.submit') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-[10px] font-bold uppercase tracking-[0.18em] text-stone-700 mb-2">Full Name</label>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="e.g. Tanvir Ahmed" class="auth-input">
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-[10px] font-bold uppercase tracking-[0.18em] text-stone-700 mb-2">Email Address</label>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com" class="auth-input">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-[10px] font-bold uppercase tracking-[0.18em] text-stone-700 mb-2">Password (min 8 characters)</label>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        <input id="password" type="password" name="password" required placeholder="Create a strong password" class="auth-input" style="padding-right: 2.75rem;">
                        <button type="button" data-toggle-password="password" class="auth-pwd-toggle" aria-label="Toggle password visibility">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-[10px] font-bold uppercase tracking-[0.18em] text-stone-700 mb-2">Confirm Password</label>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Repeat your password" class="auth-input" style="padding-right: 2.75rem;">
                        <button type="button" data-toggle-password="password_confirmation" class="auth-pwd-toggle" aria-label="Toggle confirm password visibility">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="auth-submit-btn w-full text-white py-4 text-[11px] font-bold uppercase tracking-[0.22em] flex items-center justify-center gap-2 cursor-pointer mt-2">
                    <span>Create Customer Account</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </button>
            </form>

            <div class="mt-7 pt-5 border-t border-stone-100 text-center text-xs text-stone-500">
                Already have an account?
                <a href="{{ route('user.login') }}" class="font-bold uppercase tracking-wider text-stone-900 hover:text-amber-700 ml-1 underline">Sign In</a>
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

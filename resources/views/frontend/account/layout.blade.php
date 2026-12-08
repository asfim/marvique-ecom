@extends('layouts.app')

@section('content')
<div class="mv-blog mv-account">
    <div class="mv-account-shell">
        <aside class="mv-account-side">
            <div class="mv-account-user">
                <span class="mv-account-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>{{ auth()->user()->email }}</small>
                </div>
            </div>

            <nav class="mv-account-menu" aria-label="Account">
                @foreach([
                    ['user.dashboard', 'Dashboard', 'user.dashboard'],
                    ['user.orders.index', 'My Orders', 'user.orders.*'],
                    ['user.cancel-requests', 'Cancel Requests', 'user.cancel-requests'],
                    ['user.profile.edit', 'Profile', 'user.profile.*'],
                ] as [$routeName, $label, $pattern])
                    <a href="{{ route($routeName) }}" @class(['is-active' => request()->routeIs($pattern)])>{{ $label }}</a>
                @endforeach
                <form method="POST" action="{{ route('user.logout') }}">
                    @csrf
                    <button type="submit">Log Out</button>
                </form>
            </nav>
        </aside>

        <section class="mv-account-main">
            @if(session('success'))
                <div class="mv-account-alert is-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mv-account-alert is-error">{{ session('error') }}</div>
            @endif

            @yield('account')
        </section>
    </div>
</div>
@endsection

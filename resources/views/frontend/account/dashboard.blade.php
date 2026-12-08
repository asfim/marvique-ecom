@extends('frontend.account.layout')

@section('title', 'My Dashboard')

@section('account')
<h1 class="mv-account-title">Welcome, {{ auth()->user()->name }}</h1>

<div class="mv-account-stats">
    @foreach(['Total Orders' => $totalOrders, 'In Progress' => $activeOrders, 'Delivered' => $deliveredOrders, 'Cancelled' => $cancelledOrders] as $label => $value)
        <div class="mv-account-card">
            <small>{{ $label }}</small>
            <strong>{{ $value }}</strong>
        </div>
    @endforeach
</div>

<div class="mv-account-card">
    <h2>Recent Orders</h2>
    @include('frontend.account._orders', ['orders' => $recentOrders])
</div>
@endsection

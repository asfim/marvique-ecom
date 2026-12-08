@extends('frontend.account.layout')

@section('title', 'My Orders')

@section('account')
<h1 class="mv-account-title">Order History</h1>

<form method="GET" action="{{ route('user.orders.index') }}" class="mv-account-search">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search invoice or item..." class="mv-input">
    <button type="submit" class="mv-account-btn">Search</button>
</form>

<div class="mv-account-card">
    @include('frontend.account._orders', ['orders' => $orders])
</div>

@include('frontend.account._pager', ['paginator' => $orders->withQueryString()])
@endsection

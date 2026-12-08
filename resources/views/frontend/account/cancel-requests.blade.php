@extends('frontend.account.layout')

@section('title', 'Cancel Requests')

@section('account')
<h1 class="mv-account-title">Cancel Requests</h1>

<div class="mv-account-card">
    @forelse($orders as $order)
        <a href="{{ route('user.orders.show', $order) }}" class="mv-account-row">
            <div>
                <strong>{{ $order->invoice_no }}</strong>
                <small>{{ $order->cancel_requested_at?->format('M d, Y h:i A') }} &middot; {{ $order->cancel_reason }}</small>
            </div>
            <span class="mv-status is-{{ $order->cancel_request_status }}">{{ $order->cancel_request_status }}</span>
        </a>
    @empty
        <div class="mv-account-empty">
            <p>You have not requested any cancellation. Open a pending order to request one.</p>
            <a href="{{ route('user.orders.index') }}" class="mv-footer-cta">My Orders &rarr;</a>
        </div>
    @endforelse
</div>

@include('frontend.account._pager', ['paginator' => $orders])
@endsection

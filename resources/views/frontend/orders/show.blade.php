@extends('frontend.account.layout')

@section('title', 'Order ' . $order->invoice_no)

@section('account')
<a href="{{ route('user.orders.index') }}" class="mv-blog-kicker">&larr; Back to Orders</a>
<h1 class="mv-account-title">{{ $order->invoice_no }}</h1>

<div class="mv-account-card">
    <div class="mv-account-row">
        <small>Placed on {{ $order->created_at?->format('M d, Y h:i A') }}</small>
        <span class="mv-status is-{{ $order->order_status }}">{{ $order->order_status }}</span>
    </div>
    @foreach($order->items as $item)
        <div class="mv-account-row">
            <div>
                <strong>{{ $item->product_name }}</strong>
                <small>Qty: {{ $item->quantity }} × ৳{{ number_format((float) $item->price, 0) }}</small>
            </div>
            <b>৳{{ number_format((float) $item->line_total, 0) }}</b>
        </div>
    @endforeach
    <div class="mv-account-row"><span>Subtotal</span><b>৳{{ number_format((float) $order->subtotal, 2) }}</b></div>
    @if((float) $order->discount_amount > 0)
        <div class="mv-account-row"><span>Discount</span><b>-৳{{ number_format((float) $order->discount_amount, 2) }}</b></div>
    @endif
    <div class="mv-account-row"><span>Shipping</span><b>{{ (float) $order->shipping_cost > 0 ? '৳' . number_format((float) $order->shipping_cost, 2) : 'FREE' }}</b></div>
    <div class="mv-account-row"><strong>Total</strong><b>৳{{ number_format((float) $order->total, 2) }}</b></div>
</div>

<div class="mv-account-card">
    <h2>Delivery Details</h2>
    <p>{{ $order->customer_name }}</p>
    <p>{{ $order->customer_phone }}</p>
    <p>{{ $order->customer_address }}</p>
</div>

@if($order->cancel_request_status)
    <div class="mv-account-card">
        <h2>Cancel Request: {{ ucfirst($order->cancel_request_status) }}</h2>
        <p>{{ $order->cancel_reason }}</p>
    </div>
@elseif($order->canRequestCancel())
    <form method="POST" action="{{ route('user.orders.cancel-request', $order) }}" class="mv-account-card">
        @csrf
        <h2>Request Cancellation</h2>
        <label for="cancel_reason" class="mv-label">Why do you want to cancel this order?</label>
        <textarea id="cancel_reason" name="cancel_reason" rows="3" maxlength="500" required class="mv-input">{{ old('cancel_reason') }}</textarea>
        @error('cancel_reason') <p class="mv-error">{{ $message }}</p> @enderror
        <button type="submit" class="mv-account-btn">Send Cancel Request</button>
    </form>
@endif
@endsection

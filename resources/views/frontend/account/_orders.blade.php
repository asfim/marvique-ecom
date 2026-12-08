@forelse($orders as $order)
    <a href="{{ route('user.orders.show', $order) }}" class="mv-account-row">
        <div>
            <strong>{{ $order->invoice_no }}</strong>
            <small>{{ $order->created_at?->format('M d, Y') }} &middot; {{ $order->items->count() }} item(s)</small>
        </div>
        <div class="mv-account-row-end">
            @if($order->cancel_request_status === 'pending')
                <span class="mv-status is-pending">Cancel requested</span>
            @endif
            <span class="mv-status is-{{ $order->order_status }}">{{ $order->order_status }}</span>
            <b>৳{{ number_format((float) $order->total, 0) }}</b>
        </div>
    </a>
@empty
    <div class="mv-account-empty">
        <p>No orders found.</p>
        <a href="{{ route('shop') }}" class="mv-footer-cta">Explore Collection &rarr;</a>
    </div>
@endforelse

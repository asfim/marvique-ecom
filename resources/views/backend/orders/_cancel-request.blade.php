@if($order->cancel_request_status)
    <div class="alert {{ $order->cancel_request_status === 'pending' ? 'alert-warning' : 'alert-secondary' }} d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <strong>Customer cancel request ({{ ucfirst($order->cancel_request_status) }})</strong>
            <div class="small">{{ $order->cancel_reason }}</div>
        </div>
        @if($order->cancel_request_status === 'pending')
            @can('edit-orders')
                <form method="POST" action="{{ route('admin.orders.cancel-request', $order) }}" class="d-flex gap-2">
                    @csrf
                    @method('PATCH')
                    <button type="submit" name="decision" value="approve" class="btn btn-danger btn-sm">Approve &amp; Cancel Order</button>
                    <button type="submit" name="decision" value="reject" class="btn btn-outline-secondary btn-sm">Reject</button>
                </form>
            @endcan
        @endif
    </div>
@endif

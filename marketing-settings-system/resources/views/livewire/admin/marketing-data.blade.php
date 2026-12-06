<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Marketing & Campaign Data</h2>
        <input type="text" wire:model.live="search" placeholder="Search Campaign, Phone or Order ID..." class="border border-gray-300 rounded-lg px-4 py-2 w-72">
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-700 uppercase text-xs">
                    <th class="px-4 py-3 border-b">Order ID & Date</th>
                    <th class="px-4 py-3 border-b">Customer Info</th>
                    <th class="px-4 py-3 border-b">Campaign Name</th>
                    <th class="px-4 py-3 border-b">Ad Content</th>
                    <th class="px-4 py-3 border-b">Source / Medium</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($orders as $order)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <span class="font-bold text-rose-600">{{ $order->order_number }}</span><br>
                        <span class="text-xs text-gray-500">{{ $order->created_at->format('d M Y, h:i A') }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="font-semibold">{{ $order->customer_name }}</span><br>
                        <span class="text-gray-600">{{ $order->customer_phone }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-bold">{{ $order->utm_campaign ?? 'N/A' }}</span>
                    </td>
                    <td class="px-4 py-3 text-gray-700">
                        {{ $order->utm_content ?? 'N/A' }}
                    </td>
                    <td class="px-4 py-3 text-gray-500">
                        {{ ucfirst($order->utm_source ?? 'Direct') }} / {{ $order->utm_medium ?? 'N/A' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-6 text-gray-500">No marketing data found yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</div>
<div class="max-w-4xl">
    <!-- Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Meta Pixel, CAPI & BizMation API</h1>
            <p class="text-sm text-gray-500">Configure Meta tracking, GTM Data Layer, and BizMation Order & Incomplete/Failed Order sync.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="button" wire:click="sendTestEvent" class="bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold px-3.5 py-2.5 rounded-lg shadow transition">
                <span wire:loading.remove wire:target="sendTestEvent">⚡ Test Meta CAPI</span>
                <span wire:loading wire:target="sendTestEvent">Sending...</span>
            </button>
            <button type="button" wire:click="sendTestBizmation" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3.5 py-2.5 rounded-lg shadow transition">
                <span wire:loading.remove wire:target="sendTestBizmation">📦 Test BizMation API</span>
                <span wire:loading wire:target="sendTestBizmation">Testing...</span>
            </button>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="bg-green-100 border-l-4 border-green-600 text-green-800 p-4 rounded mb-6 font-semibold text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Meta Test Result -->
    @if ($testResult)
        <div class="mb-6 p-4 rounded-xl border {{ ($testResult['success'] ?? false) ? 'bg-green-50 border-green-300 text-green-900' : 'bg-red-50 border-red-300 text-red-900' }}">
            <h4 class="font-bold text-sm mb-1">
                {{ ($testResult['success'] ?? false) ? '✅ Meta Server Event Received!' : '❌ Meta CAPI Test Failed' }}
            </h4>
            <p class="text-xs">{{ $testResult['message'] ?? ('Event ID: ' . ($testResult['event_id'] ?? '')) }}</p>
        </div>
    @endif

    <!-- BizMation Test Result -->
    @if ($bizTestResult)
        <div class="mb-6 p-4 rounded-xl border {{ ($bizTestResult['success'] ?? false) ? 'bg-emerald-50 border-emerald-300 text-emerald-900' : 'bg-red-50 border-red-300 text-red-900' }}">
            <h4 class="font-bold text-sm mb-1">
                {{ ($bizTestResult['success'] ?? false) ? '✅ BizMation Failed Order Sync Successful!' : '❌ BizMation API Test Failed' }}
            </h4>
            <p class="text-xs font-mono">{{ json_encode($bizTestResult['response'] ?? $bizTestResult['details'] ?? $bizTestResult['message']) }}</p>
        </div>
    @endif

    <form wire:submit.prevent="saveSettings" class="space-y-6">
        
        <!-- SECTION 1: BIZMATION ORDER & FAILED ORDER API -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
            <div class="flex items-center justify-between border-b pb-3">
                <div>
                    <h2 class="text-lg font-bold text-gray-800">📦 BizMation CRM & Order Sync</h2>
                    <p class="text-xs text-gray-500">Automatically sends confirmed orders and real-time incomplete/failed orders when a phone number is entered.</p>
                </div>
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" wire:model="is_bizmation_enabled" class="h-5 w-5 text-emerald-600 rounded">
                    <span class="ml-2 text-sm font-bold text-gray-800">Enable BizMation</span>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">BizMation Inventory ID (Store / User ID) *</label>
                    <input type="number" wire:model="bizmation_inventory_id" placeholder="e.g. 12345" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Check Duplicate Order</label>
                    <select wire:model="bizmation_check_duplicate" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-emerald-500">
                        <option value="No">No (Allow multiple orders)</option>
                        <option value="Yes">Yes (Block duplicate orders)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">BizMation Bearer Access Token *</label>
                <textarea wire:model="bizmation_token" rows="3" placeholder="Paste your BizMation API Access Token here..." class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-emerald-500 text-xs font-mono"></textarea>
            </div>
        </div>

        <!-- SECTION 2: META PIXEL, CAPI & GTM -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
            <h2 class="text-lg font-bold text-gray-800 border-b pb-3">📊 Meta Pixel, Server CAPI & Data Layer</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pb-4 border-b">
                <label class="flex items-center p-3.5 bg-gray-50 rounded-lg border cursor-pointer">
                    <input type="checkbox" wire:model="is_pixel_enabled" class="h-5 w-5 text-blue-600 rounded">
                    <div class="ml-3">
                        <span class="block text-sm font-bold text-gray-800">Browser Pixel</span>
                        <span class="text-xs text-gray-500">Client-side fbq()</span>
                    </div>
                </label>

                <label class="flex items-center p-3.5 bg-gray-50 rounded-lg border cursor-pointer">
                    <input type="checkbox" wire:model="is_capi_enabled" class="h-5 w-5 text-blue-600 rounded">
                    <div class="ml-3">
                        <span class="block text-sm font-bold text-gray-800">Server CAPI</span>
                        <span class="text-xs text-gray-500">Conversion API</span>
                    </div>
                </label>

                <label class="flex items-center p-3.5 bg-gray-50 rounded-lg border cursor-pointer">
                    <input type="checkbox" wire:model="is_datalayer_enabled" class="h-5 w-5 text-blue-600 rounded">
                    <div class="ml-3">
                        <span class="block text-sm font-bold text-gray-800">GTM DataLayer</span>
                        <span class="text-xs text-gray-500">window.dataLayer</span>
                    </div>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Meta Pixel ID *</label>
                    <input type="text" wire:model="pixel_id" placeholder="e.g. 123456789012345" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Test Event Code (Optional)</label>
                    <input type="text" wire:model="test_event_code" placeholder="e.g. TEST48291" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Conversion API (CAPI) Access Token *</label>
                <textarea wire:model="capi_token" rows="3" placeholder="EAA..." class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 text-xs font-mono"></textarea>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Google Tag Manager (GTM) ID (Optional)</label>
                <input type="text" wire:model="gtm_id" placeholder="e.g. GTM-XXXXXXX" class="w-full md:w-1/2 border-gray-300 rounded-lg shadow-sm focus:ring-blue-500">
            </div>

            <div class="pt-4 border-t flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded-lg shadow transition">
                    Save All Settings
                </button>
            </div>
        </div>
    </form>
</div>
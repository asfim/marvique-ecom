{{-- PART 1: Put at top of Blade view --}}\r\n    @php
        $mktSettings = \App\Models\MarketingSetting::current();
        $pixelId = trim($mktSettings->pixel_id ?? '');
        $pixelEnabled = (bool) ($mktSettings->is_pixel_enabled ?? true);
        $capiEnabled = (bool) ($mktSettings->is_capi_enabled ?? true);
        $dlEnabled = (bool) ($mktSettings->is_datalayer_enabled ?? true);

        // à§§. à¦•à¦¾à¦¸à§à¦Ÿà¦®à¦¾à¦°à§‡à¦° à¦¤à¦¥à§à¦¯ à¦ªà§à¦°à¦¸à§à¦¤à§à¦¤ à¦“ à¦¨à¦°à¦®à¦¾à¦²à¦¾à¦‡à¦œ à¦•à¦°à¦¾
        $rawName = trim($order->customer_name ?? '');
        $nameParts = preg_split('/\s+/', strtolower($rawName), 2);
        $firstName = $nameParts[0] ?? '';
        $lastName = $nameParts[1] ?? '';

        $rawPhone = trim($order->customer_phone ?? '');
        $normalizedPhone = \App\Services\MetaCapiService::normalizeBdPhone($rawPhone) ?? $rawPhone;
        $customerEmail = strtolower(trim($order->customer_email ?? $order->email ?? (auth()->user()->email ?? '')));
        $customerCity = strtolower(trim($order->city ?? 'dhaka'));
        $customerAddress = trim($order->shipping_address ?? '');
        $externalId = auth()->check() ? 'user_' . auth()->id() : ('guest_' . ($normalizedPhone ?: $order->order_number));

        \App\Services\MetaCapiService::rememberGuestCustomer([
            'name'  => $rawName,
            'phone' => $normalizedPhone,
            'email' => $customerEmail,
            'city'  => $customerCity,
        ]);

        // à§¨. à¦…à¦°à§à¦¡à¦¾à¦°à§‡à¦° à¦ªà§à¦°à§‹à¦¡à¦¾à¦•à§à¦Ÿ à¦²à¦¿à¦¸à§à¦Ÿ à¦ªà§à¦°à¦¸à§à¦¤à§à¦¤ à¦•à¦°à¦¾
        $metaContentIds = [];
        $metaContents = [];
        $dlItems = [];
        $totalQty = 0;
        $productNames = [];

        if (!empty($order->items) && is_iterable($order->items)) {
            foreach ($order->items as $item) {
                $itemId = (string) ($item->product_id ?? $item->id);
                $itemQty = max(1, (int) ($item->quantity ?? 1));
                $unitPrice = (float) ($item->price ?? $item->unit_price ?? ($itemQty > 0 ? (($item->total_price ?? 0) / $itemQty) : 0));
                $itemName = $item->product_name ?? 'Product';

                $metaContentIds[] = $itemId;
                $productNames[] = $itemName;
                $metaContents[] = [
                    'id'         => $itemId,
                    'quantity'   => $itemQty,
                    'item_price' => round($unitPrice, 2),
                ];
                $dlItems[] = [
                    'item_id'   => $itemId,
                    'item_name' => $itemName,
                    'price'     => round($unitPrice, 2),
                    'quantity'  => $itemQty,
                ];
                $totalQty += $itemQty;
            }
        }

        $metaContentIds = array_values(array_unique($metaContentIds));
        $orderTotal = (float) ($order->total_amount ?? 0);
        $shippingAmount = (float) ($order->shipping_charge ?? $order->shipping_cost ?? 0);
        $orderNumber = (string) ($order->order_number ?? $order->id);

        $pvEventId = 'pv_ty_' . $orderNumber . '_' . time();
        $purchaseEventId = 'pur_' . $orderNumber;
    @endphp\r\n\r\n{{-- PART 2: Put at bottom of Blade view --}}\r\n    <!-- ========================================== -->
    <!-- REAL-TIME META PIXEL + CAPI + DATALAYER ENGINE (PURCHASE + CUSTOMER INFO) -->
    <!-- ========================================== -->
    <div wire:ignore>
        <script>
            (function () {
                window.dataLayer = window.dataLayer || [];

                const config = {
                    pixelId: @js($pixelId),
                    pixelEnabled: @js($pixelEnabled),
                    capiEnabled: @js($capiEnabled),
                    dlEnabled: @js($dlEnabled),
                    capiUrl: '{{ route('meta.capi.track') }}',
                    csrf: '{{ csrf_token() }}'
                };

                const customerInfo = {
                    name: @js($rawName),
                    fn: @js($firstName),
                    ln: @js($lastName),
                    phone: @js($normalizedPhone),
                    email: @js($customerEmail),
                    city: @js($customerCity),
                    address: @js($customerAddress),
                    country: 'bd',
                    external_id: @js($externalId)
                };

                const orderData = {
                    orderNumber: @js($orderNumber),
                    purchaseEventId: @js($purchaseEventId),
                    pvEventId: @js($pvEventId),
                    value: Number({{ $orderTotal }}),
                    shipping: Number({{ $shippingAmount }}),
                    currency: 'BDT',
                    contentName: @js(implode(', ', $productNames)),
                    contentIds: @js($metaContentIds),
                    contents: @js($metaContents),
                    dlItems: @js($dlItems),
                    numItems: Number({{ $totalQty }}),
                    paymentMethod: @js($order->payment_method ?? 'cod')
                };

                function getCookie(name) {
                    const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
                    return match ? decodeURIComponent(match[2]) : null;
                }

                function ensureFbc() {
                    const params = new URLSearchParams(window.location.search);
                    const fbclid = params.get('fbclid');
                    if (fbclid && !getCookie('_fbc')) {
                        const val = 'fb.1.' + Date.now() + '.' + fbclid;
                        document.cookie = '_fbc=' + val + '; path=/; max-age=' + (90 * 86400) + '; SameSite=Lax';
                        return val;
                    }
                    return getCookie('_fbc');
                }

                if (config.pixelEnabled && config.pixelId) {
                    if (typeof window.fbq === 'undefined') {
                        !function(f,b,e,v,n,t,s)
                        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
                        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
                        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
                        n.queue=[];t=b.createElement(e);t.async=!0;
                        t.src=v;s=b.getElementsByTagName(e)[0];
                        s.parentNode.insertBefore(t,s)}(window, document,'script',
                        'https://connect.facebook.net/en_US/fbevents.js');
                    }

                    const advancedMatching = {
                        ph: customerInfo.phone || undefined,
                        fn: customerInfo.fn || undefined,
                        ln: customerInfo.ln || undefined,
                        ct: customerInfo.city || undefined,
                        em: customerInfo.email || undefined,
                        country: 'bd',
                        external_id: customerInfo.external_id || undefined
                    };

                    window.fbq('init', config.pixelId, advancedMatching);
                }

                function sendOrderTracking(eventName, eventId, customData, dlEventName = null, dlEcommerce = null) {
                    console.log('ðŸš€ [Meta Order Event]:', eventName, {
                        eventId: eventId,
                        customData: customData,
                        customerInfo: customerInfo
                    });

                    if (config.pixelEnabled && config.pixelId && typeof window.fbq === 'function') {
                        window.fbq('track', eventName, customData || {}, { eventID: eventId });
                    }

                    if (config.dlEnabled && dlEventName) {
                        window.dataLayer.push({ ecommerce: null });
                        window.dataLayer.push({
                            event: dlEventName,
                            event_id: eventId,
                            user_data: {
                                customer_name: customerInfo.name,
                                first_name: customerInfo.fn,
                                last_name: customerInfo.ln,
                                phone_number: customerInfo.phone,
                                email: customerInfo.email,
                                address: {
                                    street: customerInfo.address,
                                    city: customerInfo.city,
                                    country: 'BD'
                                }
                            },
                            ecommerce: dlEcommerce
                        });
                    }

                    if (config.capiEnabled) {
                        fetch(config.capiUrl, {
                            method: 'POST',
                            keepalive: true,
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': config.csrf,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                event_name: eventName,
                                event_id: eventId,
                                custom_data: customData || {},
                                customer_data: {
                                    name: customerInfo.name,
                                    phone: customerInfo.phone,
                                    email: customerInfo.email,
                                    city: customerInfo.city
                                },
                                fbp: getCookie('_fbp'),
                                fbc: ensureFbc(),
                                source_url: window.location.href
                            })
                        })
                        .then(res => res.json())
                        .then(data => console.log('ðŸ“¡ [Server CAPI Response - ' + eventName + ']:', data))
                        .catch(err => console.error('âŒ [Server CAPI Error]:', err));
                    }
                }

                setTimeout(function () {
                    sendOrderTracking('PageView', orderData.pvEventId, {}, null, null);

                    const storageKey = 'quicon_purchased_' + orderData.orderNumber;
                    let alreadyTracked = false;

                    try {
                        alreadyTracked = localStorage.getItem(storageKey) === '1';
                    } catch (e) {}

                    if (alreadyTracked) {
                        console.info('â„¹ï¸ [Meta Purchase Guard] Order #' + orderData.orderNumber + ' already tracked. Skipping duplicate Purchase event on reload.');
                        return;
                    }

                    try {
                        localStorage.setItem(storageKey, '1');
                    } catch (e) {}

                    const purchaseCustomData = {
                        order_id: orderData.orderNumber,
                        content_name: orderData.contentName,
                        content_ids: orderData.contentIds,
                        content_type: 'product',
                        contents: orderData.contents,
                        value: orderData.value,
                        currency: 'BDT',
                        num_items: orderData.numItems
                    };

                    const purchaseDlData = {
                        transaction_id: orderData.orderNumber,
                        value: orderData.value,
                        shipping: orderData.shipping,
                        currency: 'BDT',
                        payment_type: orderData.paymentMethod,
                        items: orderData.dlItems
                    };

                    sendOrderTracking('Purchase', orderData.purchaseEventId, purchaseCustomData, 'purchase', purchaseDlData);
                }, 300);
            })();
        </script>
    </div>

{{-- PART 1: Put at top of Blade view --}}\r\n    @php
        $mktSettings = \App\Models\MarketingSetting::current();
        $pixelId = trim($mktSettings->pixel_id ?? '');
        $pixelEnabled = (bool) ($mktSettings->is_pixel_enabled ?? true);
        $capiEnabled = (bool) ($mktSettings->is_capi_enabled ?? true);
        $dlEnabled = (bool) ($mktSettings->is_datalayer_enabled ?? true);

        $metaContentIds = [];
        $metaContents = [];
        $dlItems = [];
        $totalQty = 0;

        if (!empty($cart) && is_array($cart)) {
            foreach ($cart as $cartKey => $cItem) {
                $cleanId = (string) ($cItem['product_id'] ?? $cItem['id'] ?? explode('-', (string) $cartKey)[0]);
                $itemQty = max(1, (int) ($cItem['quantity'] ?? 1));
                $itemPrice = (float) ($cItem['price'] ?? 0);

                $metaContentIds[] = $cleanId;
                $metaContents[] = [
                    'id'         => $cleanId,
                    'quantity'   => $itemQty,
                    'item_price' => $itemPrice,
                ];
                $dlItems[] = [
                    'item_id'   => $cleanId,
                    'item_name' => $cItem['name'] ?? 'Product',
                    'price'     => $itemPrice,
                    'quantity'  => $itemQty,
                ];
                $totalQty += $itemQty;
            }
        }

        $metaContentIds = array_values(array_unique($metaContentIds));
        $cartValue = (float) ($subtotal ?? 0);
        $pvEventId = 'pv_cart_' . uniqid() . '_' . time();
        $vcEventId = 'vcart_' . uniqid() . '_' . time();
    @endphp\r\n\r\n{{-- PART 2: Put at bottom of Blade view --}}\r\n    <!-- ========================================== -->
    <!-- REAL-TIME META PIXEL + CAPI + DATALAYER ENGINE (CART PAGE) -->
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

                const cartSummary = {
                    hasItems: @js(!empty($cart) && count($cart) > 0),
                    contentIds: @js($metaContentIds),
                    contents: @js($metaContents),
                    dlItems: @js($dlItems),
                    value: Number({{ $cartValue }}),
                    numItems: Number({{ $totalQty }})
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

                // 1. Initialize Browser Meta Pixel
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
                        window.fbq('init', config.pixelId);
                    }
                }

                // Helper to fire Browser Pixel + Server CAPI + DataLayer
                function sendCartTracking(eventName, eventId, customData, isCustomEvent = false, dlEventName = null, dlEcommerce = null) {
                    console.log('ðŸš€ [Meta Cart Event]:', eventName, { eventId, customData });

                    if (config.pixelEnabled && config.pixelId && typeof window.fbq === 'function') {
                        const trackMethod = isCustomEvent ? 'trackCustom' : 'track';
                        window.fbq(trackMethod, eventName, customData || {}, { eventID: eventId });
                    }

                    if (config.dlEnabled && dlEventName) {
                        window.dataLayer.push({ ecommerce: null });
                        window.dataLayer.push({
                            event: dlEventName,
                            event_id: eventId,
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

                // 2. Fire Initial PageView & ViewCart only once per page load (No duplicate on Livewire quantity change)
                if (!window.__quiconCartPageTracked) {
                    window.__quiconCartPageTracked = true;

                    setTimeout(function () {
                        sendCartTracking('PageView', @js($pvEventId), {}, false, null, null);

                        if (cartSummary.hasItems) {
                            const vCartCustomData = {
                                content_ids: cartSummary.contentIds,
                                content_type: 'product',
                                contents: cartSummary.contents,
                                value: cartSummary.value,
                                currency: 'BDT',
                                num_items: cartSummary.numItems
                            };

                            const vCartDlData = {
                                currency: 'BDT',
                                value: cartSummary.value,
                                items: cartSummary.dlItems
                            };

                            sendCartTracking('ViewCart', @js($vcEventId), vCartCustomData, true, 'view_cart', vCartDlData);
                        }
                    }, 300);
                }

                // 3. Track '+' Quantity Increment as AddToCart (1 unit)
                window.quiconTrackCartPlus = function (itemId, itemName, itemPrice) {
                    const price = Number(itemPrice || 0);
                    const atcId = 'atc_cart_' + itemId + '_' + Date.now() + '_' + Math.floor(Math.random() * 1000);

                    const customData = {
                        content_name: itemName,
                        content_ids: [String(itemId)],
                        content_type: 'product',
                        contents: [{ id: String(itemId), quantity: 1, item_price: price }],
                        value: price,
                        currency: 'BDT',
                        num_items: 1
                    };

                    const dlData = {
                        currency: 'BDT',
                        value: price,
                        items: [{
                            item_id: String(itemId),
                            item_name: itemName,
                            price: price,
                            quantity: 1
                        }]
                    };

                    sendCartTracking('AddToCart', atcId, customData, false, 'add_to_cart', dlData);
                };

                // 4. Track Item Removal in GTM DataLayer
                window.quiconTrackCartRemove = function (itemId, itemName, itemPrice, qty) {
                    if (!config.dlEnabled) return;
                    const price = Number(itemPrice || 0);
                    const quantity = Math.max(1, Number(qty || 1));

                    window.dataLayer.push({ ecommerce: null });
                    window.dataLayer.push({
                        event: 'remove_from_cart',
                        ecommerce: {
                            currency: 'BDT',
                            value: Number((price * quantity).toFixed(2)),
                            items: [{
                                item_id: String(itemId),
                                item_name: itemName,
                                price: price,
                                quantity: quantity
                            }]
                        }
                    });
                };
            })();
        </script>
    </div>

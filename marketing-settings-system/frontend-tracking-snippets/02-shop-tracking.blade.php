{{-- PART 1: Put at top of Blade view --}}\r\n        @php
            $mktSettings = \App\Models\MarketingSetting::current();
            $pixelId = trim($mktSettings->pixel_id ?? '');
            $pixelEnabled = (bool) ($mktSettings->is_pixel_enabled ?? true);
            $capiEnabled = (bool) ($mktSettings->is_capi_enabled ?? true);
            $dlEnabled = (bool) ($mktSettings->is_datalayer_enabled ?? true);

            $pvEventId = 'pv_shop_' . uniqid() . '_' . time();
            $listEventId = 'vlist_shop_' . uniqid() . '_' . time();

            $shopContentIds = [];
            $shopDlItems = [];

            if (!empty($products) && is_iterable($products)) {
                foreach ($products as $idx => $pItem) {
                    $pId = (string) ($pItem->sku ?: $pItem->id);
                    $pPrice = (float) ($pItem->product_type === 'variable'
                        ? ($pItem->min_price ?? 0)
                        : ($pItem->selling_price ?: $pItem->regular_price));

                    $shopContentIds[] = $pId;
                    $shopDlItems[] = [
                        'item_id'       => $pId,
                        'item_name'     => $pItem->name,
                        'item_category' => optional($pItem->category)->name ?? 'Footwear',
                        'price'         => $pPrice,
                        'index'         => $idx + 1,
                    ];
                }
            }
        @endphp\r\n\r\n{{-- PART 2: Put at bottom of Blade view --}}\r\n        <!-- ========================================== -->
        <!-- REAL-TIME META PIXEL + CAPI + DATALAYER ENGINE (SHOP PAGE) -->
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

                    const listData = {
                        contentIds: @js($shopContentIds),
                        dlItems: @js($shopDlItems)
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
                            window.fbq('init', config.pixelId);
                        }
                    }

                    function sendShopTracking(eventName, eventId, customData, isCustom = false, dlEventName = null, dlEcommerce = null) {
                        console.log('ðŸš€ [Meta Shop Event]:', eventName, { eventId, customData });

                        if (config.pixelEnabled && config.pixelId && typeof window.fbq === 'function') {
                            window.fbq(isCustom ? 'trackCustom' : 'track', eventName, customData || {}, { eventID: eventId });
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

                    if (!window.__quiconShopTracked) {
                        window.__quiconShopTracked = true;
                        setTimeout(function () {
                            sendShopTracking('PageView', @js($pvEventId), {}, false, null, null);

                            if (listData.contentIds.length > 0) {
                                sendShopTracking('ViewCategory', @js($listEventId), {
                                    content_category: 'The Collection',
                                    content_ids: listData.contentIds,
                                    content_type: 'product'
                                }, true, 'view_item_list', {
                                    item_list_name: 'Shop Collection',
                                    items: listData.dlItems
                                });
                            }
                        }, 300);
                    }

                    window.quiconTrackShopAddToCart = function (itemId, itemName, itemCategory, itemPrice) {
                        const price = Number(itemPrice || 0);
                        const atcId = 'atc_shop_' + itemId + '_' + Date.now() + '_' + Math.floor(Math.random() * 1000);

                        const customData = {
                            content_name: itemName,
                            content_category: itemCategory || 'Footwear',
                            content_ids: [String(itemId)],
                            content_type: 'product',
                            contents: [{
                                id: String(itemId),
                                quantity: 1,
                                item_price: price
                            }],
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
                                item_category: itemCategory || 'Footwear',
                                price: price,
                                quantity: 1
                            }]
                        };

                        sendShopTracking('AddToCart', atcId, customData, false, 'add_to_cart', dlData);
                    };
                })();
            </script>
        </div>

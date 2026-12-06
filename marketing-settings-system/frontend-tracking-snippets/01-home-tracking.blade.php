{{-- PART 1: Put at top of Blade view --}}\r\n    @php
        $mktSettings = \App\Models\MarketingSetting::current();
        $pixelId = trim($mktSettings->pixel_id ?? '');
        $pixelEnabled = (bool) ($mktSettings->is_pixel_enabled ?? true);
        $capiEnabled = (bool) ($mktSettings->is_capi_enabled ?? true);
        $dlEnabled = (bool) ($mktSettings->is_datalayer_enabled ?? true);
        $pvEventId = 'pv_home_' . uniqid() . '_' . time();
    @endphp\r\n\r\n{{-- PART 2: Put at bottom of Blade view --}}\r\n    <!-- ========================================== -->
    <!-- REAL-TIME META PIXEL + CAPI + DATALAYER ENGINE (HOME PAGE) -->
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

                function sendHomeTracking(eventName, eventId, customData, dlEventName = null, dlEcommerce = null) {
                    console.log('ðŸš€ [Meta Home Event]:', eventName, { eventId, customData });

                    if (config.pixelEnabled && config.pixelId && typeof window.fbq === 'function') {
                        window.fbq('track', eventName, customData || {}, { eventID: eventId });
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

                // 2. Fire Initial PageView once per visit (Protected against category tab filter re-renders)
                if (!window.__quiconHomeTracked) {
                    window.__quiconHomeTracked = true;
                    setTimeout(function () {
                        sendHomeTracking('PageView', @js($pvEventId), {}, null, null);
                    }, 300);
                }

                // 3. Quick Add / Mobile Add to Cart Event Handler
                window.quiconTrackHomeAddToCart = function (itemId, itemName, itemCategory, itemPrice) {
                    const price = Number(itemPrice || 0);
                    const atcId = 'atc_home_' + itemId + '_' + Date.now() + '_' + Math.floor(Math.random() * 1000);

                    const customData = {
                        content_name: itemName,
                        content_category: itemCategory || 'Menswear',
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
                            item_category: itemCategory || 'Menswear',
                            price: price,
                            quantity: 1
                        }]
                    };

                    sendHomeTracking('AddToCart', atcId, customData, 'add_to_cart', dlData);
                };
            })();
        </script>
    </div>

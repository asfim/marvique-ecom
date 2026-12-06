{{-- PART 1: Put at top of Blade view --}}\r\n        $mktSettings = \App\Models\MarketingSetting::current();
        $pixelId = trim($mktSettings->pixel_id ?? '');
        $pixelEnabled = (bool) ($mktSettings->is_pixel_enabled ?? true);
        $capiEnabled = (bool) ($mktSettings->is_capi_enabled ?? true);
        $dlEnabled = (bool) ($mktSettings->is_datalayer_enabled ?? true);

        $trackingPrice = (float) ($product->product_type === 'variable' 
            ? ($product->min_price ?? 0) 
            : ($product->selling_price ?: $product->regular_price));
        $categoryName = optional($product->category)->name ?? 'Footwear';
        $contentId = (string) ($product->sku ?: $product->id);
        $requiredAttrs = ($product->product_type === 'variable' && is_array($product->attributes))
            ? array_column($product->attributes, 'name')
            : [];

        $pvEventId = 'pv_' . uniqid() . '_' . time();
        $vcEventId = 'vc_' . $product->id . '_' . uniqid();\r\n\r\n{{-- PART 2: Put at bottom of Blade view --}}\r\n    <!-- ========================================== -->
    <!-- REAL-TIME META PIXEL + CAPI + DATALAYER ENGINE -->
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
                    csrf: '{{ csrf_token() }}',
                    checkoutUrl: '{{ route('checkout') }}'
                };

                const productData = {
                    id: String(@js($contentId)),
                    name: @js($product->name),
                    category: @js($categoryName),
                    price: Number({{ $trackingPrice }}),
                    requiredAttrs: @js($requiredAttrs)
                };

                function getCookie(name) {
                    const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
                    return match ? decodeURIComponent(match[2]) : null;
                }

                function setBuyNowCookie(data) {
                    if (!data) {
                        document.cookie = 'quicon_buy_now_payload=; path=/; max-age=0; SameSite=Lax';
                        return;
                    }
                    const encoded = encodeURIComponent(JSON.stringify(data));
                    document.cookie = 'quicon_buy_now_payload=' + encoded + '; path=/; max-age=20; SameSite=Lax';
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
                if (config.pixelEnabled) {
                    if (config.pixelId) {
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
                    } else {
                        console.warn('âš ï¸ [Meta Tracking] Pixel ID is empty! Go to /admin/marketing-settings and save your Pixel ID.');
                    }
                }

                // Helper to send Browser + Server + DataLayer event with identical event_id
                window.quiconSendEvent = function (eventName, eventId, customData, dlEventName, dlEcommerce) {
                    console.log('ðŸš€ [Meta Event Fired]:', eventName, { eventId, customData });

                    // A. Browser Pixel
                    if (config.pixelEnabled && config.pixelId && typeof window.fbq === 'function') {
                        window.fbq('track', eventName, customData || {}, { eventID: eventId });
                    }

                    // B. GTM Data Layer
                    if (config.dlEnabled && dlEventName) {
                        window.dataLayer.push({ ecommerce: null });
                        window.dataLayer.push({
                            event: dlEventName,
                            event_id: eventId,
                            ecommerce: dlEcommerce
                        });
                    }

                    // C. Server-Side CAPI (Always fires to /meta-capi/track so you can inspect in Network Tab)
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
                };

                // 2. Fire Initial PageView & ViewContent once per page visit
                const pvEventId = @js($pvEventId);
                const vcEventId = @js($vcEventId);

                const vcCustomData = {
                    content_name: productData.name,
                    content_category: productData.category,
                    content_ids: [productData.id],
                    content_type: 'product',
                    contents: [{
                        id: productData.id,
                        quantity: 1,
                        item_price: productData.price
                    }],
                    value: productData.price,
                    currency: 'BDT'
                };

                const vcDlData = {
                    currency: 'BDT',
                    value: productData.price,
                    items: [{
                        item_id: productData.id,
                        item_name: productData.name,
                        item_category: productData.category,
                        price: productData.price,
                        quantity: 1
                    }]
                };

                // Slight 300ms delay so fbevents.js sets _fbp cookie before CAPI reads it
                setTimeout(function () {
                    window.quiconSendEvent('PageView', pvEventId, {}, null, null);
                    window.quiconSendEvent('ViewContent', vcEventId, vcCustomData, 'view_item', vcDlData);
                }, 300);

                // 3. Variation Check Helper
                function checkVariationsSelected($wire) {
                    if (!productData.requiredAttrs || productData.requiredAttrs.length === 0) return true;
                    const selected = ($wire && $wire.selectedAttributes) ? $wire.selectedAttributes : {};
                    for (const attr of productData.requiredAttrs) {
                        if (!selected[attr] || String(selected[attr]).trim() === '') {
                            const box = document.getElementById('variation-selector-box');
                            if (box) box.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            return false;
                        }
                    }
                    return true;
                }

                // 4. Fire AddToCart Event
                function fireAddToCartEvent($wire) {
                    const qty = Math.max(1, parseInt(($wire && $wire.quantity) ? $wire.quantity : 1));
                    const totalVal = Number((productData.price * qty).toFixed(2));
                    const atcEventId = 'atc_' + productData.id + '_' + Date.now() + '_' + Math.floor(Math.random() * 1000);

                    const atcCustomData = {
                        content_name: productData.name,
                        content_category: productData.category,
                        content_ids: [productData.id],
                        content_type: 'product',
                        contents: [{
                            id: productData.id,
                            quantity: qty,
                            item_price: productData.price
                        }],
                        value: totalVal,
                        currency: 'BDT',
                        num_items: qty
                    };

                    const atcDlData = {
                        currency: 'BDT',
                        value: totalVal,
                        items: [{
                            item_id: productData.id,
                            item_name: productData.name,
                            item_category: productData.category,
                            price: productData.price,
                            quantity: qty
                        }]
                    };

                    window.quiconSendEvent('AddToCart', atcEventId, atcCustomData, 'add_to_cart', atcDlData);
                }

                // 5. Button Click Handlers
                window.quiconHandleAddToCart = async function ($wire) {
                    setBuyNowCookie(null);
                    if (!checkVariationsSelected($wire)) {
                        await $wire.addToCart();
                        return;
                    }
                    fireAddToCartEvent($wire);
                    await $wire.addToCart();
                };

                window.quiconHandleBuyNow = async function ($wire) {
                    if (!checkVariationsSelected($wire)) {
                        setBuyNowCookie(null);
                        await $wire.addToCart();
                        return;
                    }

                    const selectedQty = Math.max(1, parseInt($wire.quantity) || 1);
                    const selectedAttrs = ($wire && $wire.selectedAttributes) ? $wire.selectedAttributes : {};

                    try {
                        // Phase 1: Check cart & remove existing entry for this product/variant first
                        setBuyNowCookie({
                            mode: 'pre_clear',
                            qty: selectedQty,
                            attrs: selectedAttrs
                        });
                        await $wire.$refresh();

                        // Phase 2: Add fresh item with exact selected quantity
                        $wire.quantity = selectedQty;
                        setBuyNowCookie({
                            mode: 'post_enforce',
                            qty: selectedQty,
                            attrs: selectedAttrs
                        });
                        fireAddToCartEvent($wire);
                        await $wire.addToCart();
                    } finally {
                        setBuyNowCookie(null);
                    }

                    window.location.href = config.checkoutUrl;
                };
            })();
        </script>
    </div>

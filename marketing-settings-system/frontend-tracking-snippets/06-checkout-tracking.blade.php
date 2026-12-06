{{-- PART 1: Put at top of Blade view --}}\r\n    @php
        $mktSettings = \App\Models\MarketingSetting::current();
        $pixelId = trim($mktSettings->pixel_id ?? '');
        $pixelEnabled = (bool) ($mktSettings->is_pixel_enabled ?? true);
        $capiEnabled = (bool) ($mktSettings->is_capi_enabled ?? true);
        $dlEnabled = (bool) ($mktSettings->is_datalayer_enabled ?? true);
        $bizEnabled = (bool) ($mktSettings->is_bizmation_enabled ?? true) && !empty($mktSettings->bizmation_token) && !empty($mktSettings->bizmation_inventory_id);
        $bizUid = \App\Services\BizmationService::getBrowserUid();

        $metaContentIds = [];
        $metaContents = [];
        $dlItems = [];
        $totalQty = 0;

        if (!empty($cartItems) && is_iterable($cartItems)) {
            foreach ($cartItems as $cartKey => $cItem) {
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
        $checkoutValue = (float) ($subtotal ?? 0);
        $pvEventId = 'pv_chk_' . uniqid() . '_' . time();
        $icEventId = 'ic_' . uniqid() . '_' . time();
    @endphp\r\n\r\n{{-- PART 2: Put at bottom of Blade view --}}\r\n    <!-- ========================================== -->
    <!-- REAL-TIME META PIXEL + CAPI + BIZMATION FAILED ORDER + AUTO ERROR SCROLL -->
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
                    bizEnabled: @js($bizEnabled),
                    bizUid: @js($bizUid),
                    capiUrl: '{{ route('meta.capi.track') }}',
                    bizFailedUrl: '{{ route('bizmation.failed.order') }}',
                    csrf: '{{ csrf_token() }}'
                };

                const checkoutSummary = {
                    hasItems: @js(!empty($cartItems) && count($cartItems) > 0),
                    contentIds: @js($metaContentIds),
                    contents: @js($metaContents),
                    dlItems: @js($dlItems),
                    value: Number({{ $checkoutValue }}),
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

                function getGuestInputs($wire) {
                    const nameEl = document.getElementById('chk_guest_name');
                    const phoneEl = document.getElementById('chk_guest_phone');
                    const cityEl = document.getElementById('chk_guest_city');
                    const addrEl = document.getElementById('chk_guest_address');

                    return {
                        name: nameEl ? nameEl.value.trim() : (($wire && $wire.name) ? $wire.name : ''),
                        phone: phoneEl ? phoneEl.value.trim() : (($wire && $wire.phone) ? $wire.phone : ''),
                        city: cityEl ? cityEl.value.trim() : (($wire && $wire.city) ? $wire.city : 'Dhaka'),
                        address: addrEl ? addrEl.value.trim() : (($wire && $wire.address) ? $wire.address : ''),
                        shipping_charge: ($wire && typeof $wire.shipping_charge !== 'undefined') ? Number($wire.shipping_charge) : 60
                    };
                }

                // Auto-Scroll to First Validation Error Function
                window.quiconScrollToFirstError = function () {
                    const firstError = document.querySelector('.checkout-error-msg');
                    if (!firstError) return false;

                    const group = firstError.closest('.checkout-field-group') || firstError;
                    group.scrollIntoView({ behavior: 'smooth', block: 'center' });

                    const input = group.querySelector('input, select, textarea');
                    if (input) {
                        setTimeout(function () {
                            input.focus({ preventScroll: true });
                        }, 300);
                    }
                    return true;
                };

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

                function sendCheckoutTracking(eventName, eventId, customData, customerData = {}, dlEventName = null, dlEcommerce = null) {
                    console.log('ðŸš€ [Meta Checkout Event]:', eventName, { eventId, customData, customerData });

                    if (config.pixelEnabled && config.pixelId && typeof window.fbq === 'function') {
                        window.fbq('track', eventName, customData || {}, { eventID: eventId });
                    }

                    if (config.dlEnabled && dlEventName) {
                        window.dataLayer.push({ ecommerce: null });
                        window.dataLayer.push({
                            event: dlEventName,
                            event_id: eventId,
                            user_data: customerData,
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
                                customer_data: customerData || {},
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

                // 2. Fire Initial PageView & InitiateCheckout once per visit
                if (!window.__quiconCheckoutTracked) {
                    window.__quiconCheckoutTracked = true;

                    setTimeout(function () {
                        sendCheckoutTracking('PageView', @js($pvEventId), {}, {}, null, null);

                        if (checkoutSummary.hasItems) {
                            const icCustomData = {
                                content_ids: checkoutSummary.contentIds,
                                content_type: 'product',
                                contents: checkoutSummary.contents,
                                value: checkoutSummary.value,
                                currency: 'BDT',
                                num_items: checkoutSummary.numItems
                            };

                            const icDlData = {
                                currency: 'BDT',
                                value: checkoutSummary.value,
                                items: checkoutSummary.dlItems
                            };

                            sendCheckoutTracking('InitiateCheckout', @js($icEventId), icCustomData, {}, 'begin_checkout', icDlData);
                        }
                    }, 300);
                }

                // 3. Real-time Guest Phone & BizMation Failed Order Sync (Handles +880, spaces, hyphens & Bangla digits)
                window.quiconSyncGuestData = function ($wire) {
                    const guest = getGuestInputs($wire);

                    // à§§. à¦¬à¦¾à¦‚à¦²à¦¾ à¦¸à¦‚à¦–à§à¦¯à¦¾ (à§¦-à§¯) à¦¥à¦¾à¦•à¦²à§‡ à¦‡à¦‚à¦°à§‡à¦œà¦¿ (0-9) à¦•à¦°à¦¾ à¦à¦¬à¦‚ à¦¸à§à¦ªà§‡à¦¸/à¦¹à¦¾à¦‡à¦«à§‡à¦¨/+ à¦®à§à¦›à§‡ à¦«à§‡à¦²à¦¾
                    const banglaMap = {'à§¦':'0','à§§':'1','à§¨':'2','à§©':'3','à§ª':'4','à§«':'5','à§¬':'6','à§­':'7','à§®':'8','à§¯':'9'};
                    let rawPhone = String(guest.phone || '').replace(/[à§¦-à§¯]/g, function (m) {
                        return banglaMap[m];
                    });
                    let digits = rawPhone.replace(/\D/g, '');

                    // à§¨. Normalize 008801..., 88001..., +8801..., 17... -> 01XXXXXXXXX
                    if (digits.startsWith('008801') && digits.length === 15) {
                        digits = digits.substring(4);
                    } else if (digits.startsWith('88001') && digits.length === 14) {
                        digits = digits.substring(3);
                    } else if (digits.startsWith('8801') && digits.length === 13) {
                        digits = digits.substring(2);
                    } else if (digits.startsWith('1') && digits.length === 10) {
                        digits = '0' + digits;
                    }

                    // à§©. à§§à§§ à¦¡à¦¿à¦œà¦¿à¦Ÿà§‡à¦° à¦¸à¦ à¦¿à¦• à¦¬à¦¾à¦‚à¦²à¦¾à¦¦à§‡à¦¶à¦¿ à¦¨à¦¾à¦®à§à¦¬à¦¾à¦° à¦•à¦¿ à¦¨à¦¾ à¦šà§‡à¦• à¦•à¦°à¦¾ (013-019xxxxxxxx)
                    const isValidBdPhone = /^01[3-9]\d{8}$/.test(digits);
                    if (!isValidBdPhone) return;

                    // à¦•à§à¦²à¦¿à¦¨ à¦•à¦°à¦¾ à§§à§§ à¦¡à¦¿à¦œà¦¿à¦Ÿà§‡à¦° à¦¨à¦¾à¦®à§à¦¬à¦¾à¦°à¦Ÿà¦¿ guest à¦…à¦¬à¦œà§‡à¦•à§à¦Ÿà§‡ à¦¸à§‡à¦Ÿ à¦•à¦°à¦¾
                    guest.phone = digits;

                    // A. Meta Pixel + CAPI + DataLayer-à¦ AddPaymentInfo à¦‡à¦­à§‡à¦¨à§à¦Ÿ à¦ªà¦¾à¦ à¦¾à¦¨à§‹ (à¦à¦•à¦¬à¦¾à¦°à¦‡ à¦«à¦¾à§Ÿà¦¾à¦° à¦¹à¦¬à§‡)
                    if (!window.__quiconGuestPhoneSynced) {
                        window.__quiconGuestPhoneSynced = true;
                        const apiEventId = 'api_' + Date.now() + '_' + Math.floor(Math.random() * 1000);

                        const customData = {
                            content_ids: checkoutSummary.contentIds,
                            content_type: 'product',
                            contents: checkoutSummary.contents,
                            value: checkoutSummary.value,
                            currency: 'BDT',
                            num_items: checkoutSummary.numItems
                        };

                        sendCheckoutTracking('AddPaymentInfo', apiEventId, customData, guest, 'add_shipping_info', {
                            currency: 'BDT',
                            value: checkoutSummary.value,
                            shipping_tier: guest.city,
                            items: checkoutSummary.dlItems
                        });
                    }

                    // B. BizMation-à¦ AJAX à¦à¦° à¦®à¦¾à¦§à§à¦¯à¦®à§‡ Real-Time Failed / Incomplete Order à¦ªà¦¾à¦ à¦¾à¦¨à§‹
                    if (config.bizEnabled && !window.__quiconSubmittingFinalOrder) {
                        const signature = [digits, guest.name, guest.city, guest.address, guest.shipping_charge].join('|');
                        if (window.__lastBizmationFailedSig === signature) {
                            return; // à¦¡à¦¾à¦Ÿà¦¾ à¦ªà¦°à¦¿à¦¬à¦°à§à¦¤à¦¨ à¦¨à¦¾ à¦¹à¦²à§‡ à¦¡à§à¦ªà§à¦²à¦¿à¦•à§‡à¦Ÿ à¦°à¦¿à¦•à§‹à§Ÿà§‡à¦¸à§à¦Ÿ à¦ªà¦¾à¦ à¦¾à¦¬à§‡ à¦¨à¦¾
                        }
                        window.__lastBizmationFailedSig = signature;

                        fetch(config.bizFailedUrl, {
                            method: 'POST',
                            keepalive: true,
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': config.csrf,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                uid: config.bizUid,
                                name: guest.name,
                                phone: digits,
                                city: guest.city,
                                address: guest.address,
                                shipping_charge: guest.shipping_charge
                            })
                        })
                        .then(res => res.json())
                        .then(data => console.log('ðŸ“¦ [BizMation Failed Order Synced]:', data))
                        .catch(err => console.error('âŒ [BizMation Failed Order Error]:', err));
                    }
                };

                // 4. Sync Guest Info & Trigger Error Auto-Scroll after Livewire validation response
                window.quiconCaptureGuestOnCheckout = function ($wire) {
                    window.__quiconSubmittingFinalOrder = true;
                    window.quiconSyncGuestData($wire);

                    let attempts = 0;
                    const checkTimer = setInterval(function () {
                        attempts++;
                        if (window.quiconScrollToFirstError() || attempts >= 15) {
                            window.__quiconSubmittingFinalOrder = false;
                            clearInterval(checkTimer);
                        }
                    }, 120);
                };

                document.addEventListener('livewire:init', function () {
                    if (window.Livewire && typeof window.Livewire.hook === 'function') {
                        window.Livewire.hook('commit', ({ succeed }) => {
                            succeed(() => {
                                setTimeout(() => window.quiconScrollToFirstError(), 60);
                            });
                        });
                    }
                });
            })();
        </script>
    </div>

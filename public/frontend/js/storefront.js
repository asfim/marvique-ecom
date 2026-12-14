/**
 * Marvique Storefront UI Interactions — Integrated with Laravel Backend Routes
 */
(function () {
    'use strict';

    const CFG = window.STOREFRONT_CONFIG || {
        csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
        searchUrl: '/products/search-api',
        cartUrl: '/cart',
        checkoutUrl: '/checkout',
        shopUrl: '/shop',
        orderStoreUrl: '/order/place',
        couponApplyUrl: '/coupon/apply',
    };

    const CART_STORAGE_KEY = 'marvique_cart_v1';
    const UTM_STORAGE_KEY = 'marvique_utm_v1';
    const MKT = CFG.marketing || {};

    // ------------------------------------------
    // 0. Real-Time Meta Pixel + CAPI + DataLayer + BizMation Engine
    // ------------------------------------------
    function getCookie(name) {
        const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
        return match ? decodeURIComponent(match[2]) : null;
    }

    function ensureFbc() {
        const params = new URLSearchParams(window.location.search);
        const fbclid = params.get('fbclid');
        if (fbclid && !getCookie('_fbc')) {
            const val = 'fb.1.' + Date.now() + '.' + fbclid;
            document.cookie = '_fbc=' + val + '; path=/; max-age=' + 90 * 86400 + '; SameSite=Lax';
            return val;
        }
        return getCookie('_fbc');
    }

    function normalizeBdPhone11(raw) {
        const banglaMap = { '০': '0', '১': '1', '২': '2', '৩': '3', '৪': '4', '৫': '5', '৬': '6', '৭': '7', '৮': '8', '৯': '9' };
        const ascii = String(raw || '').replace(/[০-৯]/g, (m) => banglaMap[m] || m);
        let digits = ascii.replace(/\D/g, '');
        if (digits.startsWith('008801') && digits.length === 15) {
            digits = digits.substring(4);
        } else if (digits.startsWith('88001') && digits.length === 14) {
            digits = digits.substring(3);
        } else if (digits.startsWith('8801') && digits.length === 13) {
            digits = digits.substring(2);
        } else if (digits.startsWith('1') && digits.length === 10) {
            digits = '0' + digits;
        }
        return /^01[3-9]\d{8}$/.test(digits) ? digits : null;
    }

    function initMetaPixel(advancedMatching) {
        if (!MKT.pixelEnabled || !MKT.pixelId) return;
        if (typeof window.fbq === 'undefined') {
            !(function (f, b, e, v, n, t, s) {
                if (f.fbq) return;
                n = f.fbq = function () {
                    n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments);
                };
                if (!f._fbq) f._fbq = n;
                n.push = n;
                n.loaded = !0;
                n.version = '2.0';
                n.queue = [];
                t = b.createElement(e);
                t.async = !0;
                t.src = v;
                s = b.getElementsByTagName(e)[0];
                s.parentNode.insertBefore(t, s);
            })(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
        }
        if (advancedMatching) {
            window.fbq('init', MKT.pixelId, advancedMatching);
        } else if (!window.__marviquePixelInited) {
            window.__marviquePixelInited = true;
            window.fbq('init', MKT.pixelId);
        }
    }

    function trackEvent(eventName, eventId, customData, options) {
        const opts = options || {};
        const isCustom = Boolean(opts.isCustom);
        const dlEventName = opts.dlEventName || null;
        const dlEcommerce = opts.dlEcommerce || null;
        const customerData = opts.customerData || {};
        const dlUserData = opts.dlUserData || null;

        if (MKT.pixelEnabled && MKT.pixelId && typeof window.fbq === 'function') {
            window.fbq(isCustom ? 'trackCustom' : 'track', eventName, customData || {}, { eventID: eventId });
        }

        if (MKT.dlEnabled && dlEventName) {
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({ ecommerce: null });
            const dlPayload = {
                event: dlEventName,
                event_id: eventId,
                ecommerce: dlEcommerce,
            };
            if (dlUserData) {
                dlPayload.user_data = dlUserData;
            }
            window.dataLayer.push(dlPayload);
        }

        if (MKT.capiEnabled && MKT.capiUrl && MKT.pixelId) {
            fetch(MKT.capiUrl, {
                method: 'POST',
                keepalive: true,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CFG.csrfToken,
                    Accept: 'application/json',
                },
                body: JSON.stringify({
                    event_name: eventName,
                    event_id: eventId,
                    custom_data: customData || {},
                    customer_data: customerData,
                    fbp: getCookie('_fbp'),
                    fbc: ensureFbc(),
                    source_url: window.location.href,
                }),
            }).catch(() => {});
        }
    }

    function trackAddToCart(itemId, itemName, itemCategory, unitPrice, qty) {
        const price = Number(unitPrice || 0);
        const quantity = Math.max(1, Number(qty || 1));
        const totalVal = Number((price * quantity).toFixed(2));
        const atcId = 'atc_' + itemId + '_' + Date.now() + '_' + Math.floor(Math.random() * 1000);

        trackEvent(
            'AddToCart',
            atcId,
            {
                content_name: itemName,
                content_category: itemCategory || 'Menswear',
                content_ids: [String(itemId)],
                content_type: 'product',
                contents: [{ id: String(itemId), quantity: quantity, item_price: price }],
                value: totalVal,
                currency: 'BDT',
                num_items: quantity,
            },
            {
                dlEventName: 'add_to_cart',
                dlEcommerce: {
                    currency: 'BDT',
                    value: totalVal,
                    items: [
                        {
                            item_id: String(itemId),
                            item_name: itemName,
                            item_category: itemCategory || 'Menswear',
                            price: price,
                            quantity: quantity,
                        },
                    ],
                },
            }
        );
    }

    function buildCartTrackingPayload(cart) {
        const contentIds = [];
        const contents = [];
        const dlItems = [];
        let value = 0;
        let numItems = 0;

        cart.forEach((item) => {
            const id = String(item.id);
            const qty = Math.max(1, Number(item.quantity || 1));
            const price = Number(item.price || 0);
            if (!contentIds.includes(id)) contentIds.push(id);
            contents.push({ id: id, quantity: qty, item_price: price });
            dlItems.push({ item_id: id, item_name: item.name, price: price, quantity: qty });
            value += price * qty;
            numItems += qty;
        });

        return { contentIds, contents, dlItems, value: Number(value.toFixed(2)), numItems };
    }

    function initPageMarketingTracking() {
        const pageData = window.MARVIQUE_PAGE_TRACKING;
        if (!pageData) {
            initMetaPixel();
            return;
        }

        if (pageData.page === 'order_success' && pageData.customerInfo) {
            const c = pageData.customerInfo;
            initMetaPixel({
                ph: c.phone || undefined,
                fn: c.fn || undefined,
                ln: c.ln || undefined,
                ct: c.city || undefined,
                em: c.email || undefined,
                country: 'bd',
                external_id: c.external_id || undefined,
            });
        } else {
            initMetaPixel();
        }

        setTimeout(() => {
            if (pageData.page === 'home') {
                trackEvent('PageView', pageData.pvEventId, {});
            } else if (pageData.page === 'shop' || pageData.page === 'category') {
                trackEvent('PageView', pageData.pvEventId, {});
                if (pageData.contentIds && pageData.contentIds.length) {
                    trackEvent(
                        'ViewCategory',
                        pageData.listEventId,
                        {
                            content_category: pageData.listName || 'Collection',
                            content_ids: pageData.contentIds,
                            content_type: 'product',
                        },
                        {
                            isCustom: true,
                            dlEventName: 'view_item_list',
                            dlEcommerce: {
                                item_list_name: pageData.listName || 'Collection',
                                items: pageData.dlItems || [],
                            },
                        }
                    );
                }
            } else if (pageData.page === 'product' && pageData.product) {
                const p = pageData.product;
                trackEvent('PageView', pageData.pvEventId, {});
                trackEvent(
                    'ViewContent',
                    pageData.vcEventId,
                    {
                        content_name: p.name,
                        content_category: p.category,
                        content_ids: [String(p.id)],
                        content_type: 'product',
                        contents: [{ id: String(p.id), quantity: 1, item_price: Number(p.price) }],
                        value: Number(p.price),
                        currency: 'BDT',
                    },
                    {
                        dlEventName: 'view_item',
                        dlEcommerce: {
                            currency: 'BDT',
                            value: Number(p.price),
                            items: [
                                {
                                    item_id: String(p.id),
                                    item_name: p.name,
                                    item_category: p.category,
                                    price: Number(p.price),
                                    quantity: 1,
                                },
                            ],
                        },
                    }
                );
            } else if (pageData.page === 'cart') {
                trackEvent('PageView', pageData.pvEventId, {});
                const cart = getCart();
                if (cart.length) {
                    const summary = buildCartTrackingPayload(cart);
                    trackEvent(
                        'ViewCart',
                        pageData.vcEventId,
                        {
                            content_ids: summary.contentIds,
                            content_type: 'product',
                            contents: summary.contents,
                            value: summary.value,
                            currency: 'BDT',
                            num_items: summary.numItems,
                        },
                        {
                            isCustom: true,
                            dlEventName: 'view_cart',
                            dlEcommerce: {
                                currency: 'BDT',
                                value: summary.value,
                                items: summary.dlItems,
                            },
                        }
                    );
                }
            } else if (pageData.page === 'checkout') {
                trackEvent('PageView', pageData.pvEventId, {});
                const cart = getCart();
                if (cart.length) {
                    const summary = buildCartTrackingPayload(cart);
                    trackEvent(
                        'InitiateCheckout',
                        pageData.icEventId,
                        {
                            content_ids: summary.contentIds,
                            content_type: 'product',
                            contents: summary.contents,
                            value: summary.value,
                            currency: 'BDT',
                            num_items: summary.numItems,
                        },
                        {
                            dlEventName: 'begin_checkout',
                            dlEcommerce: {
                                currency: 'BDT',
                                value: summary.value,
                                items: summary.dlItems,
                            },
                        }
                    );
                }
            } else if (pageData.page === 'order_success' && pageData.orderData) {
                const o = pageData.orderData;
                const c = pageData.customerInfo || {};
                trackEvent('PageView', pageData.pvEventId, {}, { customerData: c });

                const storageKey = 'marvique_purchased_' + o.orderNumber;
                let alreadyTracked = false;
                try {
                    alreadyTracked = localStorage.getItem(storageKey) === '1';
                } catch (e) {}
                if (alreadyTracked) return;
                try {
                    localStorage.setItem(storageKey, '1');
                } catch (e) {}

                trackEvent(
                    'Purchase',
                    pageData.purchaseEventId,
                    {
                        order_id: o.orderNumber,
                        content_name: o.contentName,
                        content_ids: o.contentIds,
                        content_type: 'product',
                        contents: o.contents,
                        value: Number(o.value),
                        currency: 'BDT',
                        num_items: Number(o.numItems),
                    },
                    {
                        customerData: {
                            name: c.name,
                            phone: c.phone,
                            email: c.email,
                            city: c.city,
                        },
                        dlEventName: 'purchase',
                        dlUserData: {
                            customer_name: c.name,
                            first_name: c.fn,
                            last_name: c.ln,
                            phone_number: c.phone,
                            email: c.email,
                            address: {
                                street: c.address,
                                city: c.city,
                                country: 'BD',
                            },
                        },
                        dlEcommerce: {
                            transaction_id: o.orderNumber,
                            value: Number(o.value),
                            shipping: Number(o.shipping),
                            currency: 'BDT',
                            payment_type: o.paymentMethod,
                            items: o.dlItems,
                        },
                    }
                );
            }
        }, 300);
    }

    function formatBdt(amount) {
        return '৳' + Number(amount || 0).toLocaleString('en-US', { maximumFractionDigits: 0 });
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function captureUtmParams() {
        try {
            const params = new URLSearchParams(window.location.search);
            const keys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content'];
            const found = {};
            let hasAny = false;
            keys.forEach((k) => {
                const v = params.get(k);
                if (v) {
                    found[k] = v;
                    hasAny = true;
                }
            });
            if (hasAny) {
                sessionStorage.setItem(UTM_STORAGE_KEY, JSON.stringify(found));
            }
        } catch (e) {}
    }

    function getUtmParams() {
        try {
            return JSON.parse(sessionStorage.getItem(UTM_STORAGE_KEY) || '{}') || {};
        } catch (e) {
            return {};
        }
    }

    function getCart() {
        try {
            const raw = localStorage.getItem(CART_STORAGE_KEY);
            if (!raw) return [];
            const parsed = JSON.parse(raw);
            return Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            return [];
        }
    }

    function saveCart(items) {
        try {
            localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(items));
        } catch (e) {}
        updateCartBadges();
        renderMiniCart();
        window.dispatchEvent(new CustomEvent('marvique:cart-updated'));
    }

    function addToCartItem(item, replaceExisting) {
        const cart = getCart();
        const attrKey = item.attributes
            ? Object.entries(item.attributes).map(([k, v]) => `${k}:${v}`).sort().join('|')
            : '';
        const key = attrKey ? `${item.id}-${attrKey}` : String(item.id);
        const existingIdx = cart.findIndex((c) => c.key === key);

        if (existingIdx > -1) {
            if (replaceExisting) {
                cart[existingIdx].quantity = Math.max(1, Number(item.quantity || 1));
            } else {
                cart[existingIdx].quantity += Math.max(1, Number(item.quantity || 1));
            }
            cart[existingIdx].price = Number(item.price || cart[existingIdx].price);
            cart[existingIdx].originalPrice = Number(item.originalPrice || item.price || cart[existingIdx].price);
        } else {
            cart.push({
                key: key,
                id: Number(item.id),
                name: item.name,
                price: Number(item.price || 0),
                originalPrice: Number(item.originalPrice || item.price || 0),
                quantity: Math.max(1, Number(item.quantity || 1)),
                image: item.image || '',
                attributes: item.attributes || {},
                freeShipping: Boolean(item.freeShipping),
            });
        }
        saveCart(cart);
        warnIfProductLocked(item.id);
        return cart;
    }

    // ------------------------------------------
    // Product-based 6-hour duplicate order locks (server is the source of truth)
    // ------------------------------------------
    const ORDER_LOCK_MESSAGE = 'You have already ordered this product. You can order it again after 6 hours.';

    /**
     * Ask the server which cart products are restricted for this customer.
     * Resolves to a map: productId -> { name, expiresAtMs }. The deadline is derived from the server's
     * remaining_seconds, so a wrong device clock does not affect the countdown.
     */
    function fetchProductLocks(productIds) {
        const ids = [...new Set((productIds || []).map(Number).filter((id) => id > 0))];
        if (!ids.length || !CFG.productLocksUrl) return Promise.resolve({});

        return fetch(CFG.productLocksUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': CFG.csrfToken,
            },
            body: JSON.stringify({ product_ids: ids }),
        })
            .then((res) => (res.ok ? res.json() : { restricted_products: [] }))
            .then((data) => buildLockMap(data.restricted_products))
            .catch(() => ({}));
    }

    function buildLockMap(restrictedProducts) {
        const map = {};
        (restrictedProducts || []).forEach((lock) => {
            map[Number(lock.product_id)] = {
                name: lock.product_name || '',
                expiresAtMs: Date.now() + Math.max(0, Number(lock.remaining_seconds || 0)) * 1000,
            };
        });
        return map;
    }

    function isItemLocked(item, lockMap) {
        const lock = lockMap[Number(item.id)];
        return Boolean(lock && lock.expiresAtMs > Date.now());
    }

    function formatLockCountdown(ms) {
        const totalSeconds = Math.max(0, Math.ceil(ms / 1000));
        const h = Math.floor(totalSeconds / 3600);
        const m = Math.floor((totalSeconds % 3600) / 60);
        const s = totalSeconds % 60;
        return `${h}h ${String(m).padStart(2, '0')}m ${String(s).padStart(2, '0')}s`;
    }

    function lockNoticeHtml(item, lockMap, removeAttr) {
        const lock = lockMap[Number(item.id)];
        return `
            <div class="mq-order-lock-notice mt-2 px-3 py-2" data-order-lock-notice>
                <p class="font-bold">${escapeHtml(ORDER_LOCK_MESSAGE)}</p>
                <p class="mt-1 uppercase tracking-wider">
                    Available again in <span class="font-bold" data-lock-countdown="${lock.expiresAtMs}">${formatLockCountdown(lock.expiresAtMs - Date.now())}</span>
                </p>
                <button type="button" ${removeAttr} class="mt-1 underline font-bold uppercase tracking-wider">Remove from bag</button>
            </div>`;
    }

    /**
     * Tick every countdown inside root; call onExpire once when any lock runs out. Returns a stop function.
     */
    function startLockCountdowns(root, onExpire) {
        let expired = false;
        const timer = setInterval(() => {
            const els = root.querySelectorAll('[data-lock-countdown]');
            if (!els.length) {
                clearInterval(timer);
                return;
            }
            els.forEach((el) => {
                const remaining = Number(el.dataset.lockCountdown) - Date.now();
                el.textContent = formatLockCountdown(remaining);
                if (remaining <= 0 && !expired) {
                    expired = true;
                    clearInterval(timer);
                    onExpire();
                }
            });
        }, 1000);
        return () => clearInterval(timer);
    }

    // Optional early warning on add-to-cart: the item is still added, but flagged.
    function warnIfProductLocked(productId) {
        fetchProductLocks([productId]).then((lockMap) => {
            if (lockMap[Number(productId)]) {
                showToast(ORDER_LOCK_MESSAGE, 'warning');
            }
        });
    }

    function updateCartBadges() {
        const cart = getCart();
        const count = cart.reduce((sum, item) => sum + Math.max(1, Number(item.quantity || 1)), 0);
        document.querySelectorAll('[data-cart-badge]').forEach((badge) => {
            badge.textContent = String(count);
            badge.classList.toggle('hidden', count <= 0);
        });
    }

    function renderMiniCart() {
        const itemsEl = document.getElementById('sh-cart-items');
        const footerEl = document.getElementById('sh-cart-footer');
        const countPill = document.getElementById('sh-cart-count-pill');
        const subtotalEl = document.getElementById('sh-cart-subtotal');
        if (!itemsEl) return;

        const cart = getCart();
        const totalQty = cart.reduce((sum, item) => sum + Math.max(1, Number(item.quantity || 1)), 0);
        const subtotal = cart.reduce((sum, item) => sum + Number(item.price || 0) * Math.max(1, Number(item.quantity || 1)), 0);

        if (countPill) countPill.textContent = String(totalQty);
        if (subtotalEl) subtotalEl.textContent = formatBdt(subtotal);

        if (cart.length === 0) {
            if (footerEl) footerEl.classList.add('hidden');
            itemsEl.innerHTML =
                `<div class="sh-cart-empty">` +
                `<div class="sh-cart-empty-text">Your shopping bag is empty.</div>` +
                `<a href="${escapeHtml(CFG.shopUrl || '/shop')}" class="sh-view-all-btn" style="max-width:210px;margin:0 auto;">Explore Collection</a>` +
                `</div>`;
            return;
        }

        if (footerEl) footerEl.classList.remove('hidden');

        itemsEl.innerHTML = cart
            .map((item, idx) => {
                const qty = Math.max(1, Number(item.quantity || 1));
                const lineTotal = Number(item.price || 0) * qty;
                const attrsText = item.attributes && typeof item.attributes === 'object'
                    ? Object.entries(item.attributes)
                          .map(([k, v]) => `${k}: ${v}`)
                          .join(' · ')
                    : '';

                return (
                    `<div class="sh-cart-item">` +
                    `<img src="${escapeHtml(item.image || '/frontend/images/hodie-1.jpeg')}" alt="${escapeHtml(item.name)}" class="sh-cart-item-img">` +
                    `<div class="sh-cart-item-info">` +
                    `<div class="sh-cart-item-name">${escapeHtml(item.name)}</div>` +
                    (attrsText ? `<div class="sh-cart-item-attrs">${escapeHtml(attrsText)}</div>` : '') +
                    `<div class="sh-cart-item-meta">` +
                    `<div class="sh-cart-qty-box">` +
                    `<button type="button" class="sh-cart-qty-btn" data-mini-cart-dec="${idx}" aria-label="Decrease quantity">&minus;</button>` +
                    `<span class="sh-cart-qty-val">${qty}</span>` +
                    `<button type="button" class="sh-cart-qty-btn" data-mini-cart-inc="${idx}" aria-label="Increase quantity">+</button>` +
                    `</div>` +
                    `<span class="sh-cart-item-price">${formatBdt(lineTotal)}</span>` +
                    `</div>` +
                    `</div>` +
                    `<button type="button" class="sh-cart-remove-btn" data-mini-cart-remove="${idx}" aria-label="Remove item" title="Remove">` +
                    `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>` +
                    `</button>` +
                    `</div>`
                );
            })
            .join('');
    }

    function initMiniCartDropdown() {
        const wrap = document.getElementById('sh-cart-wrap');
        const toggleBtn = document.getElementById('sh-cart-toggle');
        const dropdown = document.getElementById('sh-cart-dropdown');
        const closeBtn = document.getElementById('sh-cart-close');
        if (!wrap || !toggleBtn || !dropdown) return;

        const setOpen = (open) => {
            dropdown.classList.toggle('hidden', !open);
            toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open) {
                renderMiniCart();
            }
        };

        toggleBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const isCurrentlyHidden = dropdown.classList.contains('hidden');
            setOpen(isCurrentlyHidden);
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                setOpen(false);
            });
        }

        // Prevent clicks inside the dropdown (remove / qty / scroll) from ever collapsing it
        dropdown.addEventListener('click', (e) => {
            e.stopPropagation();

            const removeBtn = e.target.closest('[data-mini-cart-remove]');
            if (removeBtn) {
                const idx = parseInt(removeBtn.dataset.miniCartRemove, 10);
                const cart = getCart();
                if (!Number.isNaN(idx) && idx >= 0 && idx < cart.length) {
                    cart.splice(idx, 1);
                    saveCart(cart);
                }
                return;
            }

            const decBtn = e.target.closest('[data-mini-cart-dec]');
            if (decBtn) {
                const idx = parseInt(decBtn.dataset.miniCartDec, 10);
                const cart = getCart();
                if (!Number.isNaN(idx) && cart[idx]) {
                    if (Number(cart[idx].quantity || 1) > 1) {
                        cart[idx].quantity = Number(cart[idx].quantity) - 1;
                    } else {
                        cart.splice(idx, 1);
                    }
                    saveCart(cart);
                }
                return;
            }

            const incBtn = e.target.closest('[data-mini-cart-inc]');
            if (incBtn) {
                const idx = parseInt(incBtn.dataset.miniCartInc, 10);
                const cart = getCart();
                if (!Number.isNaN(idx) && cart[idx]) {
                    cart[idx].quantity = Number(cart[idx].quantity || 1) + 1;
                    saveCart(cart);
                }
            }
        });

        document.addEventListener('click', (e) => {
            if (!dropdown.classList.contains('hidden') && !wrap.contains(e.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !dropdown.classList.contains('hidden')) {
                setOpen(false);
            }
        });

        renderMiniCart();
    }

    function showToast(message, variant) {
        const isWarning = variant === 'warning';
        const existing = document.getElementById('storefront-toast');
        if (existing) existing.remove();

        const toast = document.createElement('div');
        toast.id = 'storefront-toast';
        toast.className = 'fixed bottom-5 right-5 text-white px-6 py-4 z-50 flex items-center text-xs font-bold uppercase tracking-widest shadow-xl rounded-sm';
        toast.style.backgroundColor = '#0B0B0B';
        toast.style.borderLeft = '4px solid #ED1B24';
        if (isWarning) toast.style.maxWidth = '420px';
        const iconPath = isWarning
            ? 'M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z'
            : 'M5 13l4 4L19 7';
        toast.innerHTML =
            '<svg class="w-5 h-5 mr-3 shrink-0" style="color:#ED1B24;" fill="none" stroke="currentColor" viewBox="0 0 24 24">' +
            `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${iconPath}"></path></svg>` +
            '<span></span>';
        toast.querySelector('span').textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.remove();
        }, isWarning ? 6000 : 3000);
    }

    // ------------------------------------------
    // 1. Mobile Navigation Drawer & Live Search
    // ------------------------------------------
    function initNavbar() {
        const mobileDrawer = document.getElementById('mobile-menu-drawer');
        const openBtn = document.querySelector('[data-open-mobile-menu]');
        const closeBtns = document.querySelectorAll('[data-close-mobile-menu]');

        if (mobileDrawer && openBtn) {
            openBtn.addEventListener('click', () => {
                mobileDrawer.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            });
            closeBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    mobileDrawer.classList.add('hidden');
                    document.body.style.overflow = '';
                });
            });
        }

        // Live Search backed by Laravel /products/search-api
        document.querySelectorAll('[data-live-search]').forEach((wrapper) => {
            const input = wrapper.querySelector('input');
            const triggerBtn = wrapper.querySelector('[data-search-trigger]');
            const dropdown = wrapper.querySelector('[data-search-results]');
            if (!input || !dropdown) return;

            let debounceTimer = null;
            let activeRequestId = 0;

            function performSearch() {
                const q = input.value.trim();
                if (q.length < 1) {
                    dropdown.classList.add('hidden');
                    return;
                }

                const reqId = ++activeRequestId;
                dropdown.innerHTML = '<div style="padding:18px;text-align:center;font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#737373;">Searching...</div>';
                dropdown.classList.remove('hidden');

                fetch(`${CFG.searchUrl}?q=${encodeURIComponent(q)}`, {
                    headers: { Accept: 'application/json' },
                })
                    .then((res) => (res.ok ? res.json() : []))
                    .then((matches) => {
                        if (reqId !== activeRequestId) return;
                        if (!Array.isArray(matches) || matches.length === 0) {
                            dropdown.innerHTML = '<div style="padding:22px 16px;text-align:center;font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#737373;">No products found</div>';
                        } else {
                            dropdown.innerHTML = matches
                                .map(
                                    (p) =>
                                        `<a href="${escapeHtml(p.url)}" style="display:flex;align-items:center;gap:12px;padding:11px 14px;border-bottom:1px solid #f5f5f4;text-decoration:none;transition:background 0.15s;" onmouseover="this.style.background='#FEF2F2'" onmouseout="this.style.background='#fff'">` +
                                        `<img src="${escapeHtml(p.image)}" alt="${escapeHtml(p.name)}" style="width:44px;height:52px;object-fit:cover;border-radius:8px;background:#f5f5f4;flex-shrink:0;">` +
                                        `<div style="flex:1;min-width:0;">` +
                                        `<div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;color:#737373;">${escapeHtml(p.category || 'Collection')}</div>` +
                                        `<div style="font-size:14px;font-weight:700;color:#0B0B0B;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-top:2px;">${escapeHtml(p.name)}</div>` +
                                        `<div style="font-size:14px;font-weight:800;color:#ED1B24;margin-top:2px;">৳${escapeHtml(p.formatted_price || p.price)}</div>` +
                                        `</div></a>`
                                )
                                .join('');
                        }
                        dropdown.classList.remove('hidden');
                    })
                    .catch(() => {
                        dropdown.classList.add('hidden');
                    });
            }

            input.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(performSearch, 180);
            });
            input.addEventListener('focus', () => {
                if (input.value.trim().length >= 1) {
                    performSearch();
                }
            });
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    performSearch();
                } else if (e.key === 'Escape') {
                    dropdown.classList.add('hidden');
                }
            });
            if (triggerBtn) {
                triggerBtn.addEventListener('click', () => {
                    input.focus();
                    if (input.value.trim().length >= 1) {
                        performSearch();
                    }
                });
            }
            document.addEventListener('click', (e) => {
                if (!wrapper.contains(e.target)) {
                    dropdown.classList.add('hidden');
                }
            });
        });

        // Quick Add Buttons on Home / Shop / Category
        document.querySelectorAll('[data-quick-add]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const item = {
                    id: btn.dataset.productId,
                    name: btn.dataset.productName || 'Product',
                    price: Number(btn.dataset.productPrice || 0),
                    originalPrice: Number(btn.dataset.productOriginalPrice || btn.dataset.productPrice || 0),
                    image: btn.dataset.productImage || '',
                    quantity: 1,
                    freeShipping: btn.dataset.freeShipping === 'true',
                };
                addToCartItem(item, false);
                trackAddToCart(item.id, item.name, btn.dataset.productCategory || 'Menswear', item.price, 1);
                showToast('Added to bag: ' + item.name);
            });
        });
    }

    // ------------------------------------------
    // 2. Home Page Category Tabs, Wishlist, Promo Copy, Reviews Carousel & Newsletter
    // ------------------------------------------
    function initHomePage() {
        const tabButtons = document.querySelectorAll('[data-home-tab]');
        const cards = document.querySelectorAll('[data-home-product]');
        const emptyFilterEl = document.getElementById('mv-home-filter-empty');
        if (tabButtons.length && cards.length) {
            tabButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const selected = btn.dataset.homeTab;
                    tabButtons.forEach((b) => {
                        const active = b === btn;
                        b.classList.toggle('is-active', active);
                        b.setAttribute('aria-selected', active ? 'true' : 'false');
                    });

                    let visibleCount = 0;
                    cards.forEach((card) => {
                        const cat = card.dataset.category || '';
                        const visible = selected === 'all' || cat === selected;
                        card.style.display = visible ? '' : 'none';
                        if (visible) visibleCount++;
                    });

                    if (emptyFilterEl) {
                        emptyFilterEl.style.display = visibleCount === 0 ? 'block' : 'none';
                    }
                });
            });
        }

        // Wishlist Heart Toggle (localStorage backed)
        const WISH_KEY = 'marvique_wishlist_v1';
        let wishlist = [];
        try {
            const parsed = JSON.parse(localStorage.getItem(WISH_KEY) || '[]');
            if (Array.isArray(parsed)) wishlist = parsed.map(String);
        } catch (e) {}

        document.querySelectorAll('[data-wish-btn]').forEach((btn) => {
            const pid = String(btn.dataset.productId || '');
            if (pid && wishlist.includes(pid)) {
                btn.classList.add('is-wished');
            }
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                if (!pid) return;
                const idx = wishlist.indexOf(pid);
                if (idx >= 0) {
                    wishlist.splice(idx, 1);
                    btn.classList.remove('is-wished');
                    showToast('Removed from wishlist');
                } else {
                    wishlist.push(pid);
                    btn.classList.add('is-wished');
                    showToast('Saved to wishlist: ' + (btn.dataset.productName || 'Item'));
                }
                try {
                    localStorage.setItem(WISH_KEY, JSON.stringify(wishlist));
                } catch (err) {}
            });
        });

        // Promo Banner Coupon Click-to-Copy
        document.querySelectorAll('[data-copy-coupon]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const code = btn.dataset.copyCoupon || '';
                if (!code) return;
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(code).catch(() => {});
                }
                showToast('Coupon code copied: ' + code);
            });
        });

        // Customer Reviews Horizontal Step Carousel
        const revTrack = document.getElementById('mv-rev-track');
        const revPrev = document.getElementById('mv-rev-prev');
        const revNext = document.getElementById('mv-rev-next');
        if (revTrack && revPrev && revNext) {
            const stepScroll = (dir) => {
                const firstCard = revTrack.querySelector('.mv-rev-card');
                const step = firstCard ? (firstCard.getBoundingClientRect().width + 20) : 360;
                const maxScroll = revTrack.scrollWidth - revTrack.clientWidth;
                if (dir > 0 && revTrack.scrollLeft >= maxScroll - 8) {
                    revTrack.scrollTo({ left: 0, behavior: 'smooth' });
                } else if (dir < 0 && revTrack.scrollLeft <= 8) {
                    revTrack.scrollTo({ left: maxScroll, behavior: 'smooth' });
                } else {
                    revTrack.scrollBy({ left: dir * step, behavior: 'smooth' });
                }
            };
            revPrev.addEventListener('click', () => stepScroll(-1));
            revNext.addEventListener('click', () => stepScroll(1));
        }

        const newsletterForm = document.getElementById('newsletter-form');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', (e) => {
                e.preventDefault();
                newsletterForm.reset();
                showToast('Subscribed! Welcome to Marvique updates.');
            });
        }

        // Dynamic N-Slide Hero Scroll-Stepping Showcase
        // Scroll down steps through slide 0 -> 1 -> ... -> N-1, then next scroll releases page normally.
        const heroSection = document.getElementById('mv-hero-section');
        const heroSlides = Array.from(document.querySelectorAll('#mv-hero-deck [data-hero-slide]'));
        const lookDots = Array.from(document.querySelectorAll('[data-hero-look]'));
        const scrollHintEl = document.getElementById('mv-hero-scroll-hint');

        if (heroSection && heroSlides.length > 1) {
            const totalSlides = heroSlides.length;
            let currentIndex = 0;
            let cooldownUntil = 0;
            const STEP_COOLDOWN_MS = 620;

            const updateHeroSlides = (targetIdx) => {
                currentIndex = Math.max(0, Math.min(totalSlides - 1, targetIdx));

                heroSlides.forEach((slideEl, idx) => {
                    slideEl.classList.remove('is-current', 'is-next', 'is-prev', 'is-hidden-right', 'is-hidden-left');
                    if (idx === currentIndex) {
                        slideEl.classList.add('is-current');
                    } else if (idx === currentIndex + 1) {
                        slideEl.classList.add('is-next');
                    } else if (idx === currentIndex - 1) {
                        slideEl.classList.add('is-prev');
                    } else if (idx > currentIndex + 1) {
                        slideEl.classList.add('is-hidden-right');
                    } else {
                        slideEl.classList.add('is-hidden-left');
                    }
                });

                lookDots.forEach((dot) => {
                    dot.classList.toggle('is-active', Number(dot.dataset.heroLook) === currentIndex);
                });

                if (scrollHintEl) {
                    scrollHintEl.textContent = currentIndex < totalSlides - 1 ? 'Scroll ↓' : 'Next ↓';
                }
            };

            const isHeroPinnedAtTop = () => {
                const rect = heroSection.getBoundingClientRect();
                return window.scrollY <= 24 && rect.top >= -30 && rect.bottom > 220;
            };

            // Mouse wheel / trackpad step-by-step scroll handler
            window.addEventListener(
                'wheel',
                (e) => {
                    if (!isHeroPinnedAtTop()) return;
                    if (Math.abs(e.deltaY) < 6) return;

                    const now = Date.now();
                    const goingDown = e.deltaY > 0;
                    const goingUp = e.deltaY < 0;

                    if (goingDown) {
                        if (now < cooldownUntil) {
                            // Absorb trackpad inertia right after stepping a slide so it never skips ahead
                            e.preventDefault();
                            return;
                        }
                        if (currentIndex < totalSlides - 1) {
                            e.preventDefault();
                            updateHeroSlides(currentIndex + 1);
                            cooldownUntil = now + STEP_COOLDOWN_MS;
                        }
                        // When already on the last slide and cooldown passed: allow normal downward page scroll!
                    } else if (goingUp) {
                        if (now < cooldownUntil) {
                            e.preventDefault();
                            return;
                        }
                        if (currentIndex > 0) {
                            e.preventDefault();
                            updateHeroSlides(currentIndex - 1);
                            cooldownUntil = now + STEP_COOLDOWN_MS;
                        }
                    }
                },
                { passive: false }
            );

            // Mobile / touch: each swipe shows the next (or previous) image while the image stage is on screen.
            // After the last image, the next swipe scrolls the page normally; scrolling back up steps back.
            const heroStage = document.getElementById('mv-hero-stage') || heroSection;
            const SWIPE_STEP_PX = 30;
            let heroGesture = null;

            const canStepHero = (direction) => (direction > 0 ? currentIndex < totalSlides - 1 : currentIndex > 0);

            const isHeroStageOnScreen = () => {
                const rect = heroStage.getBoundingClientRect();
                const tolerance = rect.height * 0.2;
                return rect.top >= -tolerance && rect.bottom <= window.innerHeight + tolerance;
            };

            window.addEventListener(
                'touchstart',
                (e) => {
                    heroGesture = e.touches && e.touches.length === 1
                        ? { startX: e.touches[0].clientX, startY: e.touches[0].clientY, decided: false, isHero: false, direction: 0, stepped: false }
                        : null;
                },
                { passive: true }
            );

            window.addEventListener(
                'touchmove',
                (e) => {
                    if (!heroGesture || !e.touches || e.touches.length !== 1) return;
                    const dy = heroGesture.startY - e.touches[0].clientY;
                    const dx = heroGesture.startX - e.touches[0].clientX;

                    // Decide on the first clear movement, before the browser starts native scrolling.
                    if (!heroGesture.decided) {
                        if (Math.max(Math.abs(dx), Math.abs(dy)) < 3) return;
                        heroGesture.decided = true;
                        heroGesture.direction = dy > 0 ? 1 : -1;
                        heroGesture.isHero = Math.abs(dy) > Math.abs(dx) && isHeroStageOnScreen() && canStepHero(heroGesture.direction);
                    }
                    if (!heroGesture.isHero) return;

                    if (e.cancelable) e.preventDefault();

                    const now = Date.now();
                    if (!heroGesture.stepped && Math.abs(dy) >= SWIPE_STEP_PX && now >= cooldownUntil) {
                        heroGesture.stepped = true;
                        updateHeroSlides(currentIndex + heroGesture.direction);
                        cooldownUntil = now + STEP_COOLDOWN_MS;
                    }
                },
                { passive: false }
            );

            const endHeroGesture = () => {
                heroGesture = null;
            };
            window.addEventListener('touchend', endHeroGesture, { passive: true });
            window.addEventListener('touchcancel', endHeroGesture, { passive: true });

            // A fast fling should not fly past the images: when the stage centre crosses the screen centre
            // and there are still images to show in that direction, hold the page with the stage centred.
            const isTouchDevice = window.matchMedia('(hover: none) and (pointer: coarse)').matches;
            if (isTouchDevice) {
                let lastScrollY = window.scrollY;
                let snapTargetY = null;
                let snapReleaseTimer = null;

                window.addEventListener(
                    'scroll',
                    () => {
                        const y = window.scrollY;

                        if (snapTargetY !== null) {
                            if (Math.abs(y - snapTargetY) > 1) {
                                window.scrollTo(0, snapTargetY);
                            }
                            return;
                        }

                        const direction = y > lastScrollY ? 1 : y < lastScrollY ? -1 : 0;
                        lastScrollY = y;
                        if (!direction || (heroGesture && heroGesture.isHero) || !canStepHero(direction)) return;

                        const rect = heroStage.getBoundingClientRect();
                        const centreOffset = rect.top + rect.height / 2 - window.innerHeight / 2;
                        const crossedGoingDown = direction > 0 && centreOffset <= 0 && centreOffset > -rect.height / 2;
                        const crossedGoingUp = direction < 0 && centreOffset >= 0 && centreOffset < rect.height / 2;

                        if (crossedGoingDown || crossedGoingUp) {
                            snapTargetY = Math.max(0, Math.round(y + centreOffset));
                            window.scrollTo(0, snapTargetY);
                            clearTimeout(snapReleaseTimer);
                            snapReleaseTimer = setTimeout(() => {
                                snapTargetY = null;
                                lastScrollY = window.scrollY;
                            }, 450);
                        }
                    },
                    { passive: true }
                );
            }

            // Clicking peeking slide or look switcher dot
            heroSlides.forEach((slideEl, idx) => {
                slideEl.addEventListener('click', () => {
                    if (idx !== currentIndex) {
                        updateHeroSlides(idx);
                    }
                });
            });

            lookDots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    updateHeroSlides(Number(dot.dataset.heroLook));
                });
            });

            updateHeroSlides(0);
        }
    }

    // ------------------------------------------
    // 3. Shop & Category Page Filters + Mobile Drawer
    // ------------------------------------------
    function initCatalogFilters() {
        const filterDrawer = document.getElementById('mobile-filter-drawer');
        const openFilterBtn = document.querySelector('[data-open-filter-drawer]');
        const closeFilterBtns = document.querySelectorAll('[data-close-filter-drawer]');

        if (filterDrawer && openFilterBtn) {
            openFilterBtn.addEventListener('click', () => {
                filterDrawer.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            });
            closeFilterBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    filterDrawer.classList.add('hidden');
                    document.body.style.overflow = '';
                });
            });
        }

        const grid = document.getElementById('catalog-product-grid');
        if (!grid) return;

        const cards = Array.from(grid.querySelectorAll('[data-catalog-card]'));
        const emptyState = document.getElementById('catalog-empty-state');
        const countLabel = document.getElementById('catalog-count-label');
        const activeBar = document.getElementById('active-filters-bar');
        const activeTags = document.getElementById('active-filters-tags');
        const sortSelect = document.getElementById('catalog-sort');
        const clearBtns = document.querySelectorAll('[data-clear-filters]');

        const state = {
            category: '',
            size: '',
            color: '',
            minPrice: '',
            maxPrice: '',
            sort: 'latest',
        };

        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('category')) {
            state.category = urlParams.get('category').toLowerCase();
            document.querySelectorAll('input[name="filter_category"], input[name="mobile_filter_category"]').forEach((r) => {
                if (r.value.toLowerCase() === state.category) r.checked = true;
            });
        }

        function applyFilters() {
            const visibleCards = cards.filter((card) => {
                const cat = (card.dataset.category || '').toLowerCase();
                const sizes = (card.dataset.sizes || '').toLowerCase().split(',').filter(Boolean);
                const colors = (card.dataset.colors || '').toLowerCase().split(',').filter(Boolean);
                const price = Number(card.dataset.price || 0);

                if (state.category && cat !== state.category) return false;
                if (state.size && !sizes.includes(state.size.toLowerCase())) return false;
                if (state.color && !colors.includes(state.color.toLowerCase())) return false;
                if (state.minPrice !== '' && price < Number(state.minPrice)) return false;
                if (state.maxPrice !== '' && price > Number(state.maxPrice)) return false;
                return true;
            });

            if (state.sort === 'price_low') {
                visibleCards.sort((a, b) => Number(a.dataset.price) - Number(b.dataset.price));
            } else if (state.sort === 'price_high') {
                visibleCards.sort((a, b) => Number(b.dataset.price) - Number(a.dataset.price));
            } else {
                visibleCards.sort((a, b) => Number(a.dataset.order) - Number(b.dataset.order));
            }

            cards.forEach((c) => c.classList.add('hidden'));
            visibleCards.forEach((c) => {
                c.classList.remove('hidden');
                grid.appendChild(c);
            });

            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCards.length > 0);
            }
            if (countLabel) {
                const total = visibleCards.length;
                countLabel.textContent =
                    total > 0 ? `Showing 1-${total} of ${total} pieces` : 'Showing 0-0 of 0 pieces';
            }

            if (activeBar && activeTags) {
                const tags = [];
                if (state.category) tags.push(state.category);
                if (state.size) tags.push('Size ' + state.size);
                if (state.color) tags.push(state.color);
                if (state.minPrice) tags.push('Min ৳' + state.minPrice);
                if (state.maxPrice) tags.push('Max ৳' + state.maxPrice);

                activeBar.classList.toggle('hidden', tags.length === 0);
                activeTags.innerHTML = tags
                    .map((t) => `<span class="bg-white border border-stone-200 text-stone-700 px-2.5 py-1 text-[9px] uppercase font-bold">${escapeHtml(t)}</span>`)
                    .join('');
            }

            const hasFilters = Boolean(state.category || state.size || state.color || state.minPrice || state.maxPrice);
            clearBtns.forEach((b) => {
                if (b.dataset.clearToggle === 'true') {
                    b.classList.toggle('hidden', !hasFilters);
                }
            });
        }

        function syncInputs(selector, value) {
            document.querySelectorAll(selector).forEach((el) => {
                if (el.type === 'radio') {
                    el.checked = el.value === value;
                } else {
                    el.value = value;
                }
            });
        }

        document.querySelectorAll('[data-filter-category]').forEach((el) => {
            el.addEventListener('change', () => {
                state.category = el.value.toLowerCase();
                syncInputs('[data-filter-category]', el.value);
                applyFilters();
            });
        });

        document.querySelectorAll('[data-filter-size]').forEach((el) => {
            el.addEventListener('change', () => {
                state.size = el.value;
                syncInputs('[data-filter-size]', el.value);
                applyFilters();
            });
        });

        document.querySelectorAll('[data-filter-color]').forEach((el) => {
            el.addEventListener('change', () => {
                state.color = el.value;
                syncInputs('[data-filter-color]', el.value);
                applyFilters();
            });
        });

        document.querySelectorAll('[data-filter-min]').forEach((el) => {
            el.addEventListener('input', () => {
                state.minPrice = el.value;
                syncInputs('[data-filter-min]', el.value);
                applyFilters();
            });
        });

        document.querySelectorAll('[data-filter-max]').forEach((el) => {
            el.addEventListener('input', () => {
                state.maxPrice = el.value;
                syncInputs('[data-filter-max]', el.value);
                applyFilters();
            });
        });

        if (sortSelect) {
            sortSelect.addEventListener('change', () => {
                state.sort = sortSelect.value;
                applyFilters();
            });
        }

        clearBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                state.category = '';
                state.size = '';
                state.color = '';
                state.minPrice = '';
                state.maxPrice = '';
                syncInputs('[data-filter-category]', '');
                document.querySelectorAll('[data-filter-size], [data-filter-color]').forEach((r) => (r.checked = false));
                syncInputs('[data-filter-min]', '');
                syncInputs('[data-filter-max]', '');
                applyFilters();
            });
        });

        applyFilters();
    }

    // ------------------------------------------
    // 4. Product Details Page (Gallery, Variants, Size Chart, Qty, Buy Now)
    // ------------------------------------------
    function initProductDetails() {
        const root = document.getElementById('product-details-page');
        if (!root) return;

        let variants = [];
        try {
            variants = JSON.parse(root.dataset.variants || '[]') || [];
        } catch (e) {
            variants = [];
        }

        const activeVariants = variants.filter(
            (v) => v && v.combo && typeof v.combo === 'object' && v.active !== false
        );

        let currentPrice = Number(root.dataset.productPrice || 0);
        let currentOriginalPrice = Number(root.dataset.productOriginalPrice || currentPrice);
        let currentImage = root.dataset.productImage || '';

        const priceCurrentEl = document.getElementById('pd-price-current');
        const priceRegularEl = document.getElementById('pd-price-regular');
        const pricePrefixEl = document.getElementById('pd-price-prefix');
        const skuDisplayEl = document.getElementById('pd-sku-display');
        const mainImg = document.getElementById('pd-main-image');
        const mainVideoWrap = document.getElementById('pd-main-video-wrap');
        const mainVideoEl = document.getElementById('pd-main-video');
        const mainYoutubeEl = document.getElementById('pd-main-youtube');
        const videoThumbBtn = document.querySelector('[data-gallery-video]');
        const videoThumbPreview = document.getElementById('pd-video-thumb-preview');
        const thumbButtons = Array.from(document.querySelectorAll('[data-gallery-thumb]'));

        // Capture 1st/2nd frame (~0.5s) as the uploaded video thumbnail preview
        if (videoThumbPreview) {
            videoThumbPreview.addEventListener('loadedmetadata', () => {
                try {
                    const seekTo = videoThumbPreview.duration && videoThumbPreview.duration > 0.6 ? 0.5 : 0.1;
                    videoThumbPreview.currentTime = seekTo;
                } catch (e) {
                    // ignore seek restrictions
                }
            });
        }

        function setActiveThumb(activeEl) {
            if (videoThumbBtn) {
                const active = videoThumbBtn === activeEl;
                videoThumbBtn.classList.toggle('border-stone-900', active);
                videoThumbBtn.classList.toggle('border-stone-200', !active);
            }
            thumbButtons.forEach((b) => {
                const active = b === activeEl;
                b.classList.toggle('border-stone-900', active);
                b.classList.toggle('border-stone-200', !active);
            });
        }

        function showMainVideo() {
            if (!mainVideoWrap) return;
            mainVideoWrap.classList.remove('hidden');
            if (mainImg) mainImg.classList.add('hidden');
            if (mainVideoEl) {
                mainVideoEl.play().catch(() => {});
            }
            if (mainYoutubeEl && mainYoutubeEl.dataset.embedSrc) {
                if (mainYoutubeEl.getAttribute('src') !== mainYoutubeEl.dataset.embedSrc) {
                    mainYoutubeEl.setAttribute('src', mainYoutubeEl.dataset.embedSrc);
                }
            }
            if (videoThumbBtn) setActiveThumb(videoThumbBtn);
        }

        function showMainImage(url) {
            if (mainVideoWrap) {
                mainVideoWrap.classList.add('hidden');
            }
            if (mainVideoEl) {
                mainVideoEl.pause();
            }
            if (mainYoutubeEl) {
                mainYoutubeEl.setAttribute('src', '');
            }
            if (mainImg) {
                if (url) mainImg.src = url;
                mainImg.classList.remove('hidden');
            }
        }

        function resolveVariantImageUrl(imgPath) {
            if (!imgPath) return '';
            const raw = String(imgPath).trim();
            if (!raw) return '';
            return /^https?:\/\//i.test(raw) ? raw : '/storage/' + raw.replace(/^\/+/, '');
        }

        function normalizeImagePath(url) {
            if (!url) return '';
            try {
                return new URL(url, window.location.origin).pathname;
            } catch (e) {
                return String(url);
            }
        }

        function highlightThumbnailByUrl(url) {
            if (!thumbButtons.length || !url) return;
            const targetPath = normalizeImagePath(url);
            let matchedBtn = null;
            thumbButtons.forEach((b) => {
                const isMatch = normalizeImagePath(b.dataset.galleryThumb) === targetPath;
                if (isMatch && !matchedBtn) matchedBtn = b;
            });
            if (!matchedBtn) return;
            setActiveThumb(matchedBtn);
        }

        // Quantity Sync (Desktop + Mobile Sticky Bar)
        const qtyInput = document.getElementById('pd-qty-input');
        const mobileQtyText = document.getElementById('pd-mobile-qty');
        let quantity = 1;

        function setQty(val) {
            quantity = Math.max(1, parseInt(val, 10) || 1);
            if (qtyInput) qtyInput.value = quantity;
            if (mobileQtyText) mobileQtyText.textContent = String(quantity);
        }

        document.querySelectorAll('[data-qty-dec]').forEach((b) => b.addEventListener('click', () => setQty(quantity - 1)));
        document.querySelectorAll('[data-qty-inc]').forEach((b) => b.addEventListener('click', () => setQty(quantity + 1)));
        if (qtyInput) {
            qtyInput.addEventListener('input', () => setQty(qtyInput.value));
        }

        // Dynamic Variant Matching & Strict Compatibility Pairing
        const attrGroups = Array.from(document.querySelectorAll('#variation-selector-box [data-attr-group]'));

        function readSelectedAttrs() {
            const selected = {};
            const missing = [];
            attrGroups.forEach((groupEl) => {
                const attrName = groupEl.dataset.attrGroup;
                const checked = groupEl.querySelector('input[type="radio"]:checked:not(:disabled)');
                if (checked) {
                    selected[attrName] = checked.value;
                } else {
                    missing.push(attrName);
                }
            });
            return { selected, missing };
        }

        function findMatchingVariant(selectedAttrs) {
            if (!activeVariants.length || !Object.keys(selectedAttrs).length) return null;
            return (
                activeVariants.find((v) =>
                    Object.entries(selectedAttrs).every(
                        ([k, val]) => String(v.combo[k] || '').toLowerCase() === String(val).toLowerCase()
                    )
                ) || null
            );
        }

        function findVariantByImageUrl(url) {
            if (!activeVariants.length || !url) return null;
            const targetPath = normalizeImagePath(url);
            return (
                activeVariants.find((v) => {
                    if (!v.image) return false;
                    return normalizeImagePath(resolveVariantImageUrl(v.image)) === targetPath;
                }) || null
            );
        }

        function syncAttributeCompatibility() {
            if (!activeVariants.length || !attrGroups.length) return;

            const prefixSelected = {};

            attrGroups.forEach((groupEl) => {
                const attrName = groupEl.dataset.attrGroup;
                const radios = Array.from(groupEl.querySelectorAll('input[type="radio"]'));

                // Find active variants matching all previously resolved groups
                const matchingVariants = activeVariants.filter((v) =>
                    Object.entries(prefixSelected).every(
                        ([k, val]) => String(v.combo[k] || '').toLowerCase() === String(val).toLowerCase()
                    )
                );

                const validValues = new Set(
                    matchingVariants
                        .map((v) => String(v.combo[attrName] || '').toLowerCase())
                        .filter(Boolean)
                );

                let validCheckedRadio = null;
                let firstValidRadio = null;

                radios.forEach((radio) => {
                    const isAvailable = validValues.has(String(radio.value).toLowerCase());
                    radio.disabled = !isAvailable;

                    const labelEl = radio.closest('label');
                    if (labelEl) {
                        labelEl.classList.toggle('attr-option-disabled', !isAvailable);
                    }

                    if (!isAvailable && radio.checked) {
                        radio.checked = false;
                    }

                    if (isAvailable) {
                        if (!firstValidRadio) firstValidRadio = radio;
                        if (radio.checked) validCheckedRadio = radio;
                    }
                });

                if (!validCheckedRadio && firstValidRadio) {
                    firstValidRadio.checked = true;
                    validCheckedRadio = firstValidRadio;
                }

                if (validCheckedRadio) {
                    prefixSelected[attrName] = validCheckedRadio.value;
                }
            });
        }

        function selectVariantByCombo(combo) {
            if (!combo || typeof combo !== 'object' || !attrGroups.length) return;

            attrGroups.forEach((groupEl) => {
                const attrName = groupEl.dataset.attrGroup;
                const targetVal = combo[attrName];
                if (targetVal === undefined || targetVal === null) return;

                const radios = Array.from(groupEl.querySelectorAll('input[type="radio"]'));
                radios.forEach((radio) => {
                    const isMatch = String(radio.value).toLowerCase() === String(targetVal).toLowerCase();
                    if (isMatch) {
                        radio.disabled = false;
                        const labelEl = radio.closest('label');
                        if (labelEl) labelEl.classList.remove('attr-option-disabled');
                        radio.checked = true;
                    }
                });
            });

            syncAttributeCompatibility();
            updateVariantDisplay();
        }

        function computeVariantPricing(variant) {
            const reg = Number(variant.price || root.dataset.productOriginalPrice || 0);
            const discType = variant.discount_type || '';
            const discVal = Number(variant.discount || 0);
            let eff = reg;
            if (discVal > 0) {
                if (discType === 'percent') {
                    eff = Math.max(0, Math.round((reg - reg * (discVal / 100)) * 100) / 100);
                } else if (discType === 'fixed' || discType === 'flat') {
                    eff = Math.max(0, Math.round((reg - discVal) * 100) / 100);
                }
            }
            return { eff, reg };
        }

        function updateSelectedLabels(selected) {
            attrGroups.forEach((groupEl) => {
                const attrName = groupEl.dataset.attrGroup;
                const labelSpan = groupEl.querySelector('[data-selected-label]');
                if (labelSpan) {
                    labelSpan.textContent = selected[attrName] ? '— ' + selected[attrName] : '';
                }
            });
        }

        function updateVariantDisplay(isInitialLoad = false) {
            const { selected, missing } = readSelectedAttrs();
            updateSelectedLabels(selected);
            if (missing.length > 0) return;

            const matched = findMatchingVariant(selected);
            if (!matched) return;

            const { eff, reg } = computeVariantPricing(matched);
            currentPrice = eff;
            currentOriginalPrice = reg;

            if (pricePrefixEl) pricePrefixEl.classList.add('hidden');
            if (priceCurrentEl) priceCurrentEl.textContent = formatBdt(eff);
            if (priceRegularEl) {
                if (eff < reg) {
                    priceRegularEl.textContent = formatBdt(reg);
                    priceRegularEl.classList.remove('hidden');
                } else {
                    priceRegularEl.classList.add('hidden');
                }
            }
            if (skuDisplayEl && matched.sku) {
                skuDisplayEl.textContent = matched.sku;
            }
            if (matched.image) {
                const imgUrl = resolveVariantImageUrl(matched.image);
                if (imgUrl) {
                    currentImage = imgUrl;
                    if (!isInitialLoad || !mainVideoWrap) {
                        showMainImage(imgUrl);
                        highlightThumbnailByUrl(imgUrl);
                    }
                }
            }
        }

        if (videoThumbBtn) {
            videoThumbBtn.addEventListener('click', showMainVideo);
        }

        // Gallery thumbnails (clicking a variant image selects its attributes & price/SKU too)
        thumbButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const thumbUrl = btn.dataset.galleryThumb || '';
                if (thumbUrl) {
                    currentImage = thumbUrl;
                    showMainImage(thumbUrl);
                }
                setActiveThumb(btn);

                let combo = null;
                if (btn.dataset.variantCombo) {
                    try {
                        combo = JSON.parse(btn.dataset.variantCombo);
                    } catch (e) {
                        combo = null;
                    }
                }
                if (!combo && thumbUrl) {
                    const matchedByImg = findVariantByImageUrl(thumbUrl);
                    if (matchedByImg && matchedByImg.combo) {
                        combo = matchedByImg.combo;
                    }
                }
                if (combo) {
                    selectVariantByCombo(combo);
                }
            });
        });

        document.querySelectorAll('#variation-selector-box input[type="radio"]').forEach((radio) => {
            radio.addEventListener('change', () => {
                syncAttributeCompatibility();
                updateVariantDisplay(false);
            });
        });

        syncAttributeCompatibility();
        updateVariantDisplay(true);

        // Size Chart Drawer
        const sizeDrawer = document.getElementById('size-chart-drawer');
        const openSizeBtn = document.querySelector('[data-open-size-chart]');
        const closeSizeBtns = document.querySelectorAll('[data-close-size-chart]');

        function closeSizeDrawer() {
            if (sizeDrawer) sizeDrawer.classList.add('hidden');
            document.body.style.overflow = '';
        }

        if (sizeDrawer && openSizeBtn) {
            openSizeBtn.addEventListener('click', () => {
                sizeDrawer.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            });
            closeSizeBtns.forEach((b) => b.addEventListener('click', closeSizeDrawer));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !sizeDrawer.classList.contains('hidden')) {
                    closeSizeDrawer();
                }
            });

            sizeDrawer.querySelectorAll('[data-hoodie-size]').forEach((row) => {
                row.addEventListener('click', () => {
                    const chosenSize = row.dataset.hoodieSize;
                    document.querySelectorAll('#variation-selector-box input[name="attr_Size"]').forEach((radio) => {
                        if (radio.value.toLowerCase() === chosenSize.toLowerCase() && !radio.disabled) {
                            radio.checked = true;
                        }
                    });
                    sizeDrawer.querySelectorAll('[data-hoodie-size]').forEach((r) => {
                        const active = r === row;
                        r.classList.toggle('bg-rose-50', active);
                        r.classList.toggle('text-rose-900', active);
                        r.classList.toggle('font-bold', active);
                        r.classList.toggle('bg-white', !active);
                        r.classList.toggle('text-stone-800', !active);
                    });
                    syncAttributeCompatibility();
                    updateVariantDisplay();
                    closeSizeDrawer();
                    const box = document.getElementById('variation-selector-box');
                    if (box) box.scrollIntoView({ behavior: 'smooth', block: 'center' });
                });
            });
        }

        // Add to Bag + Buy Now
        const errorBox = document.getElementById('pd-error-alert');

        function validateAndGetVariations() {
            if (!attrGroups.length) {
                if (errorBox) errorBox.classList.add('hidden');
                return {};
            }
            const { selected, missing } = readSelectedAttrs();
            if (missing.length > 0) {
                if (errorBox) {
                    errorBox.textContent = 'Please select ' + missing.join(' and ') + ' before continuing.';
                    errorBox.classList.remove('hidden');
                }
                const box = document.getElementById('variation-selector-box');
                if (box) box.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return null;
            }
            if (activeVariants.length > 0 && !findMatchingVariant(selected)) {
                if (errorBox) {
                    errorBox.textContent = 'Selected variant combination is not available.';
                    errorBox.classList.remove('hidden');
                }
                return null;
            }
            if (errorBox) errorBox.classList.add('hidden');
            return selected;
        }

        function buildCurrentItem(attrs) {
            return {
                id: Number(root.dataset.productId),
                name: root.dataset.productName || 'Product',
                price: currentPrice,
                originalPrice: currentOriginalPrice,
                image: currentImage || root.dataset.productImage || (mainImg ? mainImg.getAttribute('src') : ''),
                quantity: quantity,
                attributes: attrs,
                freeShipping: root.dataset.freeShipping === 'true',
            };
        }

        document.querySelectorAll('[data-add-to-bag]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const attrs = validateAndGetVariations();
                if (attrs === null) return;
                const item = buildCurrentItem(attrs);
                addToCartItem(item, false);
                const pdTrack = window.MARVIQUE_PAGE_TRACKING?.product;
                trackAddToCart(pdTrack?.id || item.id, item.name, pdTrack?.category || 'Menswear', item.price, item.quantity);
                showToast('Added to bag');
            });
        });

        document.querySelectorAll('[data-buy-now]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const attrs = validateAndGetVariations();
                if (attrs === null) return;
                const item = buildCurrentItem(attrs);
                addToCartItem(item, true);
                const pdTrack = window.MARVIQUE_PAGE_TRACKING?.product;
                trackAddToCart(pdTrack?.id || item.id, item.name, pdTrack?.category || 'Menswear', item.price, item.quantity);
                window.location.href = CFG.checkoutUrl;
            });
        });

        // Customer Reviews Load More / Show Less
        const toggleReviewsBtn = document.getElementById('pd-toggle-reviews-btn');
        if (toggleReviewsBtn) {
            const reviewItems = Array.from(document.querySelectorAll('#pd-reviews-list [data-review-item]'));
            const initialLimit = parseInt(toggleReviewsBtn.dataset.initialLimit || '5', 10) || 5;
            const step = parseInt(toggleReviewsBtn.dataset.step || '5', 10) || 5;
            let visibleCount = initialLimit;

            const syncReviewToggle = () => {
                reviewItems.forEach((el, idx) => {
                    el.classList.toggle('hidden', idx >= visibleCount);
                });
                const remaining = reviewItems.length - visibleCount;
                if (remaining > 0) {
                    toggleReviewsBtn.textContent = `Show More Reviews (${remaining} more)`;
                } else {
                    toggleReviewsBtn.textContent = 'Show Less Reviews';
                }
            };

            toggleReviewsBtn.addEventListener('click', () => {
                if (visibleCount < reviewItems.length) {
                    visibleCount = Math.min(reviewItems.length, visibleCount + step);
                } else {
                    visibleCount = initialLimit;
                }
                syncReviewToggle();
            });
        }
    }

    // ------------------------------------------
    // 5. Cart Page
    // ------------------------------------------
    function initCartPage() {
        const container = document.getElementById('cart-page-root');
        if (!container) return;

        const filledView = document.getElementById('cart-filled-view');
        const emptyView = document.getElementById('cart-empty-view');
        const itemsList = document.getElementById('cart-items-list');
        const subtotalEl = document.getElementById('cart-subtotal');
        const totalEl = document.getElementById('cart-total');
        const restrictedNoteEl = document.getElementById('cart-restricted-note');
        let lockMap = {};
        let stopCountdowns = () => {};

        function refreshLocks() {
            return fetchProductLocks(getCart().map((item) => item.id)).then((map) => {
                lockMap = map;
                renderCart();
            });
        }

        function renderCart() {
            stopCountdowns();
            const cart = getCart();
            if (!cart.length) {
                filledView.classList.add('hidden');
                emptyView.classList.remove('hidden');
                return;
            }
            filledView.classList.remove('hidden');
            emptyView.classList.add('hidden');

            let subtotal = 0;
            let restrictedCount = 0;
            itemsList.innerHTML = cart
                .map((item, idx) => {
                    const lineTotal = Number(item.price) * Number(item.quantity);
                    const locked = isItemLocked(item, lockMap);
                    if (locked) {
                        restrictedCount += 1;
                    } else {
                        subtotal += lineTotal;
                    }

                    const attrsHtml =
                        item.attributes && Object.keys(item.attributes).length
                            ? `<div class="flex flex-wrap gap-2 mt-1.5">` +
                              Object.entries(item.attributes)
                                  .map(
                                      ([k, v]) =>
                                          `<span class="text-[9px] uppercase tracking-wider bg-stone-100 text-stone-600 px-2 py-0.5 border border-stone-200">${escapeHtml(k)}: <strong class="text-stone-900">${escapeHtml(v)}</strong></span>`
                                  )
                                  .join('') +
                              `</div>`
                            : '';

                    return `
                    <div class="p-4 md:p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4${locked ? ' mq-order-lock-row' : ''}">
                        <div class="flex items-center space-x-4">
                            <div class="w-20 h-24 bg-stone-50 shrink-0 overflow-hidden border border-stone-100${locked ? ' mq-order-lock-img' : ''}">
                                <img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}" class="w-full h-full object-cover mix-blend-multiply">
                            </div>
                            <div>
                                <h3 class="text-xs md:text-sm font-medium text-stone-900 tracking-wide uppercase">${escapeHtml(item.name)}</h3>
                                ${attrsHtml}
                                <p class="text-xs font-bold text-stone-900 mt-2">${formatBdt(item.price)}</p>
                                ${locked ? lockNoticeHtml(item, lockMap, `data-cart-remove="${idx}"`) : ''}
                            </div>
                        </div>
                        <div class="flex items-center justify-between w-full sm:w-auto sm:space-x-8 pt-4 sm:pt-0 border-t sm:border-t-0 border-stone-100">
                            <div class="flex items-center border border-stone-300 h-10 w-28 bg-white">
                                <button type="button" data-cart-dec="${idx}" class="w-9 h-full text-stone-600 hover:bg-stone-100 font-bold transition flex items-center justify-center">-</button>
                                <span class="w-full h-full text-center flex items-center justify-center text-stone-900 text-xs font-bold">${item.quantity}</span>
                                <button type="button" data-cart-inc="${idx}" class="w-9 h-full text-stone-600 hover:bg-stone-100 font-bold transition flex items-center justify-center">+</button>
                            </div>
                            <div class="text-right min-w-17.5">
                                <p class="text-xs md:text-sm font-bold text-stone-900">${formatBdt(lineTotal)}</p>
                            </div>
                            <button type="button" data-cart-remove="${idx}" class="text-stone-400 hover:text-rose-600 transition p-1" title="Remove item">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                `;
                })
                .join('');

            if (subtotalEl) subtotalEl.textContent = formatBdt(subtotal);
            if (totalEl) totalEl.textContent = formatBdt(subtotal);
            if (restrictedNoteEl) {
                restrictedNoteEl.textContent = restrictedCount
                    ? `${restrictedCount} temporarily restricted item${restrictedCount > 1 ? 's are' : ' is'} excluded from your total.`
                    : '';
                restrictedNoteEl.classList.toggle('hidden', !restrictedCount);
            }
            if (restrictedCount) {
                stopCountdowns = startLockCountdowns(itemsList, refreshLocks);
            }

            itemsList.querySelectorAll('[data-cart-dec]').forEach((b) => {
                b.addEventListener('click', () => {
                    const i = Number(b.dataset.cartDec);
                    const updated = getCart();
                    if (updated[i] && updated[i].quantity > 1) {
                        updated[i].quantity -= 1;
                        saveCart(updated);
                        renderCart();
                    }
                });
            });

            itemsList.querySelectorAll('[data-cart-inc]').forEach((b) => {
                b.addEventListener('click', () => {
                    const i = Number(b.dataset.cartInc);
                    const updated = getCart();
                    if (updated[i]) {
                        updated[i].quantity += 1;
                        saveCart(updated);
                        trackAddToCart(updated[i].id, updated[i].name, 'Menswear', updated[i].price, 1);
                        renderCart();
                    }
                });
            });

            itemsList.querySelectorAll('[data-cart-remove]').forEach((b) => {
                b.addEventListener('click', () => {
                    const i = Number(b.dataset.cartRemove);
                    const updated = getCart();
                    const removed = updated[i];
                    if (removed && MKT.dlEnabled) {
                        window.dataLayer = window.dataLayer || [];
                        window.dataLayer.push({ ecommerce: null });
                        window.dataLayer.push({
                            event: 'remove_from_cart',
                            ecommerce: {
                                currency: 'BDT',
                                value: Number((Number(removed.price) * Number(removed.quantity)).toFixed(2)),
                                items: [
                                    {
                                        item_id: String(removed.id),
                                        item_name: removed.name,
                                        price: Number(removed.price),
                                        quantity: Number(removed.quantity),
                                    },
                                ],
                            },
                        });
                    }
                    updated.splice(i, 1);
                    saveCart(updated);
                    renderCart();
                });
            });
        }

        renderCart();
        refreshLocks();
        window.addEventListener('marvique:cart-updated', refreshLocks);
    }

    // ------------------------------------------
    // 6. Checkout Page (Real Laravel Order + Coupon Submission)
    // ------------------------------------------
    function initCheckoutPage() {
        const form = document.getElementById('checkout-form');
        if (!form) return;

        const itemsBox = document.getElementById('checkout-items-list');
        const subtotalEl = document.getElementById('checkout-subtotal');
        const shippingEl = document.getElementById('checkout-shipping');
        const totalEl = document.getElementById('checkout-total');
        const freeBanner = document.getElementById('checkout-free-shipping-banner');
        const citySelect = document.getElementById('chk_guest_city');
        const emptyBox = document.getElementById('checkout-empty-state');
        const globalError = document.getElementById('checkout-global-error');
        const submitBtn = document.getElementById('checkout-submit-btn');

        const couponInput = document.getElementById('checkout-coupon-input');
        const applyCouponBtn = document.getElementById('checkout-apply-coupon');
        const couponMsg = document.getElementById('checkout-coupon-msg');
        const discountRow = document.getElementById('checkout-discount-row');
        const couponLabel = document.getElementById('checkout-coupon-label');
        const discountEl = document.getElementById('checkout-discount');

        const restrictedNotice = document.getElementById('checkout-restricted-notice');

        let cart = getCart();
        if (!cart.length) {
            form.classList.add('hidden');
            if (emptyBox) emptyBox.classList.remove('hidden');
            return;
        }

        let appliedCoupon = null;
        let discountAmount = 0;
        let lockMap = {};
        let locksLoaded = false;
        let isPlacingOrder = false;
        let stopCountdowns = () => {};

        // Restricted (recently ordered) products stay visible but are excluded from totals and the order payload.
        function eligibleItems() {
            return cart.filter((item) => !isItemLocked(item, lockMap));
        }

        function currentSubtotal() {
            return eligibleItems().reduce((sum, item) => sum + Number(item.price) * Number(item.quantity), 0);
        }

        function hasFreeShipping() {
            return eligibleItems().some((item) => item.freeShipping);
        }

        function renderCheckoutItems() {
            stopCountdowns();
            if (freeBanner) {
                freeBanner.classList.toggle('hidden', !hasFreeShipping());
            }

            if (itemsBox) {
                itemsBox.innerHTML = cart
                    .map((item, idx) => {
                        const locked = isItemLocked(item, lockMap);
                        const attrsText =
                            item.attributes && Object.keys(item.attributes).length
                                ? ' (' +
                                  Object.entries(item.attributes)
                                      .map(([k, v]) => `${k}: ${v}`)
                                      .join(', ') +
                                  ')'
                                : '';
                        return `
                    <div class="flex justify-between items-start text-xs pt-3">
                        <div class="flex-1 pr-4">
                            <p class="font-bold text-stone-900 uppercase tracking-wider line-clamp-1">${escapeHtml(item.name)}${escapeHtml(attrsText)}</p>
                            <p class="text-[10px] text-stone-500 mt-0.5">Qty: ${item.quantity} × ${formatBdt(item.price)}</p>
                            ${locked ? lockNoticeHtml(item, lockMap, `data-checkout-remove="${idx}"`) : ''}
                        </div>
                        <div class="font-bold ${locked ? 'text-stone-400 line-through' : 'text-stone-900'}">
                            ${formatBdt(Number(item.price) * Number(item.quantity))}
                        </div>
                    </div>
                `;
                    })
                    .join('');

                if (cart.length !== eligibleItems().length) {
                    stopCountdowns = startLockCountdowns(itemsBox, refreshLocks);
                }
            }

            updateRestrictionState();
        }

        function updateRestrictionState() {
            const restrictedCount = cart.length - eligibleItems().length;
            const noneEligible = eligibleItems().length === 0;

            if (restrictedNotice) {
                restrictedNotice.textContent = noneEligible
                    ? 'All items in your bag were ordered by you within the last 6 hours. You can order them again once the timer ends, or add other products.'
                    : `${restrictedCount} item${restrictedCount > 1 ? 's were' : ' was'} already ordered by you and ${restrictedCount > 1 ? 'have' : 'has'} been excluded from this order. You can still check out the remaining items.`;
                restrictedNotice.classList.toggle('hidden', restrictedCount === 0);
            }

            if (submitBtn && !isPlacingOrder) {
                submitBtn.disabled = !locksLoaded || noneEligible;
                submitBtn.classList.toggle('opacity-50', submitBtn.disabled);
                submitBtn.classList.toggle('cursor-not-allowed', submitBtn.disabled);
            }
        }

        function resetCouponIfSubtotalChanged(previousSubtotal) {
            if (appliedCoupon && previousSubtotal !== currentSubtotal()) {
                appliedCoupon = null;
                discountAmount = 0;
                if (couponMsg) {
                    couponMsg.className = 'text-[10px] font-bold mt-1.5 text-rose-600';
                    couponMsg.textContent = 'Your order items changed. Please apply your coupon again.';
                }
            }
        }

        function applyLockMap(newLockMap) {
            const previousSubtotal = currentSubtotal();
            lockMap = newLockMap;
            locksLoaded = true;
            renderCheckoutItems();
            resetCouponIfSubtotalChanged(previousSubtotal);
            updateTotals();
        }

        function refreshLocks() {
            return fetchProductLocks(cart.map((item) => item.id)).then(applyLockMap);
        }

        if (itemsBox) {
            itemsBox.addEventListener('click', (e) => {
                const removeBtn = e.target.closest('[data-checkout-remove]');
                if (!removeBtn) return;
                const idx = Number(removeBtn.dataset.checkoutRemove);
                if (Number.isNaN(idx) || !cart[idx]) return;

                cart.splice(idx, 1);
                saveCart(cart);
                cart = getCart();
                if (!cart.length) {
                    stopCountdowns();
                    form.classList.add('hidden');
                    if (emptyBox) emptyBox.classList.remove('hidden');
                    return;
                }
                renderCheckoutItems();
                updateTotals();
            });
        }

        function updateTotals() {
            const city = citySelect ? citySelect.value : 'Dhaka';
            const subtotal = currentSubtotal();
            const shipping = hasFreeShipping() ? 0 : city === 'Dhaka' ? 60 : 120;
            const total = Math.max(0, subtotal - discountAmount + shipping);

            if (subtotalEl) subtotalEl.textContent = formatBdt(subtotal);

            if (discountRow && discountEl && couponLabel) {
                if (discountAmount > 0 && appliedCoupon) {
                    couponLabel.textContent = appliedCoupon;
                    discountEl.textContent = '-' + formatBdt(discountAmount);
                    discountRow.classList.remove('hidden');
                } else {
                    discountRow.classList.add('hidden');
                }
            }

            if (shippingEl) {
                if (shipping === 0) {
                    shippingEl.className = 'font-bold text-emerald-600 uppercase tracking-wider';
                    shippingEl.textContent = '🚚 FREE';
                } else {
                    shippingEl.className = 'font-bold text-stone-900';
                    shippingEl.textContent = formatBdt(shipping);
                }
            }

            if (totalEl) totalEl.textContent = formatBdt(total);
            return { shipping, total };
        }

        if (citySelect) {
            citySelect.addEventListener('change', () => {
                updateTotals();
                syncCheckoutGuestAndBizmation();
            });
        }
        renderCheckoutItems();
        updateTotals();
        refreshLocks();

        // Real-Time Guest Phone -> Meta AddPaymentInfo + BizMation Failed/Incomplete Order Sync
        let submittingFinalOrder = false;
        let lastBizmationSig = null;
        let guestPhoneTracked = false;
        let syncDebounce = null;

        function syncCheckoutGuestAndBizmation() {
            const nameInput = document.getElementById('chk_guest_name');
            const phoneInput = document.getElementById('chk_guest_phone');
            const addressInput = document.getElementById('chk_guest_address');
            if (!phoneInput) return;

            const normalizedPhone = normalizeBdPhone11(phoneInput.value);
            if (!normalizedPhone) return;

            const city = citySelect ? citySelect.value : 'Dhaka';
            const { shipping } = updateTotals();
            const guest = {
                name: nameInput ? nameInput.value.trim() : '',
                phone: normalizedPhone,
                city: city,
                address: addressInput ? addressInput.value.trim() : '',
            };

            if (!guestPhoneTracked) {
                guestPhoneTracked = true;
                const summary = buildCartTrackingPayload(eligibleItems());
                const apiEventId = 'api_' + Date.now() + '_' + Math.floor(Math.random() * 1000);
                trackEvent(
                    'AddPaymentInfo',
                    apiEventId,
                    {
                        content_ids: summary.contentIds,
                        content_type: 'product',
                        contents: summary.contents,
                        value: summary.value,
                        currency: 'BDT',
                        num_items: summary.numItems,
                    },
                    {
                        customerData: guest,
                        dlEventName: 'add_shipping_info',
                        dlUserData: guest,
                        dlEcommerce: {
                            currency: 'BDT',
                            value: summary.value,
                            shipping_tier: city,
                            items: summary.dlItems,
                        },
                    }
                );
            }

            if (MKT.bizEnabled && MKT.bizFailedUrl && !submittingFinalOrder) {
                const sig = [normalizedPhone, guest.name, guest.city, guest.address, shipping].join('|');
                if (lastBizmationSig === sig) return;
                lastBizmationSig = sig;

                fetch(MKT.bizFailedUrl, {
                    method: 'POST',
                    keepalive: true,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CFG.csrfToken,
                        Accept: 'application/json',
                    },
                    body: JSON.stringify({
                        uid: MKT.bizUid,
                        name: guest.name,
                        phone: normalizedPhone,
                        city: guest.city,
                        address: guest.address,
                        shipping_charge: shipping,
                        items: eligibleItems().map((item) => ({
                            name: item.name,
                            price: Number(item.price),
                            quantity: Number(item.quantity),
                            attributes: item.attributes || {},
                        })),
                    }),
                }).catch(() => {});
            }
        }

        ['chk_guest_name', 'chk_guest_phone', 'chk_guest_address'].forEach((id) => {
            const el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('blur', syncCheckoutGuestAndBizmation);
            el.addEventListener('input', () => {
                clearTimeout(syncDebounce);
                syncDebounce = setTimeout(syncCheckoutGuestAndBizmation, 600);
            });
        });

        // Coupon Apply
        if (applyCouponBtn && couponInput) {
            applyCouponBtn.addEventListener('click', () => {
                const code = couponInput.value.trim();
                if (!code) return;

                applyCouponBtn.disabled = true;
                fetch(CFG.couponApplyUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': CFG.csrfToken,
                    },
                    body: JSON.stringify({ code: code, subtotal: currentSubtotal() }),
                })
                    .then((res) => res.json().then((data) => ({ ok: res.ok, data })))
                    .then(({ ok, data }) => {
                        if (ok && data.success) {
                            appliedCoupon = data.code;
                            discountAmount = Number(data.discount || 0);
                            if (couponMsg) {
                                couponMsg.className = 'text-[10px] font-bold mt-1.5 text-emerald-700';
                                couponMsg.textContent = data.message || 'Coupon applied!';
                            }
                        } else {
                            appliedCoupon = null;
                            discountAmount = 0;
                            if (couponMsg) {
                                couponMsg.className = 'text-[10px] font-bold mt-1.5 text-rose-600';
                                couponMsg.textContent = data.message || 'Invalid coupon code.';
                            }
                        }
                        updateTotals();
                    })
                    .catch(() => {
                        if (couponMsg) {
                            couponMsg.className = 'text-[10px] font-bold mt-1.5 text-rose-600';
                            couponMsg.textContent = 'Could not verify coupon right now.';
                        }
                    })
                    .finally(() => {
                        applyCouponBtn.disabled = false;
                    });
            });
        }

        // Order Submission to Laravel OrderController@store
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            if (globalError) globalError.classList.add('hidden');

            const nameInput = document.getElementById('chk_guest_name');
            const phoneInput = document.getElementById('chk_guest_phone');
            const addressInput = document.getElementById('chk_guest_address');
            const notesInput = document.getElementById('chk_order_notes');
            const paymentInput = form.querySelector('input[name="payment_method"]:checked');

            const cleanPhone = normalizeBdPhone11(phoneInput.value) || phoneInput.value.replace(/\D/g, '');
            const checks = [
                { el: nameInput, errId: 'err-name', valid: nameInput.value.trim().length >= 2, msg: 'Full name is required.' },
                { el: phoneInput, errId: 'err-phone', valid: /^01[3-9]\d{8}$/.test(cleanPhone), msg: 'Please enter a valid 11-digit BD phone number (01XXXXXXXXX).' },
                { el: addressInput, errId: 'err-address', valid: addressInput.value.trim().length >= 5, msg: 'Complete delivery address is required.' },
            ];

            let firstInvalid = null;
            checks.forEach((c) => {
                const errEl = document.getElementById(c.errId);
                if (!c.valid) {
                    if (!firstInvalid) firstInvalid = c.el;
                    c.el.classList.add('border-rose-500', 'bg-rose-50/40');
                    c.el.classList.remove('border-stone-200');
                    if (errEl) {
                        errEl.textContent = c.msg;
                        errEl.classList.remove('hidden');
                    }
                } else {
                    c.el.classList.remove('border-rose-500', 'bg-rose-50/40');
                    c.el.classList.add('border-stone-200');
                    if (errEl) errEl.classList.add('hidden');
                }
            });

            if (firstInvalid) {
                const group = firstInvalid.closest('.checkout-field-group') || firstInvalid;
                group.scrollIntoView({ behavior: 'smooth', block: 'center' });
                setTimeout(() => firstInvalid.focus({ preventScroll: true }), 250);
                return;
            }

            const itemsToOrder = eligibleItems();
            if (!itemsToOrder.length) {
                updateRestrictionState();
                return;
            }

            submittingFinalOrder = true;
            isPlacingOrder = true;
            const { shipping, total } = updateTotals();
            const cityVal = citySelect ? citySelect.value : 'Dhaka';
            const shippingMethod = cityVal === 'Dhaka' ? 'inside_dhaka' : 'outside_dhaka';
            const utm = getUtmParams();

            const payload = {
                customer_name: nameInput.value.trim(),
                customer_phone: cleanPhone,
                customer_address: addressInput.value.trim(),
                order_notes: notesInput ? notesInput.value.trim() : null,
                shipping_method: shippingMethod,
                shipping_cost: shipping,
                payment_method: paymentInput ? paymentInput.value : 'cod',
                subtotal: currentSubtotal(),
                tax: 0,
                total: total,
                coupon_code: appliedCoupon,
                utm_source: utm.utm_source || null,
                utm_medium: utm.utm_medium || null,
                utm_campaign: utm.utm_campaign || null,
                utm_content: utm.utm_content || null,
                items: itemsToOrder.map((item) => ({
                    product_id: Number(item.id) || null,
                    product_name: item.name,
                    product_image: item.image || null,
                    price: Number(item.price),
                    original_price: Number(item.originalPrice || item.price),
                    quantity: Number(item.quantity),
                    variants: item.attributes && Object.keys(item.attributes).length ? item.attributes : null,
                })),
            };

            const originalBtnText = submitBtn ? submitBtn.textContent : 'Confirm Order (COD)';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Placing Order...';
            }

            fetch(CFG.orderStoreUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': CFG.csrfToken,
                },
                body: JSON.stringify(payload),
            })
                .then((res) => res.json().then((data) => ({ ok: res.ok, data })))
                .then(({ ok, data }) => {
                    if (ok && data.success) {
                        // Keep only restricted items in the bag so they can be ordered once their lock expires.
                        saveCart(getCart().filter((item) => isItemLocked(item, lockMap)));
                        window.location.href = data.redirect;
                    } else {
                        isPlacingOrder = false;
                        let errMsg =
                            data.message ||
                            (data.errors ? Object.values(data.errors).flat()[0] : 'Failed to place order. Please check your details.');
                        if (Array.isArray(data.restricted_products) && data.restricted_products.length) {
                            applyLockMap(Object.assign({}, lockMap, buildLockMap(data.restricted_products)));
                            if (eligibleItems().length) {
                                errMsg += ' We have excluded it from this order. Please review your total and confirm again.';
                            }
                        }
                        if (globalError) {
                            globalError.textContent = errMsg;
                            globalError.classList.remove('hidden');
                            globalError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                        if (submitBtn) {
                            submitBtn.textContent = originalBtnText;
                        }
                        updateRestrictionState();
                    }
                })
                .catch(() => {
                    isPlacingOrder = false;
                    if (globalError) {
                        globalError.textContent = 'Network error while placing your order. Please try again.';
                        globalError.classList.remove('hidden');
                    }
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalBtnText;
                    }
                });
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        captureUtmParams();
        updateCartBadges();
        initPageMarketingTracking();
        initNavbar();
        initMiniCartDropdown();
        initHomePage();
        initCatalogFilters();
        initProductDetails();
        initCartPage();
        initCheckoutPage();
    });
})();

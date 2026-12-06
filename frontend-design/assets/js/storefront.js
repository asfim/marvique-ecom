/**
 * Storefront UI Interactions (Vanilla JS - Zero Dependencies)
 * Replace demo catalog / localStorage cart calls with your backend API or server routes.
 */
(function () {
    'use strict';

    const CART_STORAGE_KEY = 'marvique_demo_cart_v1';
    const ORDER_STORAGE_KEY = 'marvique_demo_last_order_v1';

    // Demo catalog used for Live Search dropdown & Quick Add
    const DEMO_CATALOG = [
        {
            id: '101',
            slug: 'signature-heavyweight-hoodie',
            name: 'Signature Heavyweight Hoodie',
            category: 'hoodies',
            categoryName: 'Hoodies',
            price: 1850,
            regularPrice: 2200,
            image: 'assets/images/products/dwL2duhRI9r0VBKnZxXsKAvE2G4kukAGX1UlEAfC.jpg',
            type: 'variable',
            inStock: true,
            freeShipping: true
        },
        {
            id: '102',
            slug: 'executive-oxford-shirt',
            name: 'Executive Oxford Cotton Shirt',
            category: 'shirts',
            categoryName: 'Shirts',
            price: 1450,
            regularPrice: 1750,
            image: 'assets/images/products/iDcdK3iD2cUPqXcP27uK6V11QRELI8lZAUZCeUpR.jpg',
            type: 'simple',
            inStock: true,
            freeShipping: false
        },
        {
            id: '103',
            slug: 'tailored-chino-trouser',
            name: 'Tailored Slim Fit Chino Trouser',
            category: 'trousers',
            categoryName: 'Trousers',
            price: 1650,
            regularPrice: 1950,
            image: 'assets/images/products/QQCKktWw3lDuxxt014vU1HWnNE5ddguqyljs0vc0.webp',
            type: 'variable',
            inStock: true,
            freeShipping: false
        },
        {
            id: '104',
            slug: 'essential-merino-polo',
            name: 'Essential Knit Polo',
            category: 'polos',
            categoryName: 'Polos',
            price: 1290,
            regularPrice: 1490,
            image: 'assets/images/products/sscg0zYPvWBH6wV4dRBBKBGd8eXELUI5oYOx7nWx.jpg',
            type: 'simple',
            inStock: true,
            freeShipping: true
        },
        {
            id: '105',
            slug: 'heritage-fleece-hoodie',
            name: 'Heritage Fleece Zip Hoodie',
            category: 'hoodies',
            categoryName: 'Hoodies',
            price: 2150,
            regularPrice: 2500,
            image: 'assets/images/products/xwoYIEXjxcBABGjQFhj4ewgP3EpbkKD0rAvMzfCf.jpg',
            type: 'simple',
            inStock: true,
            freeShipping: true
        }
    ];

    const DEFAULT_CART = [
        {
            key: '101-L-Black',
            id: '101',
            name: 'Signature Heavyweight Hoodie',
            price: 1850,
            quantity: 1,
            image: 'assets/images/products/dwL2duhRI9r0VBKnZxXsKAvE2G4kukAGX1UlEAfC.jpg',
            attributes: { Size: 'L', Color: 'Black' },
            freeShipping: true
        },
        {
            key: '102',
            id: '102',
            name: 'Executive Oxford Cotton Shirt',
            price: 1450,
            quantity: 1,
            image: 'assets/images/products/iDcdK3iD2cUPqXcP27uK6V11QRELI8lZAUZCeUpR.jpg',
            attributes: {},
            freeShipping: false
        }
    ];

    function formatBdt(amount) {
        return '৳' + Number(amount || 0).toLocaleString('en-US', { maximumFractionDigits: 0 });
    }

    function getCart() {
        try {
            const raw = localStorage.getItem(CART_STORAGE_KEY);
            if (raw === null) {
                localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(DEFAULT_CART));
                return JSON.parse(JSON.stringify(DEFAULT_CART));
            }
            const parsed = JSON.parse(raw);
            return Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            return JSON.parse(JSON.stringify(DEFAULT_CART));
        }
    }

    function saveCart(items) {
        try {
            localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(items));
        } catch (e) {}
        updateCartBadges();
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
        } else {
            cart.push({
                key: key,
                id: String(item.id),
                name: item.name,
                price: Number(item.price || 0),
                quantity: Math.max(1, Number(item.quantity || 1)),
                image: item.image || '',
                attributes: item.attributes || {},
                freeShipping: Boolean(item.freeShipping)
            });
        }
        saveCart(cart);
        return cart;
    }

    function updateCartBadges() {
        const cart = getCart();
        const count = cart.reduce((sum, item) => sum + Math.max(1, Number(item.quantity || 1)), 0);
        document.querySelectorAll('[data-cart-badge]').forEach((badge) => {
            badge.textContent = String(count);
            badge.classList.toggle('hidden', count <= 0);
        });
    }

    function showToast(message) {
        const existing = document.getElementById('storefront-toast');
        if (existing) existing.remove();

        const toast = document.createElement('div');
        toast.id = 'storefront-toast';
        toast.className = 'fixed bottom-5 right-5 bg-slate-900 text-white px-6 py-4 z-50 flex items-center text-xs font-bold uppercase tracking-widest shadow-xl rounded-sm';
        toast.innerHTML =
            '<svg class="w-5 h-5 mr-3 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">' +
            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>' +
            '<span></span>';
        toast.querySelector('span').textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.remove();
        }, 3000);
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

        // Live Search (Desktop + Mobile)
        document.querySelectorAll('[data-live-search]').forEach((wrapper) => {
            const input = wrapper.querySelector('input');
            const dropdown = wrapper.querySelector('[data-search-results]');
            if (!input || !dropdown) return;

            function renderResults() {
                const q = input.value.trim().toLowerCase();
                if (q.length < 2) {
                    dropdown.classList.add('hidden');
                    return;
                }
                const matches = DEMO_CATALOG.filter((p) =>
                    p.name.toLowerCase().includes(q) || p.categoryName.toLowerCase().includes(q)
                );

                if (matches.length === 0) {
                    dropdown.innerHTML = '<div class="px-4 py-6 text-[10px] text-slate-400 text-center uppercase tracking-widest">No styles found</div>';
                } else {
                    dropdown.innerHTML = matches.map((p) =>
                        `<a href="product-details.html" class="flex items-center px-4 py-3 hover:bg-slate-50 transition border-b border-slate-50">` +
                        `<img src="${p.image}" alt="${p.name}" class="w-10 h-12 object-cover mr-4 bg-slate-100">` +
                        `<div class="flex-1">` +
                        `<p class="text-[10px] font-bold text-slate-900 uppercase tracking-widest line-clamp-1">${p.name}</p>` +
                        `<p class="text-[10px] text-slate-500 mt-1">${formatBdt(p.price)}</p>` +
                        `</div></a>`
                    ).join('');
                }
                dropdown.classList.remove('hidden');
            }

            input.addEventListener('input', renderResults);
            input.addEventListener('focus', renderResults);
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
                    id: btn.dataset.productId || '102',
                    name: btn.dataset.productName || 'Product',
                    price: Number(btn.dataset.productPrice || 1450),
                    image: btn.dataset.productImage || '',
                    quantity: 1,
                    freeShipping: btn.dataset.freeShipping === 'true'
                };
                addToCartItem(item, false);
                showToast('Added to bag: ' + item.name);
            });
        });
    }

    // ------------------------------------------
    // 2. Home Page Category Tabs
    // ------------------------------------------
    function initHomeTabs() {
        const tabButtons = document.querySelectorAll('[data-home-tab]');
        const cards = document.querySelectorAll('[data-home-product]');
        if (!tabButtons.length || !cards.length) return;

        tabButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const selected = btn.dataset.homeTab;
                tabButtons.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('border-amber-500', active);
                    b.classList.toggle('text-slate-900', active);
                    b.classList.toggle('border-transparent', !active);
                    b.classList.toggle('text-slate-400', !active);
                });

                cards.forEach((card) => {
                    const cat = card.dataset.category || '';
                    const visible = selected === 'all' || cat === selected;
                    card.classList.toggle('hidden', !visible);
                });
            });
        });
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
            sort: 'latest'
        };

        // Pre-apply ?category= query param if present
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('category')) {
            state.category = urlParams.get('category').toLowerCase();
            document.querySelectorAll('input[name="filter_category"], input[name="mobile_filter_category"]').forEach((r) => {
                if (r.value.toLowerCase() === state.category) r.checked = true;
            });
        }

        function applyFilters() {
            let visibleCards = cards.filter((card) => {
                const cat = (card.dataset.category || '').toLowerCase();
                const sizes = (card.dataset.sizes || '').toLowerCase().split(',');
                const colors = (card.dataset.colors || '').toLowerCase().split(',');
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
                countLabel.textContent = total > 0
                    ? `Showing 1-${total} of ${total} pieces`
                    : 'Showing 0-0 of 0 pieces';
            }

            // Active filters bar
            if (activeBar && activeTags) {
                const tags = [];
                if (state.category) tags.push(state.category);
                if (state.size) tags.push('Size ' + state.size);
                if (state.color) tags.push(state.color);
                if (state.minPrice) tags.push('Min ৳' + state.minPrice);
                if (state.maxPrice) tags.push('Max ৳' + state.maxPrice);

                activeBar.classList.toggle('hidden', tags.length === 0);
                activeTags.innerHTML = tags
                    .map((t) => `<span class="bg-white border border-stone-200 text-stone-700 px-2.5 py-1 text-[9px] uppercase font-bold">${t}</span>`)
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
    // 4. Product Details Page (Gallery, Size Chart, Variations, Qty, Buy Now)
    // ------------------------------------------
    function initProductDetails() {
        const root = document.getElementById('product-details-page');
        if (!root) return;

        // Gallery thumbnails
        const mainImg = document.getElementById('pd-main-image');
        document.querySelectorAll('[data-gallery-thumb]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (mainImg && btn.dataset.galleryThumb) {
                    mainImg.src = btn.dataset.galleryThumb;
                }
                document.querySelectorAll('[data-gallery-thumb]').forEach((b) => {
                    b.classList.remove('border-stone-900');
                    b.classList.add('border-stone-200');
                });
                btn.classList.remove('border-stone-200');
                btn.classList.add('border-stone-900');
            });
        });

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

            // Click size chart row -> select Size radio & highlight row
            sizeDrawer.querySelectorAll('[data-hoodie-size]').forEach((row) => {
                row.addEventListener('click', () => {
                    const chosenSize = row.dataset.hoodieSize;
                    document.querySelectorAll('#variation-selector-box input[name="attr_Size"]').forEach((radio) => {
                        if (radio.value.toLowerCase() === chosenSize.toLowerCase()) {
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
                    closeSizeDrawer();
                    const box = document.getElementById('variation-selector-box');
                    if (box) box.scrollIntoView({ behavior: 'smooth', block: 'center' });
                });
            });
        }

        // Variation Validation + Add to Bag + Buy Now
        const errorBox = document.getElementById('pd-error-alert');
        const successBox = document.getElementById('pd-success-alert');

        function getSelectedVariations() {
            const selectedSize = document.querySelector('input[name="attr_Size"]:checked');
            const selectedColor = document.querySelector('input[name="attr_Color"]:checked');
            if (!selectedSize || !selectedColor) {
                if (errorBox) {
                    errorBox.textContent = 'Please select both Size and Color before continuing.';
                    errorBox.classList.remove('hidden');
                }
                if (successBox) successBox.classList.add('hidden');
                const box = document.getElementById('variation-selector-box');
                if (box) box.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return null;
            }
            if (errorBox) errorBox.classList.add('hidden');
            return { Size: selectedSize.value, Color: selectedColor.value };
        }

        function buildCurrentItem(attrs) {
            return {
                id: root.dataset.productId || '101',
                name: root.dataset.productName || 'Signature Heavyweight Hoodie',
                price: Number(root.dataset.productPrice || 1850),
                image: mainImg ? mainImg.getAttribute('src') : '',
                quantity: quantity,
                attributes: attrs,
                freeShipping: root.dataset.freeShipping === 'true'
            };
        }

        document.querySelectorAll('[data-add-to-bag]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const attrs = getSelectedVariations();
                if (!attrs) return;
                addToCartItem(buildCurrentItem(attrs), false);
                if (successBox) successBox.classList.remove('hidden');
            });
        });

        document.querySelectorAll('[data-buy-now]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const attrs = getSelectedVariations();
                if (!attrs) return;
                addToCartItem(buildCurrentItem(attrs), true);
                window.location.href = 'checkout.html';
            });
        });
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

        function renderCart() {
            const cart = getCart();
            if (!cart.length) {
                filledView.classList.add('hidden');
                emptyView.classList.remove('hidden');
                return;
            }
            filledView.classList.remove('hidden');
            emptyView.classList.add('hidden');

            let subtotal = 0;
            itemsList.innerHTML = cart.map((item, idx) => {
                const lineTotal = Number(item.price) * Number(item.quantity);
                subtotal += lineTotal;

                const attrsHtml = item.attributes && Object.keys(item.attributes).length
                    ? `<div class="flex flex-wrap gap-2 mt-1.5">` +
                      Object.entries(item.attributes).map(([k, v]) =>
                          `<span class="text-[9px] uppercase tracking-wider bg-stone-100 text-stone-600 px-2 py-0.5 border border-stone-200">${k}: <strong class="text-stone-900">${v}</strong></span>`
                      ).join('') + `</div>`
                    : '';

                return `
                    <div class="p-4 md:p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center space-x-4">
                            <div class="w-20 h-24 bg-stone-50 shrink-0 overflow-hidden border border-stone-100">
                                <img src="${item.image}" alt="${item.name}" class="w-full h-full object-cover mix-blend-multiply">
                            </div>
                            <div>
                                <h3 class="text-xs md:text-sm font-medium text-stone-900 tracking-wide uppercase">${item.name}</h3>
                                ${attrsHtml}
                                <p class="text-xs font-bold text-stone-900 mt-2">${formatBdt(item.price)}</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between w-full sm:w-auto sm:space-x-8 pt-4 sm:pt-0 border-t sm:border-t-0 border-stone-100">
                            <div class="flex items-center border border-stone-300 h-10 w-28 bg-white">
                                <button type="button" data-cart-dec="${idx}" class="w-9 h-full text-stone-600 hover:bg-stone-100 font-bold transition flex items-center justify-center">-</button>
                                <span class="w-full h-full text-center flex items-center justify-center text-stone-900 text-xs font-bold">${item.quantity}</span>
                                <button type="button" data-cart-inc="${idx}" class="w-9 h-full text-stone-600 hover:bg-stone-100 font-bold transition flex items-center justify-center">+</button>
                            </div>
                            <div class="text-right min-w-[70px]">
                                <p class="text-xs md:text-sm font-bold text-stone-900">${formatBdt(lineTotal)}</p>
                            </div>
                            <button type="button" data-cart-remove="${idx}" class="text-stone-400 hover:text-rose-600 transition p-1" title="Remove item">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                `;
            }).join('');

            if (subtotalEl) subtotalEl.textContent = formatBdt(subtotal);
            if (totalEl) totalEl.textContent = formatBdt(subtotal);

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
                        renderCart();
                    }
                });
            });

            itemsList.querySelectorAll('[data-cart-remove]').forEach((b) => {
                b.addEventListener('click', () => {
                    const i = Number(b.dataset.cartRemove);
                    const updated = getCart();
                    updated.splice(i, 1);
                    saveCart(updated);
                    renderCart();
                });
            });
        }

        renderCart();
    }

    // ------------------------------------------
    // 6. Checkout Page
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

        const cart = getCart();
        if (!cart.length) {
            form.classList.add('hidden');
            if (emptyBox) emptyBox.classList.remove('hidden');
            return;
        }

        const hasFreeShipping = cart.some((item) => item.freeShipping);
        const subtotal = cart.reduce((sum, item) => sum + Number(item.price) * Number(item.quantity), 0);

        if (freeBanner) {
            freeBanner.classList.toggle('hidden', !hasFreeShipping);
        }

        if (itemsBox) {
            itemsBox.innerHTML = cart.map((item) => `
                <div class="flex justify-between items-start text-xs pt-3">
                    <div class="flex-1 pr-4">
                        <p class="font-bold text-stone-900 uppercase tracking-wider line-clamp-1">${item.name}</p>
                        <p class="text-[10px] text-stone-500 mt-0.5">Qty: ${item.quantity} × ${formatBdt(item.price)}</p>
                    </div>
                    <div class="font-bold text-stone-900">
                        ${formatBdt(Number(item.price) * Number(item.quantity))}
                    </div>
                </div>
            `).join('');
        }

        function updateTotals() {
            const city = citySelect ? citySelect.value : 'Dhaka';
            const shipping = hasFreeShipping ? 0 : (city === 'Dhaka' ? 60 : 120);
            if (subtotalEl) subtotalEl.textContent = formatBdt(subtotal);
            if (shippingEl) {
                if (shipping === 0) {
                    shippingEl.className = 'font-bold text-emerald-600 uppercase tracking-wider';
                    shippingEl.textContent = '🚚 FREE';
                } else {
                    shippingEl.className = 'font-bold text-stone-900';
                    shippingEl.textContent = formatBdt(shipping);
                }
            }
            if (totalEl) totalEl.textContent = formatBdt(subtotal + shipping);
            return shipping;
        }

        if (citySelect) {
            citySelect.addEventListener('change', updateTotals);
        }
        updateTotals();

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const nameInput = document.getElementById('chk_guest_name');
            const phoneInput = document.getElementById('chk_guest_phone');
            const addressInput = document.getElementById('chk_guest_address');

            const checks = [
                { el: nameInput, errId: 'err-name', valid: nameInput.value.trim().length >= 2, msg: 'Full name is required.' },
                { el: phoneInput, errId: 'err-phone', valid: /^01[3-9]\d{8}$/.test(phoneInput.value.replace(/\D/g, '')), msg: 'Please enter a valid 11-digit BD phone number (01XXXXXXXXX).' },
                { el: addressInput, errId: 'err-address', valid: addressInput.value.trim().length >= 5, msg: 'Complete delivery address is required.' }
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

            const shipping = updateTotals();
            const demoOrder = {
                orderNumber: 'MRV-' + Math.floor(100000 + Math.random() * 900000),
                paymentMethod: 'COD',
                customerName: nameInput.value.trim(),
                customerPhone: phoneInput.value.trim(),
                shippingAddress: addressInput.value.trim(),
                city: citySelect ? citySelect.value : 'Dhaka',
                items: cart,
                totalAmount: subtotal + shipping
            };

            try {
                sessionStorage.setItem(ORDER_STORAGE_KEY, JSON.stringify(demoOrder));
            } catch (err) {}

            saveCart([]);
            window.location.href = 'order-success.html';
        });
    }

    // ------------------------------------------
    // 7. Order Success Page
    // ------------------------------------------
    function initOrderSuccessPage() {
        const root = document.getElementById('order-success-root');
        if (!root) return;

        let order = null;
        try {
            const raw = sessionStorage.getItem(ORDER_STORAGE_KEY);
            if (raw) order = JSON.parse(raw);
        } catch (e) {}

        if (!order) return; // Keep default demo HTML content

        const setText = (id, text) => {
            const el = document.getElementById(id);
            if (el) el.textContent = text;
        };

        setText('os-order-number', order.orderNumber);
        setText('os-payment-method', order.paymentMethod);
        setText('os-total-amount', '৳' + Number(order.totalAmount).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
        setText('os-customer-name', order.customerName);
        setText('os-customer-phone', order.customerPhone);
        setText('os-customer-address', `${order.shippingAddress}, ${order.city}`);

        const itemsList = document.getElementById('os-items-list');
        if (itemsList && Array.isArray(order.items) && order.items.length) {
            itemsList.innerHTML = order.items.map((item) => {
                const total = Number(item.price) * Number(item.quantity);
                return `
                    <div class="flex justify-between items-center text-xs md:text-sm">
                        <span class="text-gray-700 font-medium">${item.name} <span class="text-gray-400">× ${item.quantity}</span></span>
                        <span class="font-bold text-gray-900">৳${total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</span>
                    </div>
                `;
            }).join('');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateCartBadges();
        initNavbar();
        initHomeTabs();
        initCatalogFilters();
        initProductDetails();
        initCartPage();
        initCheckoutPage();
        initOrderSuccessPage();
    });
})();

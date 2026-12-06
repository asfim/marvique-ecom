# Marvique Storefront — Standalone Frontend Design Export

Clean static **HTML + Tailwind CSS + Vanilla JS** storefront design exported from the Laravel/Livewire project — ready to integrate into **any backend** (Laravel, Node.js, Django, PHP, ASP.NET, etc.) with zero PHP/Blade/Livewire dependencies.

## Folder Structure

```text
frontend-design/
├── index.html              # Home Page (Hero videos, Categories, Trending grid, Tailoring highlight, Reviews, Newsletter)
├── shop.html               # Shop / Collection Page (Desktop sidebar + Mobile filter drawer, Size/Color/Price filters, Sort)
├── category.html           # Category Page (Dynamic category header, Refine filters, Sold Out / Sale / Free Delivery states)
├── product-details.html    # Product Details (Image gallery, Variations, Hoodie Size Chart drawer, Qty, Mobile sticky bar, Related products)
├── cart.html               # Shopping Bag (Item list, Qty +/-, Remove, Order Summary, Empty cart state)
├── checkout.html           # Secure Checkout (Delivery form w/ validation & error auto-scroll, Dhaka/Outside Dhaka shipping, COD)
├── order-success.html      # Order Confirmed / Thank You Page
├── partials/
│   ├── navbar.html         # Reusable Header, Live Search, Cart Icon & Mobile Menu Drawer
│   └── footer.html         # Reusable Footer
└── assets/
    ├── css/
    │   ├── tailwind.css    # Precompiled Tailwind CSS (works offline, zero build required)
    │   └── custom.css      # Custom scrollbar, rich-text styles, Hoodie Size Chart animations
    ├── js/
    │   └── storefront.js   # Zero-dependency UI interactions & demo cart flow
    ├── images/             # Brand logos, favicon, tailoring photo, sample category & product images
    └── videos/             # Desktop & mobile hero background videos
```

## Quick Preview

Just double-click `index.html` (or serve `frontend-design/` with any static server). Every page is linked together and works interactively offline:
- Category tabs & live search dropdown work out of the box
- Shop / Category desktop & mobile filter drawers filter the grid live
- Product Details gallery switcher, Hoodie Size Chart slide-over drawer (click any row to auto-select size), Add to Bag, and Buy Now work end-to-end
- Cart, Checkout (with BD phone validation), and Order Success work together via `localStorage` / `sessionStorage`

## Connecting to Your Backend

1. **Templates / Layouts**: Copy `partials/navbar.html` and `partials/footer.html` into your backend's master layout, then port each page's `<main>` content into your views.
2. **Assets**: Move `assets/css/`, `assets/js/`, `assets/images/`, and `assets/videos/` into your new project's public/static directory.
3. **Dynamic Data & Actions**: Replace the demo product cards, `DEMO_CATALOG`, and `localStorage` cart calls in `assets/js/storefront.js` with your backend API routes or server-side form actions (`checkout.html` form, cart endpoints, search endpoint).

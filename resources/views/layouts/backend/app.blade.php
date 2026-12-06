<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $companySettings = \App\Models\HomepageSetting::get('company_settings', []);
        $siteName = $companySettings['site_name'] ?? $companySettings['name'] ?? 'eCommerce';
        $favicon = $companySettings['favicon'] ?? null;
    @endphp
    <title>@hasSection('title')@yield('title') - @endif{{ $siteName }}</title>
    @if($favicon)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $favicon) }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --admin-bg: #f4f6f9;
            --admin-surface: #ffffff;
            --admin-border: #e5e7eb;
            --admin-border-soft: #eef0f4;
            --admin-ink: #0f172a;
            --admin-ink-soft: #475569;
            --admin-muted: #64748b;
            --admin-sidebar-w: 260px;
            --admin-sidebar-bg: #0b1120;
            --admin-sidebar-bg-end: #111827;
            --admin-radius: 14px;
            --admin-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
            --admin-shadow-hover: 0 10px 24px rgba(15, 23, 42, 0.08);
        }

        body {
            background: var(--admin-bg);
            color: var(--admin-ink);
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
            margin: 0;
            -webkit-font-smoothing: antialiased;
        }

        /* =========================================================
           Sidebar (Modern Executive Dark Slate)
           ========================================================= */
        .sidebar {
            width: var(--admin-sidebar-w);
            background: linear-gradient(180deg, var(--admin-sidebar-bg) 0%, var(--admin-sidebar-bg-end) 100%);
            color: #cbd5e1;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            transition: left 0.28s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1030;
        }

        .sidebar .brand {
            padding: 18px 18px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
            flex-shrink: 0;
        }

        .sidebar .brand-link {
            display: flex;
            align-items: center;
            gap: 11px;
            color: #ffffff;
        }

        .sidebar .brand-logo-img {
            max-height: 36px;
            max-width: 110px;
            object-fit: contain;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.95);
            padding: 3px 6px;
        }

        .sidebar .brand-logo-badge {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 16px;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
        }

        .sidebar .brand-meta {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .sidebar .brand-name {
            font-size: 15px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.02em;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar .brand-sub {
            font-size: 10.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            margin-top: 2px;
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 12px 12px 20px;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-nav::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.2);
            border-radius: 999px;
        }
        .sidebar-nav::-webkit-scrollbar-thumb:hover {
            background: rgba(148, 163, 184, 0.38);
        }

        .sidebar .nav-section-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #64748b;
            padding: 14px 12px 6px;
        }

        .sidebar .nav-section-label:first-child {
            padding-top: 4px;
        }

        .sidebar .nav-link-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            margin-bottom: 2px;
            border-radius: 10px;
            color: #94a3b8;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.18s ease;
            position: relative;
        }

        .sidebar .nav-link-item i:first-child {
            width: 18px;
            text-align: center;
            font-size: 14px;
            color: #64748b;
            transition: color 0.18s ease;
            flex-shrink: 0;
        }

        .sidebar .nav-link-item:hover {
            color: #f8fafc;
            background: rgba(255, 255, 255, 0.06);
        }

        .sidebar .nav-link-item:hover i:first-child {
            color: #e2e8f0;
        }

        .sidebar .nav-link-item.active {
            color: #ffffff;
            background: linear-gradient(90deg, rgba(37, 99, 235, 0.28) 0%, rgba(37, 99, 235, 0.1) 100%);
            box-shadow: inset 3px 0 0 #3b82f6;
        }

        .sidebar .nav-link-item.active i:first-child {
            color: #60a5fa;
        }

        .sidebar .nav-link-item.parent-active {
            color: #f8fafc;
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar .nav-link-item.parent-active i:first-child {
            color: #60a5fa;
        }

        .sidebar .nav-chevron {
            margin-left: auto;
            font-size: 11px;
            color: #64748b;
            transition: transform 0.2s ease, color 0.2s ease;
        }

        .sidebar .nav-parent[aria-expanded="true"] .nav-chevron {
            transform: rotate(90deg);
            color: #cbd5e1;
        }

        .sidebar .nav-submenu {
            margin: 2px 0 6px 18px;
            padding-left: 10px;
            border-left: 1px solid rgba(148, 163, 184, 0.18);
        }

        .sidebar .nav-sub-item {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 7px 11px;
            margin-bottom: 2px;
            border-radius: 8px;
            color: #94a3b8;
            font-size: 12.5px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.16s ease;
        }

        .sidebar .nav-sub-item i {
            font-size: 12.5px;
            width: 16px;
            text-align: center;
            color: #64748b;
        }

        .sidebar .nav-sub-item:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar .nav-sub-item:hover i {
            color: #cbd5e1;
        }

        .sidebar .nav-sub-item.active {
            color: #ffffff;
            font-weight: 600;
            background: rgba(59, 130, 246, 0.2);
        }

        .sidebar .nav-sub-item.active i {
            color: #60a5fa;
        }

        .sidebar-footer {
            padding: 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.07);
            flex-shrink: 0;
        }

        .sidebar-store-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 9px 12px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #e2e8f0;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.08);
            text-decoration: none;
            transition: all 0.18s ease;
        }

        .sidebar-store-btn:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.18);
        }

        /* =========================================================
           Main Content Shell & Executive Topbar
           ========================================================= */
        .main {
            margin-left: var(--admin-sidebar-w);
            padding: 24px 28px 44px;
            position: relative;
            min-height: 100vh;
        }

        .dash-topbar,
        .main > .clearfix.mb-4 {
            background: var(--admin-surface);
            border: 1px solid var(--admin-border);
            border-radius: var(--admin-radius);
            padding: 16px 22px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }

        .main > .clearfix.mb-4 {
            min-height: 70px;
            margin-bottom: 1.5rem !important;
        }

        .main > .clearfix.mb-4 > h4 {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--admin-ink);
            letter-spacing: -0.02em;
            margin-top: 4px;
            margin-bottom: 0;
        }

        .main > .clearfix.mb-4 > p {
            font-size: 12.5px;
            color: var(--admin-muted);
            margin-top: 3px;
            margin-bottom: 0;
        }

        /* User Chip & Dropdown */
        .user-chip {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 5px 14px 5px 6px;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            text-decoration: none;
            color: var(--admin-ink);
            transition: all 0.18s ease;
        }

        .user-chip:hover {
            border-color: #0f172a;
            background: #ffffff;
            color: var(--admin-ink);
        }

        .user-chip img {
            width: 32px;
            height: 32px;
            object-fit: cover;
            border-radius: 50%;
        }

        .user-chip .name {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--admin-ink);
            line-height: 1.2;
        }

        .user-chip .role {
            font-size: 10.5px;
            font-weight: 600;
            color: var(--admin-muted);
            display: block;
            margin-top: 0;
        }

        .dropdown-menu {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
            padding: 6px;
            font-size: 13px;
        }

        .dropdown-item {
            border-radius: 8px;
            padding: 8px 12px;
            font-weight: 600;
            color: #334155;
            background: transparent;
            border: none;
            width: 100%;
            text-align: left;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .dropdown-item:hover,
        .dropdown-item:focus {
            background-color: #f1f5f9;
            color: var(--admin-ink);
        }

        .dropdown-item.text-danger {
            color: #dc2626 !important;
        }

        .dropdown-item.text-danger:hover,
        .dropdown-item.text-danger:focus {
            background-color: #fef2f2 !important;
            color: #b91c1c !important;
        }

        .dropdown-divider {
            margin: 6px 4px;
            border-color: #eef0f4;
        }

        /* =========================================================
           Executive Cards, KPI Tiles & Panels
           ========================================================= */
        .stat-card {
            background: var(--admin-surface);
            border: 1px solid var(--admin-border-soft);
            border-radius: var(--admin-radius);
            padding: 22px 24px;
            box-shadow: var(--admin-shadow);
        }

        .stat-card h2 {
            font-weight: 800;
            color: var(--admin-ink);
            letter-spacing: -0.02em;
            margin: 0;
        }

        .stat-card > p {
            color: var(--admin-muted);
            margin: 0;
            font-size: 13px;
        }

        .card {
            background: var(--admin-surface);
            border: 1px solid var(--admin-border-soft) !important;
            border-radius: var(--admin-radius) !important;
            box-shadow: var(--admin-shadow) !important;
        }

        .card-header {
            background: #f8fafc;
            border-bottom: 1px solid var(--admin-border-soft);
            padding: 14px 20px;
            font-weight: 700;
            color: var(--admin-ink);
            border-top-left-radius: var(--admin-radius) !important;
            border-top-right-radius: var(--admin-radius) !important;
        }

        .card-body {
            padding: 20px 22px;
        }

        .dash-kpi-card {
            background: var(--admin-surface);
            border: 1px solid var(--admin-border-soft);
            border-radius: var(--admin-radius);
            padding: 20px;
            box-shadow: var(--admin-shadow);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }

        .dash-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--admin-shadow-hover);
        }

        .dash-kpi-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .dash-kpi-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--admin-muted);
            margin-bottom: 4px;
        }

        .dash-kpi-value {
            font-size: 26px;
            font-weight: 800;
            color: var(--admin-ink);
            line-height: 1.15;
            margin-bottom: 8px;
            letter-spacing: -0.02em;
        }

        .dash-kpi-meta {
            font-size: 12px;
            color: var(--admin-muted);
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .dash-panel {
            background: var(--admin-surface);
            border: 1px solid var(--admin-border-soft);
            border-radius: var(--admin-radius);
            padding: 20px 22px;
            box-shadow: var(--admin-shadow);
            height: 100%;
        }

        .dash-panel-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--admin-ink);
            margin: 0;
        }

        .dash-panel-sub {
            font-size: 12px;
            color: var(--admin-muted);
            margin: 2px 0 0;
        }

        .dash-status-tile {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            border-radius: 12px;
            border: 1px solid var(--admin-border-soft);
            background: #f8fafc;
            text-decoration: none;
            color: inherit;
            transition: all 0.2s ease;
        }

        .dash-status-tile:hover {
            background: #ffffff;
            border-color: #cbd5e1;
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(15, 23, 42, 0.05);
            color: inherit;
        }

        .dash-status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
        }

        .dash-action-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #1e293b;
            transition: all 0.2s ease;
        }

        .dash-action-link:hover {
            border-color: #0f172a;
            background: #0f172a;
            color: #ffffff;
        }

        .dash-action-link.primary {
            background: #0f172a;
            border-color: #0f172a;
            color: #ffffff;
        }

        .dash-action-link.primary:hover {
            background: #1e293b;
            color: #ffffff;
        }

        .dash-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
            letter-spacing: 0.02em;
        }

        /* =========================================================
           Tables (Clean Executive Data Tables)
           ========================================================= */
        .table-responsive {
            border: 1px solid var(--admin-border-soft);
            border-radius: 12px;
            background: #ffffff;
        }

        .table-responsive > table.table {
            margin-bottom: 0;
        }

        table.table {
            --bs-table-border-color: #eef0f4;
            --bs-table-hover-bg: #f8fafc;
            --bs-table-striped-bg: #fafbfd;
            font-size: 13.5px;
            color: #1e293b;
        }

        table.table thead th {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            font-weight: 700;
            background-color: #f8fafc !important;
            border-bottom: 1px solid #e2e8f0 !important;
            border-color: #eef0f4 !important;
            padding: 12px 14px;
            white-space: nowrap;
        }

        table.table tbody tr:not(.order-row-fraud) > td,
        table.table tbody tr:not(.order-row-fraud) > th {
            padding: 12px 14px;
            vertical-align: middle;
            border-color: #eef0f4 !important;
        }

        table.table tbody tr:not(.order-row-fraud):hover > td {
            background-color: #f8fafc;
        }

        table.table.table-bordered {
            border-color: #eef0f4 !important;
        }

        /* =========================================================
           Semantic Button System (Refined Executive Palette)
           ========================================================= */
        .btn {
            border-radius: 9px;
            font-weight: 600;
            font-size: 13px;
            padding: 7px 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.18s ease;
        }

        .btn-sm {
            padding: 5px 11px;
            font-size: 12px;
            border-radius: 8px;
        }

        .btn-lg {
            padding: 10px 20px;
            font-size: 14px;
            border-radius: 10px;
        }

        .btn-primary {
            background-color: #0f172a;
            border-color: #0f172a;
            color: #ffffff;
        }
        .btn-primary:hover,
        .btn-primary:focus,
        .btn-primary:active {
            background-color: #1e293b !important;
            border-color: #1e293b !important;
            color: #ffffff !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.18);
        }

        .btn-dark {
            background-color: #0f172a;
            border-color: #0f172a;
            color: #ffffff;
        }
        .btn-dark:hover {
            background-color: #1e293b;
            border-color: #1e293b;
            transform: translateY(-1px);
        }

        .btn-success {
            background-color: #059669;
            border-color: #059669;
            color: #ffffff;
        }
        .btn-success:hover {
            background-color: #047857;
            border-color: #047857;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.22);
        }

        .btn-danger {
            background-color: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }
        .btn-danger:hover {
            background-color: #b91c1c;
            border-color: #b91c1c;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.22);
        }

        .btn-warning {
            background-color: #f59e0b;
            border-color: #f59e0b;
            color: #0f172a;
        }
        .btn-warning:hover {
            background-color: #d97706;
            border-color: #d97706;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-info {
            background-color: #0284c7;
            border-color: #0284c7;
            color: #ffffff;
        }
        .btn-info:hover {
            background-color: #0369a1;
            border-color: #0369a1;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background-color: #475569;
            border-color: #475569;
            color: #ffffff;
        }
        .btn-secondary:hover {
            background-color: #334155;
            border-color: #334155;
            transform: translateY(-1px);
        }

        .btn-light {
            background-color: #f8fafc;
            border-color: #e2e8f0;
            color: #1e293b;
        }
        .btn-light:hover {
            background-color: #f1f5f9;
            border-color: #cbd5e1;
            color: #0f172a;
        }

        .btn-outline-primary {
            color: #0f172a;
            border-color: #cbd5e1;
            background: #ffffff;
        }
        .btn-outline-primary:hover {
            background-color: #0f172a;
            border-color: #0f172a;
            color: #ffffff;
        }

        .btn-outline-secondary {
            color: #475569;
            border-color: #cbd5e1;
            background: #ffffff;
        }
        .btn-outline-secondary:hover {
            background-color: #475569;
            border-color: #475569;
            color: #ffffff;
        }

        .btn-outline-danger {
            color: #dc2626;
            border-color: #fecaca;
            background: #ffffff;
        }
        .btn-outline-danger:hover {
            background-color: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }

        .btn-outline-success {
            color: #059669;
            border-color: #a7f3d0;
            background: #ffffff;
        }
        .btn-outline-success:hover {
            background-color: #059669;
            border-color: #059669;
            color: #ffffff;
        }

        .btn-outline-warning {
            color: #b45309;
            border-color: #fde68a;
            background: #ffffff;
        }
        .btn-outline-warning:hover {
            background-color: #f59e0b;
            border-color: #f59e0b;
            color: #0f172a;
        }

        .btn-outline-dark {
            color: #0f172a;
            border-color: #94a3b8;
            background: #ffffff;
        }
        .btn-outline-dark:hover {
            background-color: #0f172a;
            border-color: #0f172a;
            color: #ffffff;
        }

        /* =========================================================
           Form Controls, Badges, Alerts, Modals & Pagination
           ========================================================= */
        .form-label {
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .form-control,
        .form-select {
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            padding: 8px 12px;
            font-size: 13.5px;
            color: var(--admin-ink);
            background-color: #ffffff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-control-sm,
        .form-select-sm {
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 12.5px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0f172a;
            box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.08);
        }

        .input-group-text {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
        }

        .form-check-input:checked {
            background-color: #0f172a;
            border-color: #0f172a;
        }

        .form-check-input:focus {
            border-color: #0f172a;
            box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.1);
        }

        .badge {
            border-radius: 999px;
            font-weight: 600;
            padding: 0.36em 0.72em;
            font-size: 11px;
            letter-spacing: 0.02em;
        }

        .badge code {
            color: inherit;
            background: rgba(255, 255, 255, 0.18);
            padding: 1px 5px;
            border-radius: 4px;
        }

        .alert {
            border-radius: 12px;
            font-size: 13.5px;
            border-width: 1px;
        }

        .alert-success {
            background-color: #ecfdf5;
            border-color: #a7f3d0;
            color: #065f46;
        }

        .alert-danger {
            background-color: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .alert-warning {
            background-color: #fffbeb;
            border-color: #fde68a;
            color: #92400e;
        }

        .alert-info {
            background-color: #eff6ff;
            border-color: #bfdbfe;
            color: #1e40af;
        }

        .modal-content {
            border: 1px solid var(--admin-border-soft);
            border-radius: 16px;
            box-shadow: 0 24px 54px rgba(15, 23, 42, 0.18);
        }

        .modal-header {
            border-bottom: 1px solid var(--admin-border-soft);
            padding: 16px 22px;
        }

        .modal-footer {
            border-top: 1px solid var(--admin-border-soft);
            padding: 14px 22px;
        }

        .list-group-item.active {
            background-color: #0f172a;
            border-color: #0f172a;
            color: #ffffff;
        }

        .pagination {
            gap: 4px;
            margin-bottom: 0;
        }

        .pagination .page-link {
            border-radius: 8px !important;
            border: 1px solid #e2e8f0;
            color: #334155;
            font-size: 12.5px;
            font-weight: 600;
            padding: 6px 12px;
        }

        .pagination .page-link:hover {
            background-color: #f1f5f9;
            border-color: #cbd5e1;
            color: #0f172a;
        }

        .pagination .page-item.active .page-link {
            background-color: #0f172a;
            border-color: #0f172a;
            color: #ffffff;
        }

        /* =========================================================
           Mobile Responsive Layout
           ========================================================= */
        @media (max-width: 991.98px) {
            .sidebar {
                left: calc(var(--admin-sidebar-w) * -1);
                z-index: 1050;
            }
            .sidebar.show {
                left: 0;
            }
            .main {
                margin-left: 0 !important;
                padding: 78px 16px 32px !important;
            }
            .mobile-header {
                display: flex !important;
                align-items: center;
                justify-content: space-between;
                background: var(--admin-sidebar-bg);
                color: #ffffff;
                padding: 0 16px;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                height: 60px;
                z-index: 1040;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            }
            .mobile-header .brand-title {
                font-weight: 800;
                font-size: 15.5px;
                margin: 0;
                color: #ffffff;
                text-decoration: none;
                letter-spacing: -0.01em;
            }
            .mobile-header .toggle-btn {
                background: transparent !important;
                border: none !important;
                color: #ffffff !important;
                font-size: 24px;
                padding: 4px;
                line-height: 1;
            }
            .sidebar-backdrop {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.55);
                backdrop-filter: blur(2px);
                z-index: 1045;
            }
            .sidebar-backdrop.show {
                display: block;
            }
        }
        @media (min-width: 992px) {
            .mobile-header,
            .sidebar-backdrop {
                display: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Mobile Header -->
    <div class="mobile-header">
        <button class="toggle-btn" id="sidebarToggle" type="button" aria-label="Toggle Menu"><i class="bi bi-list"></i></button>
        <a href="{{ route('admin.dashboard') }}" class="brand-title">{{ $siteName }}</a>
        <div style="width: 32px;"></div>
    </div>

    <!-- Sidebar Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    @include('layouts.backend.sidenav')

    <!-- Main Content -->
    <div class="main">
      @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const toggle = document.getElementById('sidebarToggle');
            const sidebar = document.querySelector('.sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');

            if (toggle && sidebar && backdrop) {
                function toggleSidebar() {
                    sidebar.classList.toggle('show');
                    backdrop.classList.toggle('show');
                }

                toggle.addEventListener('click', toggleSidebar);
                backdrop.addEventListener('click', toggleSidebar);

                sidebar.querySelectorAll('a:not([data-bs-toggle="collapse"])').forEach(link => {
                    link.addEventListener('click', function() {
                        if (sidebar.classList.contains('show')) {
                            toggleSidebar();
                        }
                    });
                });
            }

            // Strip legacy hard gray (#a1a1a1) inline border overrides so the modern theme applies cleanly
            document.querySelectorAll('.form-control, .form-select, table.table').forEach(function(el) {
                if (el.style.borderColor === 'rgb(161, 161, 161)') {
                    el.style.removeProperty('border-color');
                }
            });

            // Dynamically wrap standalone tables in table-responsive
            document.querySelectorAll("table.table").forEach(function(table) {
                if (!table.parentElement.classList.contains("table-responsive")) {
                    const wrapper = document.createElement("div");
                    wrapper.className = "table-responsive mb-3";
                    table.parentNode.insertBefore(wrapper, table);
                    wrapper.appendChild(table);
                }
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Global override for native alert
        window.nativeAlert = window.alert;
        window.alert = function(message) {
            Swal.fire({
                text: message,
                icon: 'warning',
                confirmButtonColor: '#0f172a'
            });
        };
    </script>
    @stack('scripts')
</body>
</html>

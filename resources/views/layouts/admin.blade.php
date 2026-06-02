<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — PT Hongfeng</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --red: #b91c1c;
            --red-dark: #991b1b;
            --red-light: #fee2e2;
            --red-mid: #f87171;
            --sidebar-bg: #111827;
            --sidebar-border: rgba(255,255,255,0.08);
            --sidebar-text: #9ca3af;
            --sidebar-text-hover: #e5e7eb;
            --bg: #f3f4f6;
            --surface: #ffffff;
            --border: #e5e7eb;
            --text: #111827;
            --text-muted: #6b7280;
            --text-faint: #9ca3af;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 220px;
            flex-shrink: 0;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
        }

        .sidebar-logo {
            padding: 20px 16px;
            border-bottom: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-logo-badge {
            width: 38px; height: 38px;
            background: var(--red);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700; color: white;
            flex-shrink: 0;
        }

        .sidebar-logo-text {
            color: white;
            font-size: 12px; font-weight: 700;
            line-height: 1.3;
        }

        .sidebar-logo-sub {
            color: var(--sidebar-text);
            font-size: 10px; font-weight: 400;
        }

        .sidebar-nav {
            padding: 12px 10px;
            flex: 1;
            overflow-y: auto;
        }

        .sidebar-section-label {
            font-size: 10px;
            font-weight: 600;
            color: #4b5563;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 8px 10px 4px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 13px;
            color: var(--sidebar-text);
            text-decoration: none;
            margin-bottom: 2px;
            transition: background 0.15s, color 0.15s;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.07);
            color: var(--sidebar-text-hover);
        }

        .nav-item.active {
            background: rgba(185,28,28,0.25);
            color: #fca5a5;
        }

        .nav-item.active i {
            color: var(--red-mid);
        }

        .nav-item i {
            font-size: 15px;
            width: 16px;
            text-align: center;
        }

        .sidebar-bottom {
            padding: 10px 10px 16px;
            border-top: 1px solid var(--sidebar-border);
        }

        /* ── MAIN ── */
        .main-wrap {
            margin-left: 220px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
        }

        .topbar-breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: var(--text-muted);
        }

        .topbar-breadcrumb a {
            color: var(--text-muted);
            text-decoration: none;
        }

        .topbar-breadcrumb a:hover { color: var(--red); }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar-avatar {
            width: 34px; height: 34px;
            background: var(--red);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700; color: white;
        }

        .topbar-user {
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
        }

        .page-content {
            padding: 28px;
            flex: 1;
        }

        /* ── ALERTS ── */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .alert-danger  { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 16px;
            border-radius: 9px;
            font-size: 13px; font-weight: 600;
            font-family: inherit;
            border: none; cursor: pointer;
            text-decoration: none;
            transition: all 0.15s;
        }

        .btn-primary { background: var(--red); color: white; }
        .btn-primary:hover { background: var(--red-dark); color: white; }

        .btn-secondary {
            background: white; color: var(--text-muted);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover { color: var(--text); border-color: #d1d5db; }

        .btn-danger { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        .btn-danger:hover { background: #fecaca; }

        .btn-sm { padding: 6px 11px; font-size: 12px; border-radius: 7px; }

        /* ── CARDS ── */
        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }

        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-size: 14px; font-weight: 700;
            color: var(--text);
            display: flex; align-items: center; gap: 8px;
        }

        .card-body { padding: 20px; }

        /* ── FORMS ── */
        .form-group { margin-bottom: 20px; }

        .form-label {
            display: block;
            font-size: 13px; font-weight: 600;
            color: var(--text);
            margin-bottom: 6px;
        }

        .form-label span { color: var(--red); }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            font-size: 13px;
            font-family: inherit;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: white;
            color: var(--text);
            outline: none;
            transition: border-color 0.15s;
        }

        .form-control:focus { border-color: var(--red); box-shadow: 0 0 0 3px rgba(185,28,28,0.1); }

        .form-control.is-invalid { border-color: #ef4444; }

        .invalid-feedback {
            font-size: 12px; color: #ef4444;
            margin-top: 4px;
        }

        .form-hint {
            font-size: 12px; color: var(--text-faint);
            margin-top: 4px;
        }

        textarea.form-control { resize: vertical; min-height: 100px; }

        select.form-control { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; padding-right: 32px; }

        /* ── STATS ── */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px;
        }

        .stat-card-label {
            font-size: 11px; font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex; align-items: center; gap: 6px;
            margin-bottom: 8px;
        }

        .stat-card-value { font-size: 28px; font-weight: 700; color: var(--text); }
        .stat-card-sub { font-size: 12px; color: var(--text-faint); margin-top: 2px; }

        /* ── BADGE ── */
        .badge {
            display: inline-flex; align-items: center; gap: 4px;
            font-size: 11px; font-weight: 600;
            padding: 3px 9px; border-radius: 20px;
        }

        .badge-red   { background: var(--red-light); color: var(--red); }
        .badge-green { background: #dcfce7; color: #15803d; }
        .badge-gray  { background: #f3f4f6; color: #6b7280; }

        /* ── TABLE ── */
        .table-wrap { overflow-x: auto; }

        table.admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th {
            padding: 10px 16px;
            font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.5px;
            color: var(--text-muted);
            background: #f9fafb;
            border-bottom: 1px solid var(--border);
            text-align: left;
            white-space: nowrap;
        }

        .admin-table td {
            padding: 13px 16px;
            font-size: 13px;
            color: var(--text);
            border-bottom: 1px solid #f3f4f6;
            vertical-align: middle;
        }

        .admin-table tr:last-child td { border-bottom: none; }
        .admin-table tbody tr:hover td { background: #fafafa; }

        /* ── PAGINATION ── */
        .table-footer {
            padding: 12px 16px;
            border-top: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            font-size: 12px; color: var(--text-muted);
        }

        /* ── EMPTY STATE ── */
        .empty-state {
            padding: 64px 24px;
            text-align: center;
        }

        .empty-icon {
            width: 60px; height: 60px;
            background: var(--red-light);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
            font-size: 24px; color: var(--red);
        }

        .empty-title { font-size: 15px; font-weight: 700; color: var(--text); margin-bottom: 6px; }
        .empty-desc { font-size: 13px; color: var(--text-muted); margin-bottom: 20px; }

        /* ── IMAGE THUMB ── */
        .img-thumb {
            width: 44px; height: 44px;
            border-radius: 9px;
            object-fit: cover;
            border: 1px solid var(--border);
            background: #f3f4f6;
        }

        .img-thumb-placeholder {
            width: 44px; height: 44px;
            border-radius: 9px;
            background: #f3f4f6;
            border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            color: var(--text-faint); font-size: 18px;
        }
    </style>
</head>
<body>

{{-- SIDEBAR --}}
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="sidebar-logo-badge">HF</div>
        <div>
            <div class="sidebar-logo-text">PT HONGFENG</div>
            <div class="sidebar-logo-sub">Admin Panel</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Menu</div>

        <a href="{{ route('admin.dashboard') }}"
           class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-th-large"></i> Dashboard
        </a>

        <a href="{{ route('admin.products.index') }}"
           class="nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="fas fa-box-open"></i> Produk
        </a>

        <div class="sidebar-section-label" style="margin-top:8px;">Lainnya</div>

        <a href="{{ url('/') }}" target="_blank" class="nav-item">
            <i class="fas fa-external-link-alt"></i> Lihat Website
        </a>
    </nav>

    <div class="sidebar-bottom">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="nav-item" style="width:100%;background:none;border:none;cursor:pointer;text-align:left;color:#f87171;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>
</aside>

{{-- MAIN --}}
<div class="main-wrap">
    <header class="topbar">
        <div>
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            <div class="topbar-breadcrumb">
                <a href="{{ route('admin.dashboard') }}">Home</a>
                @yield('breadcrumb')
            </div>
        </div>
        <div class="topbar-right">
            @yield('topbar-actions')
            <div class="topbar-avatar">A</div>
            <span class="topbar-user">Admin</span>
        </div>
    </header>

    <main class="page-content">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>
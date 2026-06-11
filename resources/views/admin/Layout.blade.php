<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - MyStore</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --black: #0a0a0a;
            --white: #ffffff;
            --grey: #f5f5f5;
            --border: #e0e0e0;
            --mid: #888;
            --red: #e53935;
            --green: #43a047;
            --sidebar: 240px;
        }
        body { font-family: 'DM Sans', sans-serif; background: #f5f5f5; color: var(--black); display: flex; min-height: 100vh; }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar);
            background: var(--black);
            color: var(--white);
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }
        .sidebar-logo {
            padding: 28px 24px;
            font-size: 1.4rem;
            font-weight: 800;
            letter-spacing: 3px;
            border-bottom: 1px solid #222;
            color: var(--white);
        }
        .sidebar-logo span { font-size: 0.65rem; display: block; color: #666; letter-spacing: 2px; text-transform: uppercase; margin-top: 4px; }
        .sidebar-nav { flex: 1; padding: 20px 0; }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 24px;
            color: #888;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        .nav-item:hover { color: var(--white); background: #111; }
        .nav-item.active { color: var(--white); background: #111; border-left-color: var(--white); }
        .nav-item svg { width: 18px; height: 18px; stroke: currentColor; fill: none; stroke-width: 2; flex-shrink: 0; }
        .sidebar-footer { padding: 20px 24px; border-top: 1px solid #222; }
        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #666;
            text-decoration: none;
            font-size: 0.8rem;
            transition: color 0.2s;
        }
        .logout-btn:hover { color: var(--white); }
        .logout-btn svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2; }

        /* MAIN */
        .main { margin-left: var(--sidebar); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }

        /* TOPBAR */
        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .topbar h1 { font-size: 1.2rem; font-weight: 700; }
        .topbar-right { display: flex; align-items: center; gap: 16px; font-size: 0.85rem; color: var(--mid); }

        /* CONTENT */
        .content { padding: 32px; flex: 1; }

        /* FLASH */
        .flash { padding: 12px 20px; border-radius: 6px; margin-bottom: 24px; font-size: 0.875rem; font-weight: 500; }
        .flash-success { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
        .flash-error   { background: #ffebee; color: #c62828; border: 1px solid #ef9a9a; }

        /* CARDS */
        .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 32px; }
        .stat-card { background: var(--white); padding: 24px; border: 1px solid var(--border); border-radius: 8px; }
        .stat-card .label { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 1.5px; color: var(--mid); margin-bottom: 8px; }
        .stat-card .value { font-size: 2rem; font-weight: 800; margin-bottom: 4px; }
        .stat-card .sub   { font-size: 0.78rem; color: var(--mid); }
        .stat-card.black  { background: var(--black); color: var(--white); }
        .stat-card.black .label { color: #666; }
        .stat-card.black .sub   { color: #666; }

        /* TABLE */
        .table-card { background: var(--white); border: 1px solid var(--border); border-radius: 8px; overflow: hidden; }
        .table-header { padding: 20px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .table-header h2 { font-size: 1rem; font-weight: 700; }
        table { width: 100%; border-collapse: collapse; }
        thead th { background: #f9f9f9; padding: 12px 16px; text-align: left; font-size: 0.72rem; letter-spacing: 1.5px; text-transform: uppercase; color: var(--mid); font-weight: 600; border-bottom: 1px solid var(--border); }
        tbody td { padding: 14px 16px; font-size: 0.875rem; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #fafafa; }

        /* BADGES */
        .badge { padding: 4px 12px; border-radius: 20px; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase; }
        .badge-pending    { background: #fff3e0; color: #e65100; }
        .badge-confirmed  { background: #e8f5e9; color: #2e7d32; }
        .badge-processing { background: #e3f2fd; color: #1565c0; }
        .badge-shipped    { background: #f3e5f5; color: #6a1b9a; }
        .badge-delivered  { background: #e8f5e9; color: #1b5e20; }
        .badge-cancelled  { background: #ffebee; color: #b71c1c; }

        /* BUTTONS */
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 18px; font-family: 'DM Sans', sans-serif; font-size: 0.8rem; font-weight: 600; letter-spacing: 0.5px; cursor: pointer; border: none; border-radius: 4px; text-decoration: none; transition: all 0.2s; }
        .btn-black  { background: var(--black); color: var(--white); }
        .btn-black:hover { background: #333; }
        .btn-white  { background: var(--white); color: var(--black); border: 1px solid var(--border); }
        .btn-white:hover { background: #f5f5f5; }
        .btn-red    { background: var(--red); color: var(--white); }
        .btn-red:hover { background: #c62828; }
        .btn-green  { background: var(--green); color: var(--white); }
        .btn svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; }

        /* FORMS */
        .form-card { background: var(--white); border: 1px solid var(--border); border-radius: 8px; padding: 32px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1/-1; }
        .form-group label { font-size: 0.75rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: #444; }
        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 10px 14px;
            border: 2px solid var(--border);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.875rem;
            outline: none;
            border-radius: 4px;
            transition: border-color 0.2s;
            background: var(--white);
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus { border-color: var(--black); }
        .form-group textarea { resize: vertical; min-height: 80px; }
        .checkbox-label { display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 0.875rem; font-weight: 500; }
        .checkbox-label input { width: 18px; height: 18px; cursor: pointer; }

        /* SEARCH BAR */
        .search-bar { display: flex; gap: 10px; margin-bottom: 20px; }
        .search-bar input, .search-bar select {
            padding: 10px 14px;
            border: 1px solid var(--border);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.875rem;
            outline: none;
            border-radius: 4px;
            background: var(--white);
        }
        .search-bar input { flex: 1; }

        /* PAGINATION */
        .pagination { display: flex; gap: 6px; justify-content: center; padding: 20px; }
        .pagination a, .pagination span { display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 10px; border: 1px solid var(--border); text-decoration: none; font-size: 0.8rem; color: var(--black); border-radius: 4px; transition: all 0.2s; }
        .pagination a:hover { background: var(--black); color: var(--white); border-color: var(--black); }
        .pagination .active { background: var(--black); color: var(--white); border-color: var(--black); }

        /* STATUS GRID */
        .status-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 32px; }
        .status-item { background: var(--white); border: 1px solid var(--border); border-radius: 8px; padding: 16px; display: flex; justify-content: space-between; align-items: center; }
        .status-item .name { font-size: 0.78rem; color: var(--mid); text-transform: uppercase; letter-spacing: 1px; }
        .status-item .count { font-size: 1.5rem; font-weight: 800; }

        @media (max-width: 1024px) {
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo">
        MyStore
        <span>Admin Panel</span>
    </div>
    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
            Dashboard
        </a>
        <a href="{{ route('admin.orders') }}" class="nav-item {{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="2"/><path d="m9 12 2 2 4-4"/></svg>
            Orders
            @php $pending = \App\Models\Order::where('status','pending')->count(); @endphp
            @if($pending > 0)
                <span style="background:#e53935;color:#fff;border-radius:10px;padding:2px 8px;font-size:0.65rem;margin-left:auto">{{ $pending }}</span>
            @endif
        </a>
        <a href="{{ route('admin.products') }}" class="nav-item {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/></svg>
            Products
        </a>
        <a href="{{ route('home') }}" target="_blank" class="nav-item">
            <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            View Store
        </a>
    </nav>
    <div class="sidebar-footer">
        <a href="{{ route('admin.logout') }}" class="logout-btn">
            <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Logout
        </a>

        
    </div>
</aside>

<!-- MAIN -->
<div class="main">
    <div class="topbar">
        <h1>@yield('page-title', 'Dashboard')</h1>
        <div class="topbar-right">
            <span>Admin: {{ session('admin_email') }}</span>
        </div>
    </div>

    <div class="content">
        @if(session('success'))
            <div class="flash flash-success">✓ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash flash-error">✗ {{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</div>

@stack('scripts')
</body>
</html>
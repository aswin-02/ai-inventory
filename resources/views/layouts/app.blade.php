<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AI Inventory — Smart inventory management for modern businesses.">
    <title>@yield('title', 'AI Inventory') | AI Inventory</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:         #0d0f14;
            --surface:    #141720;
            --surface-2:  #1c2030;
            --border:     rgba(255,255,255,.07);
            --accent:     #6c63ff;
            --accent-2:   #a78bfa;
            --accent-glow:rgba(108,99,255,.25);
            --text:       #e8eaf0;
            --text-muted: #7a7f99;
            --success:    #10b981;
            --warning:    #f59e0b;
            --danger:     #ef4444;
            --radius:     14px;
            --radius-sm:  8px;
            --shadow:     0 8px 32px rgba(0,0,0,.4);
        }

        html { font-size: 16px; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.6;
        }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: 240px; height: 100vh;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            z-index: 100;
            padding: 0 0 24px;
        }
        .sidebar-brand {
            display: flex; align-items: center; gap: 12px;
            padding: 24px 20px;
            border-bottom: 1px solid var(--border);
            text-decoration: none;
        }
        .sidebar-brand .logo {
            width: 38px; height: 38px; border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            display: grid; place-items: center;
            font-size: 18px; font-weight: 800; color: #fff;
            flex-shrink: 0;
            box-shadow: 0 4px 12px var(--accent-glow);
        }
        .sidebar-brand .brand-text { line-height: 1.2; }
        .sidebar-brand .brand-text strong { display: block; font-size: .95rem; color: var(--text); }
        .sidebar-brand .brand-text span  { font-size: .72rem; color: var(--text-muted); letter-spacing: .04em; }

        .sidebar-nav { flex: 1; padding: 18px 12px; display: flex; flex-direction: column; gap: 4px; }
        .nav-label { font-size: .68rem; font-weight: 600; letter-spacing: .1em; color: var(--text-muted); text-transform: uppercase; padding: 8px 8px 4px; }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: var(--radius-sm);
            text-decoration: none; color: var(--text-muted);
            font-size: .875rem; font-weight: 500;
            transition: all .2s;
        }
        .nav-item:hover, .nav-item.active {
            color: var(--text);
            background: rgba(108,99,255,.12);
        }
        .nav-item.active { color: var(--accent-2); }
        .nav-item .icon { font-size: 1rem; width: 20px; text-align: center; }

        .sidebar-footer {
            padding: 16px 20px 0;
            border-top: 1px solid var(--border);
            font-size: .75rem; color: var(--text-muted);
        }

        /* ── Main content ── */
        .main { margin-left: 240px; min-height: 100vh; display: flex; flex-direction: column; }
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 14px 32px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
            backdrop-filter: blur(10px);
        }
        .topbar-title { font-size: 1rem; font-weight: 600; color: var(--text); }
        .topbar-breadcrumb { font-size: .78rem; color: var(--text-muted); margin-top: 2px; }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            display: grid; place-items: center; font-weight: 700; font-size: .85rem; color: #fff;
        }

        .page-body { flex: 1; padding: 28px 32px; }

        /* ── Cards ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
        }
        .card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-title { font-size: .95rem; font-weight: 600; color: var(--text); }
        .card-body { padding: 24px; }

        /* ── Stat cards ── */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            position: relative; overflow: hidden;
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow); }
        .stat-card::before {
            content:''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, var(--accent), var(--accent-2));
        }
        .stat-card.warning::before  { background: linear-gradient(90deg, var(--warning), #fbbf24); }
        .stat-card.danger::before   { background: linear-gradient(90deg, var(--danger),  #f87171); }
        .stat-card.success::before  { background: linear-gradient(90deg, var(--success), #34d399); }
        .stat-card.value::before    { background: linear-gradient(90deg, #06b6d4, #818cf8); }
        .stat-label { font-size: .72rem; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; color: var(--text-muted); margin-bottom: 8px; }
        .stat-value { font-size: 2rem; font-weight: 800; color: var(--text); line-height: 1; }
        .stat-icon { position: absolute; right: 16px; top: 50%; transform: translateY(-50%); font-size: 2.5rem; opacity: .08; }

        /* ── Buttons ── */
        .btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 18px; border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif; font-size: .85rem; font-weight: 500;
            border: none; cursor: pointer; text-decoration: none;
            transition: all .2s; white-space: nowrap;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: #fff;
            box-shadow: 0 4px 14px var(--accent-glow);
        }
        .btn-primary:hover { opacity: .9; transform: translateY(-1px); box-shadow: 0 6px 20px var(--accent-glow); }
        .btn-ghost {
            background: transparent; color: var(--text-muted);
            border: 1px solid var(--border);
        }
        .btn-ghost:hover { color: var(--text); background: var(--surface-2); }
        .btn-danger-outline {
            background: transparent; color: var(--danger);
            border: 1px solid rgba(239,68,68,.35);
        }
        .btn-danger-outline:hover { background: rgba(239,68,68,.1); }
        .btn-sm { padding: 6px 12px; font-size: .78rem; }
        .btn-icon { padding: 7px; border-radius: var(--radius-sm); }

        /* ── Table ── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead tr { border-bottom: 1px solid var(--border); }
        th {
            text-align: left; padding: 12px 16px;
            font-size: .72rem; font-weight: 600; letter-spacing: .07em;
            text-transform: uppercase; color: var(--text-muted);
        }
        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background .15s;
        }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--surface-2); }
        td { padding: 14px 16px; font-size: .875rem; color: var(--text); }

        /* ── Badges ── */
        .badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px; border-radius: 20px;
            font-size: .72rem; font-weight: 600; letter-spacing: .03em;
        }
        .badge::before { content:''; width: 6px; height: 6px; border-radius: 50%; }
        .badge-success { background: rgba(16,185,129,.12); color: #34d399; }
        .badge-success::before { background: var(--success); }
        .badge-warning { background: rgba(245,158,11,.12); color: #fbbf24; }
        .badge-warning::before { background: var(--warning); }
        .badge-danger  { background: rgba(239,68,68,.12);  color: #f87171; }
        .badge-danger::before  { background: var(--danger); }

        /* ── Forms ── */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1 / -1; }
        label { font-size: .8rem; font-weight: 500; color: var(--text-muted); }
        .form-control {
            background: var(--bg); border: 1px solid var(--border);
            border-radius: var(--radius-sm); padding: 10px 14px;
            font-family: 'Inter', sans-serif; font-size: .875rem; color: var(--text);
            transition: border-color .2s, box-shadow .2s;
            width: 100%;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }
        .form-control::placeholder { color: var(--text-muted); }
        select.form-control { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%237a7f99' d='M6 8L1 3h10z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; padding-right: 36px; }
        textarea.form-control { resize: vertical; min-height: 100px; }
        .invalid-feedback { font-size: .78rem; color: var(--danger); margin-top: 4px; }
        .is-invalid { border-color: var(--danger) !important; }

        /* ── Alerts ── */
        .alert {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 16px; border-radius: var(--radius-sm);
            margin-bottom: 20px; font-size: .875rem;
            animation: slideIn .3s ease;
        }
        @keyframes slideIn { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }
        .alert-success { background: rgba(16,185,129,.1); border: 1px solid rgba(16,185,129,.3); color: #34d399; }
        .alert-danger  { background: rgba(239,68,68,.1);  border: 1px solid rgba(239,68,68,.3);  color: #f87171; }

        /* ── Search bar ── */
        .search-row { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; margin-bottom: 20px; }
        .search-row .form-control { min-width: 240px; }
        .search-group { position: relative; }
        .search-group .search-icon {
            position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
            color: var(--text-muted); pointer-events: none; font-size: .9rem;
        }
        .search-group .form-control { padding-left: 36px; }

        /* ── Detail rows ── */
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0; }
        .detail-row { padding: 14px 0; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
        .detail-row:last-child { border-bottom: none; }
        .detail-label { font-size: .8rem; color: var(--text-muted); font-weight: 500; }
        .detail-value { font-size: .9rem; color: var(--text); font-weight: 500; }
        .description-box {
            background: var(--bg); border: 1px solid var(--border);
            border-radius: var(--radius-sm); padding: 14px 16px;
            font-size: .875rem; color: var(--text-muted); line-height: 1.7;
        }

        /* ── Pagination ── */
        .pagination-wrap { display: flex; justify-content: flex-end; padding: 16px 24px 0; }
        .pagination { display: flex; gap: 4px; list-style: none; }
        .page-item .page-link {
            display: flex; align-items: center; justify-content: center;
            min-width: 36px; height: 36px; padding: 0 10px;
            border-radius: var(--radius-sm); font-size: .82rem;
            text-decoration: none; color: var(--text-muted);
            border: 1px solid var(--border);
            transition: all .2s;
        }
        .page-item.active .page-link { background: var(--accent); border-color: var(--accent); color: #fff; }
        .page-item .page-link:hover:not(.disabled) { background: var(--surface-2); color: var(--text); }
        .page-item.disabled .page-link { opacity: .4; pointer-events: none; }

        /* ── Empty state ── */
        .empty-state { text-align: center; padding: 64px 32px; }
        .empty-icon { font-size: 4rem; margin-bottom: 16px; opacity: .3; }
        .empty-title { font-size: 1.1rem; font-weight: 600; color: var(--text); margin-bottom: 8px; }
        .empty-desc { font-size: .875rem; color: var(--text-muted); margin-bottom: 24px; }

        /* ── Modal ── */
        .modal-backdrop {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.65);
            z-index: 200; place-items: center;
            backdrop-filter: blur(4px);
        }
        .modal-backdrop.open { display: grid; animation: fadeIn .2s ease; }
        @keyframes fadeIn { from { opacity:0; } to { opacity:1; } }
        .modal {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 28px;
            width: 100%; max-width: 440px;
            animation: scaleIn .2s ease;
        }
        @keyframes scaleIn { from { transform:scale(.95); opacity:0; } to { transform:scale(1); opacity:1; } }
        .modal-title { font-size: 1.1rem; font-weight: 700; margin-bottom: 10px; }
        .modal-text { font-size: .875rem; color: var(--text-muted); margin-bottom: 24px; }
        .modal-actions { display: flex; gap: 10px; justify-content: flex-end; }

        /* ── SKU preview ── */
        .sku-hint { font-size: .72rem; color: var(--accent-2); margin-top: 4px; }

        /* ── Responsive ── */
        @media (max-width: 900px) {
            .sidebar { width: 200px; }
            .main { margin-left: 200px; }
        }
        @media (max-width: 640px) {
            .sidebar { display: none; }
            .main { margin-left: 0; }
            .form-grid { grid-template-columns: 1fr; }
            .page-body { padding: 16px; }
        }
    </style>
    @yield('styles')
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <a href="{{ route('inventory.index') }}" class="sidebar-brand">
        <div class="logo">AI</div>
        <div class="brand-text">
            <strong>AI Inventory</strong>
            <span>Management System</span>
        </div>
    </a>
    <nav class="sidebar-nav">
        <div class="nav-label">Menu</div>
        <a href="{{ route('inventory.index') }}" class="nav-item {{ request()->routeIs('inventory.index') ? 'active' : '' }}" id="nav-dashboard">
            <span class="icon">📦</span> Inventory
        </a>
        <a href="{{ route('inventory.create') }}" class="nav-item {{ request()->routeIs('inventory.create') ? 'active' : '' }}" id="nav-add">
            <span class="icon">➕</span> Add Item
        </a>
    </nav>
    <div class="sidebar-footer">
        &copy; {{ date('Y') }} AI Inventory
    </div>
</aside>

<!-- Main content -->
<div class="main">
    <header class="topbar">
        <div>
            <div class="topbar-title">@yield('topbar-title', 'Inventory')</div>
            <div class="topbar-breadcrumb">@yield('breadcrumb', 'Home / Inventory')</div>
        </div>
        <div class="topbar-right">
            <div class="avatar">A</div>
        </div>
    </header>

    <div class="page-body">
        @if(session('success'))
        <div class="alert alert-success" id="flash-success">
            ✅ {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger">
            ❌ {{ session('error') }}
        </div>
        @endif

        @yield('content')
    </div>
</div>

<!-- Delete confirmation modal (global) -->
<div class="modal-backdrop" id="deleteModal">
    <div class="modal" role="dialog" aria-labelledby="modal-title">
        <div class="modal-title" id="modal-title">🗑️ Delete Item</div>
        <div class="modal-text" id="modal-text">Are you sure you want to delete this item? This action cannot be undone.</div>
        <div class="modal-actions">
            <button class="btn btn-ghost" id="cancelDelete">Cancel</button>
            <form id="deleteForm" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger-outline" id="confirmDelete">Delete</button>
            </form>
        </div>
    </div>
</div>

<script>
    // Auto-dismiss flash messages
    setTimeout(() => {
        const flash = document.getElementById('flash-success');
        if (flash) flash.style.opacity = '0', flash.style.transition = 'opacity .5s', setTimeout(() => flash.remove(), 500);
    }, 4000);

    // Delete modal
    function confirmDelete(id, name, url) {
        document.getElementById('modal-text').textContent = `Are you sure you want to delete "${name}"? This action cannot be undone.`;
        document.getElementById('deleteForm').action = url;
        document.getElementById('deleteModal').classList.add('open');
    }
    document.getElementById('cancelDelete').addEventListener('click', () => {
        document.getElementById('deleteModal').classList.remove('open');
    });
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) this.classList.remove('open');
    });
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
@yield('scripts')
</body>
</html>

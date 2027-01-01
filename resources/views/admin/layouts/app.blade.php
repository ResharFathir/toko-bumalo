<!doctype html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · Bumalo.id Admin</title>
    <link rel="stylesheet" href="{{ asset('dashdark/assets/main.css') }}">
    <style>
        :root { color-scheme: dark; }
        body { min-height: 100vh; color: #eef2ff; background: radial-gradient(ellipse at 80% -10%, rgba(89, 58, 171, .23), transparent 42%), radial-gradient(ellipse at 10% 90%, rgba(0, 194, 255, .09), transparent 35%), #080f25; }
        .admin-main { min-width: 0; }
        .admin-table-wrap { overflow-x: auto; }
        .product-thumb { width: 52px; height: 52px; object-fit: cover; border-radius: 9px; background: #16203f; }
        .admin-input { min-height: 42px; width: 100%; }
        .admin-textarea { min-height: 118px; width: 100%; }
        .stat-card { min-height: 142px; transition: transform .2s ease, border-color .2s ease, background .2s ease; }
        .stat-card:hover { transform: translateY(-3px); border-color: rgba(203, 60, 255, .42); }
        .card { --card-bg: rgba(15, 27, 58, .66); --card-border-color: rgba(169, 187, 236, .16); background: rgba(15, 27, 58, .66); border: 1px solid rgba(169, 187, 236, .16); backdrop-filter: blur(18px) saturate(135%); -webkit-backdrop-filter: blur(18px) saturate(135%); box-shadow: 0 18px 50px rgba(0, 0, 0, .16); }
        .admin-topbar { position: sticky; top: 0; z-index: 20; display: flex; align-items: center; justify-content: space-between; gap: 20px; padding: 18px clamp(22px, 4vw, 64px) !important; background: rgba(8, 15, 37, .72); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); }
        .admin-topbar-left { display: flex; align-items: center; gap: 15px; }
        .admin-topbar-actions { display: flex; flex: 0 0 auto; align-items: center; gap: 14px; }
        .admin-breadcrumb { margin: 0 0 4px; color: #93a2cd; font-size: 12px; }
        .admin-store-link { color: #c4ccef; font-size: 13px; text-decoration: none; }
        .admin-store-link:hover { color: #fff; }
        .admin-dashboard-link { display: inline-flex; align-items: center; gap: 7px; padding: 9px 13px; border: 1px solid rgba(169,187,236,.2); border-radius: 10px; background: rgba(23,36,73,.55); color: #e8edff; font-size: 12px; font-weight: 600; text-decoration: none; white-space: nowrap; transition: background .2s ease, border-color .2s ease; }
        .admin-dashboard-link:hover { border-color: rgba(203,60,255,.4); background: rgba(203,60,255,.14); color: #fff; }
        .sidebar-open-button { width: 42px; height: 42px; flex: 0 0 42px; border: 1px solid rgba(169,187,236,.18); border-radius: 12px; background: rgba(23,36,73,.72); color: #e8edff; font-size: 18px; }
        .sidebar-open-button:hover { background: rgba(203,60,255,.18); border-color: rgba(203,60,255,.4); }
        .admin-topbar h1 { font-size: 1.2rem !important; line-height: 1.35 !important; }
        .admin-content h2 { font-size: clamp(1.4rem, 2vw, 1.8rem) !important; line-height: 1.25 !important; }
        .admin-content h3 { font-size: 1rem !important; line-height: 1.4 !important; }
        .notice { border: 1px solid rgba(169, 187, 236, .2); background: rgba(15, 27, 58, .72); border-radius: 12px; padding: 12px 16px; backdrop-filter: blur(14px); }
        .sidebar-close { display: grid; width: 36px; height: 36px; place-items: center; border: 1px solid rgba(169,187,236,.2); border-radius: 10px; background: rgba(255,255,255,.05); color: #d9e1fa; font-size: 20px; }
        .admin-content { max-width: 1680px; margin: 0 auto; padding: 38px clamp(22px, 4vw, 64px) 64px !important; }
        .admin-content .form-card { max-width: 1040px; }
        .admin-page-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 22px; margin-bottom: 28px; }
        .admin-page-head h2 { margin: 0 0 7px !important; }
        .admin-page-head p { margin: 0; color: #aeb9e1; font-size: 14px; }
        .stat-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; }
        .stat-card { padding: 24px; }
        .stat-label { margin: 0 0 20px; color: #aeb9e1; font-size: 13px; }
        .stat-value { margin: 0; color: #f6f7ff; font-size: 30px; font-weight: 650; line-height: 1.1; }
        .stat-meta { margin: 10px 0 0; color: #94a3c8; font-size: 12px; }
        .stat-positive { color: #3bd993; }
        .stat-warning { color: #ffc14b; }
        .admin-section { margin-top: 28px; overflow: hidden; }
        .admin-section-head { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 22px 26px; border-bottom: 1px solid rgba(169,187,236,.14); }
        .admin-section-head h3 { margin: 0 0 5px !important; }
        .admin-section-head p { margin: 0; color: #aeb9e1; font-size: 13px; }
        .admin-filter-card { margin-bottom: 24px; padding: 22px; }
        .filter-grid { display: grid; grid-template-columns: minmax(240px, 1.45fr) minmax(180px, 1fr) minmax(180px, 1fr) auto; align-items: end; gap: 16px; }
        .filter-field, .product-field { display: flex; flex-direction: column; gap: 9px; color: #c5cfee; font-size: 13px; line-height: 1.45; }
        .filter-actions { display: flex; gap: 10px; }
        .admin-table-wrap { padding: 8px 24px; }
        .admin-table { width: 100%; min-width: 760px; border-collapse: collapse; text-align: left; }
        .admin-table th { padding: 16px 12px; color: #e6ebff; font-size: 12px; font-weight: 600; white-space: nowrap; }
        .admin-table td { padding: 15px 12px; border-top: 1px solid rgba(169,187,236,.12); color: #b8c3e8; font-size: 13px; vertical-align: middle; }
        .admin-table tbody tr:hover { background: rgba(255,255,255,.025); }
        .product-primary { display: flex; min-width: 220px; align-items: center; gap: 13px; }
        .product-primary p { margin: 0 0 4px; }
        .product-actions { display: flex; justify-content: flex-end; gap: 8px; }
        .product-actions form { margin: 0; }
        .table-summary { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 19px 26px; border-bottom: 1px solid rgba(169,187,236,.14); }
        .table-summary h3, .table-summary p { margin: 0; }
        .empty-state { padding: 54px 20px !important; text-align: center; }
        .product-form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px 26px; padding: 30px; }
        .product-field { gap: 10px; font-size: 14px; }
        .field-help { color: #94a3c8; font-size: 12px; line-height: 1.45; }
        .product-field .admin-input, .product-field .admin-textarea { box-sizing: border-box; width: 100%; min-height: 48px; padding: 11px 14px !important; color: #f2f5ff !important; font: inherit; font-size: 14px; line-height: 1.4; }
        .product-field .admin-textarea { min-height: 130px; resize: vertical; }
        .product-field input[type=file] { padding: 7px !important; }
        .product-field input[type=file]::file-selector-button { margin-right: 12px; padding: 8px 12px; border: 0; border-radius: 7px; background: rgba(203,60,255,.16); color: #f3d7ff; cursor: pointer; }
        .field-wide { grid-column: 1 / -1; }
        .product-visible span { display: inline-flex; align-items: center; gap: 10px; }
        .product-form-footer { display: flex; justify-content: flex-end; gap: 12px; padding: 20px 30px; border-top: 1px solid rgba(169,187,236,.14); background: rgba(7,14,34,.22); }
        .form-page-head { margin-bottom: 26px; }
        .form-page-head h2 { margin: 14px 0 7px !important; }
        .form-page-head p { margin: 0; color: #aeb9e1; font-size: 14px; }
        .admin-content nav[role=navigation] { margin: 18px 0; }
        .admin-content nav[role=navigation] a, .admin-content nav[role=navigation] span { border-radius: 8px; }
        .admin-pagination { display: flex; justify-content: center; padding: 0 22px 18px; }
        .admin-pagination nav { margin: 0 !important; }
        .admin-content ul.pagination { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 6px; margin: 0; padding: 18px 0 0; list-style: none; }
        .admin-content .pagination .page-item { margin: 0; }
        .admin-content .pagination .page-link { display: inline-flex; min-width: 38px; min-height: 38px; align-items: center; justify-content: center; padding: 0 11px; border: 1px solid rgba(169,187,236,.2); border-radius: 9px; background: rgba(15,27,58,.66); color: #c5cfee; font-size: 13px; font-weight: 600; line-height: 1; text-decoration: none; transition: background .18s ease, border-color .18s ease, color .18s ease; }
        .admin-content .pagination .page-link:hover { border-color: rgba(203,60,255,.55); background: rgba(203,60,255,.14); color: #fff; }
        .admin-content .pagination .page-item.active .page-link { border-color: #cb3cff; background: linear-gradient(135deg, rgba(203,60,255,.3), rgba(91,74,255,.25)); color: #fff; box-shadow: 0 6px 18px rgba(139,72,255,.2); }
        .admin-content .pagination .page-item.disabled .page-link { background: rgba(9,18,43,.35); color: #7180a9; cursor: not-allowed; }
        .admin-input, .admin-textarea { border-color: rgba(169,187,236,.22) !important; background: rgba(9,18,43,.68) !important; border-radius: 10px !important; }
        .admin-input:focus, .admin-textarea:focus { border-color: #cb3cff !important; box-shadow: 0 0 0 3px rgba(203,60,255,.12) !important; }
        .table thead th { color: #edf1ff; }
        .table tbody tr { transition: background .18s ease; }
        .table tbody tr:hover { background: rgba(255,255,255,.025); }
        .size-stock-list { display: grid; gap: 12px; }
        .size-stock-row { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) auto; align-items: end; gap: 12px; padding: 14px; border: 1px solid rgba(169,187,236,.14); border-radius: 12px; background: rgba(7,14,34,.2); }
        .size-stock-row .product-field { min-width: 0; }
        .size-stock-remove { min-height: 44px; }
        .size-stock-add { align-self: flex-start; }
        @media (max-width: 1050px) { .filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .filter-search, .filter-actions { grid-column: 1 / -1; } .stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 680px) { .admin-content { padding: 26px 16px 44px !important; } .admin-topbar { padding: 14px 16px !important; } .admin-page-head { align-items: flex-start; flex-direction: column; } .stat-grid { grid-template-columns: 1fr; gap: 12px; } .stat-card { min-height: auto; padding: 20px; } .filter-grid, .product-form-grid { grid-template-columns: 1fr; gap: 18px; } .filter-search, .field-wide { grid-column: auto; } .size-stock-row { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 10px; } .size-stock-remove { grid-column: 1 / -1; justify-self: end; } .admin-filter-card { padding: 16px; } .product-form-grid { padding: 22px 18px; } .product-form-footer { padding: 16px 18px; } .admin-section-head, .table-summary { align-items: flex-start; padding: 18px; } .admin-table-wrap { padding: 4px 12px; } .admin-store-link { font-size: 12px; } .admin-pagination { padding: 0 12px 14px; } .admin-content ul.pagination { gap: 4px; padding-top: 14px; } .admin-content .pagination .page-link { min-width: 34px; min-height: 34px; padding: 0 8px; font-size: 12px; } }
        @media (max-width: 680px) { .admin-topbar { gap: 10px; } .admin-topbar-left { gap: 10px; min-width: 0; } .admin-topbar-actions { gap: 8px; } .admin-dashboard-link { padding: 7px 9px; font-size: 11px; } .admin-store-link { font-size: 11px; } }
    </style>
<link rel="stylesheet" href="{{ asset('assets/css/studio.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin-workspace.css') }}">
</head>
<body class="bg-default text-default {{ request()->routeIs('admin.dashboard') ? 'overview' : '' }}">
    <div class="min-h-dvh">
        <dialog class="admin-sidebar" id="admin-sidebar" aria-label="Navigasi admin">
            <div class="flex h-full flex-col overflow-x-hidden overflow-y-auto px-7 pt-9 pb-8">
                <div class="nav-title">
                    <a href="{{ route('admin.dashboard') }}" aria-label="Bumalo.id">Bumalo<span>.id</span></a>
                    <button type="button" class="sidebar-close" data-sidebar-close autofocus aria-label="Tutup navigasi">×</button>
                </div>
                <form class="nav-search" role="search" action="{{ route('admin.products.index') }}">
                    <i class="fa fa-search" aria-hidden="true"></i>
                    <input type="search" name="q" placeholder="Cari produk" aria-label="Cari produk">
                </form>
                @include('admin.navigation')
                <div class="nav-account">
                    <div class="nav-person">
                        <span class="grid size-9 place-items-center rounded-full bg-highlight text-sm font-semibold text-primary">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="min-w-0 grow"><span class="block truncate text-sm font-medium">{{ auth()->user()->name }}</span><span class="block text-xs text-subtle">Administrator</span></span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-4">
                        @csrf
                        <button class="btn btn-subtle-neutral w-full" type="submit">Keluar</button>
                    </form>
                </div>
                <div class="mt-auto pt-10 text-xs leading-relaxed text-subtle">© {{ date('Y') }} Bumalo.id<br>Dashboard UI: Dashdark X</div>
            </div>
        </dialog>

        <main class="admin-main min-h-dvh">
            <header class="admin-topbar border-b border-subtle">
                <div class="admin-topbar-left">
                    <button class="sidebar-open-button" type="button" data-sidebar-open aria-haspopup="dialog" aria-controls="admin-sidebar" aria-expanded="false" aria-label="Buka navigasi">☰</button>
                    <div><p class="admin-breadcrumb">Bumalo.id &nbsp; / &nbsp; Admin</p><h1 class="mb-0 font-semibold">@yield('heading', 'Dashboard')</h1></div>
                </div>
                <div class="admin-topbar-actions">
                    @if (! request()->routeIs('admin.dashboard'))
                        <a href="{{ route('admin.dashboard') }}" class="admin-dashboard-link" aria-label="Dashboard"><span aria-hidden="true">&larr;</span><span class="top-link-text">Dashboard</span></a>
                    @endif
                    <a href="{{ route('home') }}" class="admin-store-link" aria-label="Lihat toko"><span class="top-link-text">Lihat toko &nbsp;</span><i class="fa fa-external-link" aria-hidden="true"></i></a>
                </div>
            </header>
            <div class="admin-content px-6 py-8 lg:px-10">
                @if (session('status'))
                    <div class="notice mb-6 text-sm text-success">{{ session('status') }}</div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
    <script src="{{ asset('dashdark/assets/main.js') }}"></script>
    <script>
        (() => {
            const sidebar = document.getElementById('admin-sidebar');
            const openButton = document.querySelector('[data-sidebar-open]');
            const closeButton = sidebar.querySelector('[data-sidebar-close]');

            openButton.addEventListener('click', () => {
                sidebar.showModal();
                openButton.setAttribute('aria-expanded', 'true');
            });
            closeButton.addEventListener('click', () => sidebar.close());
            sidebar.addEventListener('click', event => {
                if (event.target === sidebar) sidebar.close();
            });
            sidebar.addEventListener('close', () => {
                if (sidebar.open) return;
                openButton.setAttribute('aria-expanded', 'false');
                openButton.focus({preventScroll:true});
            });
        })();
    </script>
</body>
</html>

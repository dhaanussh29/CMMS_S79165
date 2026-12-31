<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Shipyard CMMS' }} | Training Vessel Seri Ilmu</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #1a3c6e;
            --navy-dark: #0f2f40;
            --navy-light: #1e3a5f;
            --teal: #2a7f8f;
            --teal-light: #3a9fa8;
            --gold: #c9a84c;
            --gold-subtle: #e8c56d;
            --light: #f0f4f7;
            --gray: #8892a4;
            --gray-light: #e4e8ec;
            --success: #2a7f8f;
            --warning: #c9a84c;
            --danger: #e76f51;
            --info: #17a2b8;
            --text-dark: #1a3c6e;
            --text-muted: #667085;
            --border: #d0d8e0;
            --shadow-sm: 0 0.125rem 0.25rem rgba(0,0,0,0.05);
            --shadow: 0 1rem 3rem rgba(0,0,0,0.125);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--light);
            color: var(--text-dark);
            margin: 0;
            overflow-x: hidden;
        }

        /* ===== TOP NAVIGATION ===== */
        .top-nav {
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: var(--navy);
            font-weight: 700;
            font-size: 1.25rem;
        }

        .nav-brand i {
            color: var(--accent);
        }

        .page-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-dark);
            margin: 0;
        }

        .nav-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }

        .user-name {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-dark);
            white-space: nowrap;
        }

        .user-role {
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            background: var(--navy);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            background: var(--navy);
            color: #ffffff;
            position: fixed;
            top: 64px;
            bottom: 0;
            left: 0;
            width: 260px;
            z-index: 1025;
            transition: transform 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar-closed {
            transform: translateX(-100%);
        }

        .sidebar-brand {
            height: 60px;
            background: var(--navy-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            color: #fff;
            text-decoration: none;
            font-size: 1.125rem;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-brand i {
            color: var(--accent);
        }

        .sidebar-nav {
            flex: 1;
            padding: 1.25rem 0;
            overflow-y: auto;
        }

        .sidebar-section {
            margin-bottom: 1.5rem;
        }

        .sidebar-section-title {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.5);
            padding: 0 1.5rem;
            margin-bottom: 0.75rem;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.5rem;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }

        .sidebar-nav a:hover {
            background: rgba(255,255,255,0.05);
            color: #fff;
        }

        .sidebar-nav a.active {
            background: var(--accent);
            color: #fff;
            border-left-color: #fff;
        }

        .sidebar-nav a i {
            width: 20px;
            text-align: center;
        }

        .sidebar-divider {
            height: 1px;
            background: rgba(255,255,255,0.1);
            margin: 0 1.5rem;
        }

        .sidebar-footer {
            padding: 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-footer .btn-logout {
            width: 100%;
            padding: 0.75rem;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.2);
            color: #fff;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.2s ease;
        }

        .sidebar-footer .btn-logout:hover {
            background: rgba(255,255,255,0.1);
            border-color: rgba(255,255,255,0.3);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 260px;
            margin-top: 64px;
            padding: 2rem;
            transition: margin-left 0.3s ease;
            min-height: 100vh;
        }

        .sidebar.collapsed ~ .main-content {
            margin-left: 80px;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                padding: 1.5rem;
            }
        }

        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--navy);
            font-size: 1.25rem;
            cursor: pointer;
            margin-right: 1rem;
        }

        @media (max-width: 991.98px) {
            .sidebar-toggle {
                display: block;
            }
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0 0 0.5rem 0;
        }

        .page-header .subtitle {
            color: var(--text-muted);
            font-size: 0.875rem;
            margin: 0;
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 0.5rem 0 0 0;
            font-size: 0.875rem;
        }

        .breadcrumb-item {
            color: var(--text-muted);
        }

        .breadcrumb-item.active {
            color: var(--navy);
            font-weight: 600;
        }

        .breadcrumb-item a {
            color: var(--navy-light);
            text-decoration: none;
        }

        .breadcrumb-item a:hover {
            color: var(--accent);
        }

        /* ===== CARDS ===== */
        .card {
            border: 1px solid var(--border);
            border-radius: 8px;
            box-shadow: var(--shadow-sm);
            transition: box-shadow 0.2s ease;
            margin-bottom: 1.5rem;
        }

        .card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.05);
        }

        .card-header {
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            border-radius: 8px 8px 0 0 !important;
            padding: 1rem 1.25rem;
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--text-dark);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-body {
            padding: 1.25rem;
        }

        .stat-card {
            height: 100%;
        }

        .stat-card .card-body {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem;
        }

        .stat-info h3 {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
            color: var(--text-dark);
        }

        .stat-info p {
            font-size: 0.875rem;
            color: var(--text-muted);
            margin: 0.25rem 0 0 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* ===== TABLES ===== */
        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: var(--light);
            border-bottom: 2px solid var(--border);
            padding: 0.875rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
        }

        .table tbody td {
            padding: 1rem 0.875rem;
            border-bottom: 1px solid var(--border);
            font-size: 0.875rem;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: rgba(26, 60, 110, 0.02);
        }

        .table-responsive {
            border-radius: 8px;
            border: 1px solid var(--border);
        }

        /* ===== BADGES ===== */
        .badge {
            font-weight: 600;
            font-size: 0.75rem;
            padding: 0.4em 0.75em;
            border-radius: 6px;
        }

        .badge-bg-primary { background: var(--navy); color: #fff; }
        .badge-bg-success { background: var(--success); color: #fff; }
        .badge-bg-warning { background: var(--warning); color: #212529; }
        .badge-bg-danger { background: var(--danger); color: #fff; }
        .badge-bg-info { background: var(--info); color: #fff; }
        .badge-bg-secondary { background: var(--gray); color: #fff; }

        /* ===== FORMS ===== */
        .form-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 0.625rem 0.875rem;
            font-size: 0.875rem;
        }

        .form-control:focus {
            border-color: var(--navy);
            box-shadow: 0 0 0 0.2rem rgba(26, 60, 110, 0.1);
        }

        .form-select {
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 0.625rem 0.875rem;
            font-size: 0.875rem;
        }

        .required::after {
            content: " *";
            color: var(--danger);
        }

        /* ===== BUTTONS ===== */
        .btn {
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0.625rem 1.25rem;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background: var(--navy);
            border-color: var(--navy);
        }

        .btn-primary:hover {
            background: var(--navy-dark);
            border-color: var(--navy-dark);
        }

        .btn-success {
            background: var(--success);
            border-color: var(--success);
        }

        .btn-warning {
            background: var(--warning);
            border-color: var(--warning);
            color: #212529;
        }

        .btn-danger {
            background: var(--danger);
            border-color: var(--danger);
        }

        .btn-outline-secondary {
            border-color: var(--border);
            color: var(--text-dark);
        }

        .btn-outline-secondary:hover {
            background: var(--light);
        }

        .btn-sm {
            padding: 0.5rem 0.875rem;
            font-size: 0.75rem;
        }

        /* ===== ALERTS ===== */
        .alert {
            border: none;
            border-radius: 6px;
            padding: 1rem 1.25rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
        }

        .alert-warning {
            background: #fff3cd;
            color: #856404;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        /* ===== OVERLAY ===== */
        .sidebar-overlay {
            position: fixed;
            top: 64px;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.3);
            z-index: 1020;
            display: none;
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* ===== MOBILE ===== */
        @media (max-width: 767.98px) {
            .main-content {
                padding: 1rem;
            }
            .page-header {
                margin-bottom: 1.5rem;
            }
            .table-responsive {
                border: none;
            }
            .table-responsive .table {
                font-size: 0.75rem;
            }
            .table-responsive .table th,
            .table-responsive .table td {
                padding: 0.5rem 0.375rem;
                white-space: nowrap;
            }
        }
    </style>
</head>
<body>

    <!-- Mobile Sidebar Toggle -->
    <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle navigation">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Top Navigation -->
    <nav class="top-nav">
        <div class="nav-brand">
            <i class="fa fa-ship"></i>
            <span>Shipyard CMMS</span>
        </div>
        <h1 class="page-title">{{ $pageTitle ?? 'Dashboard' }}</h1>
        <div class="nav-user">
            <div class="user-info">
                <span class="user-name">{{ auth()->user()->name ?? 'User' }}</span>
                <span class="user-role">{{ ucfirst(auth()->user()->role ?? '') }}</span>
            </div>
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
            </div>
        </div>
    </nav>

    <!-- Sidebar Overlay (Mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fa fa-ship"></i> Shipyard CMMS
        </a>

        <nav class="sidebar-nav">
            <div class="sidebar-section">
                <div class="sidebar-section-title">Navigation</div>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa fa-tachometer-alt"></i> Dashboard
                </a>
            </div>

            @if(auth()->user()->isChiefEngineer())
            <div class="sidebar-section">
                <div class="sidebar-section-title">Fleet Management</div>
                <a href="{{ route('vessels.index') }}" class="{{ request()->routeIs('vessels.*') ? 'active' : '' }}">
                    <i class="fa fa-ship"></i> Vessels
                </a>
                <a href="{{ route('assets.index') }}" class="{{ request()->routeIs('assets.*') ? 'active' : '' }}">
                    <i class="fa fa-box"></i> Assets
                </a>
                <a href="{{ route('maintenance-plans.index') }}" class="{{ request()->routeIs('maintenance-plans.*') ? 'active' : '' }}">
                    <i class="fa fa-calendar-check"></i> Maintenance Plans
                </a>
                <a href="{{ route('work-orders.index') }}" class="{{ request()->routeIs('work-orders.*') ? 'active' : '' }}">
                    <i class="fa fa-clipboard-list"></i> Work Orders
                </a>
                <a href="{{ route('spare-parts.index') }}" class="{{ request()->routeIs('spare-parts.*') ? 'active' : '' }}">
                    <i class="fa fa-cogs"></i> Spare Parts
                </a>
                <a href="{{ route('meter-readings.index') }}" class="{{ request()->routeIs('meter-readings.*') ? 'active' : '' }}">
                    <i class="fa fa-gauge"></i> Meter Readings
                </a>
            </div>
            @endif

            @if(auth()->user()->isTechnician())
            <div class="sidebar-section">
                <div class="sidebar-section-title">Operations</div>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa fa-user-tools"></i> Technician Dashboard
                </a>
                <a href="{{ route('work-orders.index') }}" class="{{ request()->routeIs('work-orders.index') || request()->routeIs('work-orders.show') || request()->routeIs('work-orders.create') || request()->routeIs('work-orders.edit') ? 'active' : '' }}">
                    <i class="fa fa-clipboard-list"></i> My Work Orders
                </a>
                <a href="{{ route('spare-parts.index') }}" class="{{ request()->routeIs('spare-parts.*') ? 'active' : '' }}">
                    <i class="fa fa-cogs"></i> Spare Parts
                </a>
            </div>
            @endif

            @if(auth()->user()->isViewer())
            <div class="sidebar-section">
                <div class="sidebar-section-title">Reports</div>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa fa-eye"></i> Viewer Dashboard
                </a>
                <a href="{{ route('vessels.index') }}" class="{{ request()->routeIs('vessels.*') ? 'active' : '' }}">
                    <i class="fa fa-ship"></i> Vessels
                </a>
                <a href="{{ route('assets.index') }}" class="{{ request()->routeIs('assets.*') ? 'active' : '' }}">
                    <i class="fa fa-box"></i> Assets
                </a>
                <a href="{{ route('maintenance-plans.index') }}" class="{{ request()->routeIs('maintenance-plans.*') ? 'active' : '' }}">
                    <i class="fa fa-calendar-check"></i> Maintenance Plans
                </a>
                <a href="{{ route('spare-parts.index') }}" class="{{ request()->routeIs('spare-parts.*') ? 'active' : '' }}">
                    <i class="fa fa-cogs"></i> Spare Parts
                </a>
            </div>
            @endif

            <div class="sidebar-divider"></div>
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fa fa-sign-out"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <div class="page-header">
            <h1>{{ $pageHeading ?? $pageTitle ?? 'Dashboard' }}</h1>
            <p class="subtitle">{{ $pageSubtitle ?? '' }}</p>
            <nav>
                <ol class="breadcrumb">
                    {{ $breadcrumbs ?? '' }}
                </ol>
            </nav>
        </div>

        @yield('content')
    </main>

    <script>
        // Sidebar toggle for mobile
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebarOverlay = document.getElementById('sidebarOverlay');

            function toggleSidebar() {
                sidebar.classList.toggle('open');
                sidebarOverlay.classList.toggle('active');
            }

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', toggleSidebar);
            }

            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', toggleSidebar);
            }

            // Close sidebar on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebar.classList.contains('open')) {
                    toggleSidebar();
                }
            });
        });
    </script>
</body>
</html>

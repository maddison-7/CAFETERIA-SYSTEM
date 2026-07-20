<!DOCTYPE html>
<html data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cafeteria Management System</title>
    <script>
        (function () {
            var theme = localStorage.getItem('cafeteria-theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', theme);
        })();
    </script>
    <link rel="preconnect" href="https://images.unsplash.com">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    {{-- Only the JS entry (Alpine.js) is loaded here — resources/css/app.css is Tailwind's base/reset and
         would collide with this layout's Bootstrap 5 styling, so it's intentionally excluded. --}}
    @vite(['resources/js/app.js'])
    <style>
        :root {
            --cafe-ink: #172026;
            --cafe-muted: #6b7280;
            --cafe-cream: #fff8ed;
            --cafe-mint: #0f766e;
            --cafe-tomato: #ef4444;
            --cafe-gold: #f59e0b;
            --cafe-line: rgba(23, 32, 38, 0.1);
        }
        * {
            letter-spacing: 0;
        }
        body {
            background:
                linear-gradient(120deg, rgba(255,248,237,0.92), rgba(237,252,249,0.94)),
                url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1800&q=80') center/cover fixed;
            color: var(--cafe-ink);
            min-height: 100vh;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        .sidebar {
            background:
                linear-gradient(180deg, rgba(23,32,38,0.96) 0%, rgba(15,118,110,0.92) 100%),
                url('https://images.unsplash.com/photo-1543353071-10c8ba85a904?auto=format&fit=crop&w=900&q=80') center/cover;
            color: #fff;
            min-height: 100vh;
            position: sticky;
            top: 0;
            box-shadow: 20px 0 60px rgba(15, 23, 42, 0.18);
        }
        .sidebar a {
            color: rgba(255,255,255,0.9);
        }
        .sidebar a.active, .sidebar a:hover {
            color: #fff;
            background: rgba(255,255,255,0.16);
            border-radius: 0.7rem;
            transform: translateX(4px);
        }
        .sidebar h4 {
            font-weight: 700;
        }
        .brand-mark {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            display: inline-grid;
            place-items: center;
            background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
            box-shadow: 0 18px 38px rgba(239, 68, 68, 0.28);
        }
        .sidebar .nav-link {
            transition: all .2s ease;
            font-weight: 600;
        }
        .sidebar-note {
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.1);
            border-radius: 1rem;
            padding: 1rem;
            margin-top: auto;
        }
        .content-header {
            margin-bottom: 1.5rem;
        }
        .content-header h1,
        .content-header h2 {
            font-weight: 800;
            color: var(--cafe-ink);
        }
        .content-card {
            border: 1px solid rgba(255,255,255,0.72);
            border-radius: 0.8rem;
            background: rgba(255,255,255,0.94);
            box-shadow: 0 22px 60px rgba(23, 32, 38, 0.1);
            backdrop-filter: blur(14px);
        }
        .content-card .card-body {
            padding: 1.5rem;
        }
        .analytics-card {
            border: 1px solid rgba(255,255,255,0.72);
            border-radius: 0.8rem;
            overflow: hidden;
            box-shadow: 0 28px 72px rgba(23, 32, 38, 0.12);
        }
        .btn-gradient {
            background: linear-gradient(135deg, var(--cafe-tomato) 0%, var(--cafe-gold) 100%);
            color: #fff;
            border: none;
            font-weight: 700;
            border-radius: 0.7rem;
        }
        .btn-gradient:hover {
            color: #fff;
            filter: brightness(0.96);
            transform: translateY(-1px);
        }
        .btn-outline-gradient {
            border: 1px solid rgba(255,255,255,0.55);
            color: #fff;
        }
        .topbar {
            background: rgba(255,255,255,0.88);
            border-bottom: 1px solid rgba(23,32,38,0.08);
            backdrop-filter: blur(16px);
        }
        .avatar-chip {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: inline-grid;
            place-items: center;
            color: #fff;
            background: linear-gradient(135deg, var(--cafe-mint), #14b8a6);
            font-weight: 800;
        }
        .table {
            --bs-table-bg: transparent;
            margin-bottom: 0;
        }
        .table thead th {
            background: #172026;
            color: #fff;
            border: 0;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
        }
        .table tbody td {
            border-color: var(--cafe-line);
            padding: 1rem .75rem;
        }
        .table tbody tr:hover {
            background: rgba(15,118,110,0.07);
        }
        .form-control {
            border-radius: 0.7rem;
            border-color: rgba(23,32,38,0.14);
            padding: .8rem 1rem;
        }
        .form-label {
            font-weight: 700;
            color: var(--cafe-ink);
        }
        .empty-state {
            border: 1px dashed rgba(15,118,110,0.35);
            border-radius: .8rem;
            background: rgba(237,252,249,0.65);
            padding: 2rem;
            text-align: center;
        }
        .stat-photo {
            min-height: 170px;
            background-size: cover;
            background-position: center;
            border-radius: .8rem .8rem 0 0;
            position: relative;
            overflow: hidden;
        }
        .stat-photo:after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent, rgba(23,32,38,0.52));
        }
        @media (max-width: 991.98px) {
            .d-flex:has(> .sidebar) {
                flex-direction: column;
            }
            .sidebar {
                min-height: auto;
                width: 100% !important;
                position: relative;
            }
            .sidebar .nav {
                flex-direction: row !important;
                overflow-x: auto;
                padding-bottom: .5rem;
            }
            .sidebar-note {
                display: none;
            }
        }

        [data-bs-theme="dark"] body {
            background:
                linear-gradient(120deg, rgba(15,20,24,0.94), rgba(10,25,23,0.96)),
                url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1800&q=80') center/cover fixed;
            color: #e5e7eb;
        }
        [data-bs-theme="dark"] .content-card,
        [data-bs-theme="dark"] .analytics-card {
            background: rgba(23,32,38,0.92);
            border-color: rgba(255,255,255,0.08);
            color: #e5e7eb;
        }
        [data-bs-theme="dark"] .content-header h1,
        [data-bs-theme="dark"] .content-header h2,
        [data-bs-theme="dark"] .fw-bold {
            color: #f3f4f6;
        }
        [data-bs-theme="dark"] .topbar {
            background: rgba(23,32,38,0.9);
            border-bottom-color: rgba(255,255,255,0.08);
        }
        [data-bs-theme="dark"] .table thead th {
            background: #0b1114;
        }
        [data-bs-theme="dark"] .table tbody td {
            border-color: rgba(255,255,255,0.08);
            color: #e5e7eb;
        }
        [data-bs-theme="dark"] .form-control {
            background: rgba(255,255,255,0.06);
            border-color: rgba(255,255,255,0.14);
            color: #e5e7eb;
        }
        [data-bs-theme="dark"] .form-control::placeholder {
            color: rgba(229,231,235,0.5);
        }
        [data-bs-theme="dark"] .empty-state {
            background: rgba(15,118,110,0.12);
        }
        [data-bs-theme="dark"] .border {
            border-color: rgba(255,255,255,0.12) !important;
        }
        [data-bs-theme="dark"] .bg-white {
            background: rgba(255,255,255,0.06) !important;
            color: #e5e7eb;
        }
        [data-bs-theme="dark"] .theme-toggle {
            color: #e5e7eb;
            border-color: rgba(255,255,255,0.2);
        }

        [data-reveal], .content-card, .analytics-card {
            opacity: 0;
            transform: translateY(16px);
            transition: opacity .5s ease, transform .5s ease;
        }
        [data-reveal].is-visible, .content-card.is-visible, .analytics-card.is-visible {
            opacity: 1;
            transform: none;
        }
        @media (prefers-reduced-motion: reduce) {
            [data-reveal], .content-card, .analytics-card {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }
    </style>
</head>

<body>

<script>
    window.CafeteriaMIS = {
        tenantId: {{ Auth::user()?->tenant_id ?? 'null' }},
        canViewStock: {{ Auth::user() && Auth::user()->can('inventory.view') ? 'true' : 'false' }},
    };
</script>

<div id="toast-container" class="position-fixed top-0 end-0 p-3" style="z-index:1080;"></div>

<div class="d-flex">

    <!-- Sidebar -->

    <div class="sidebar p-4 d-flex flex-column" style="width:280px;">

        <div class="text-center mb-4">
            <div class="brand-mark mb-3">
                <i class="bi bi-cup-hot fs-2"></i>
            </div>
            <h4 class="mb-1">Cafeteria MIS</h4>
            <p class="text-white-50 small mb-0">Fresh orders, stock, and sales</p>
        </div>

        <hr class="border-white-25">

        <ul class="nav flex-column gap-2">

            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-white {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> {{ Auth::user()?->isCustomer() ? 'My Menu' : 'Dashboard' }}
                </a>
            </li>
            @can('foods.view')
            <li class="nav-item">
                <a href="{{ route('foods.index') }}" class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-white {{ request()->routeIs('foods.*') ? 'active' : '' }}">
                    <i class="bi bi-cup-hot"></i> Food Items
                </a>
            </li>
            @endcan
            @can('orders.view')
            <li class="nav-item">
                <a href="{{ route('orders.index') }}" class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-white {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                    <i class="bi bi-cart"></i> Orders
                </a>
            </li>
            @endcan
            @can('payments.view')
            <li class="nav-item">
                <a href="{{ route('payments.index') }}" class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-white {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card"></i> Payments
                </a>
            </li>
            @endcan
            @can('inventory.view')
            <li class="nav-item">
                <a href="{{ route('inventory.index') }}" class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-white {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                    <i class="bi bi-box"></i> Inventory
                </a>
            </li>
            @endcan
            @can('reports.view')
            <li class="nav-item">
                <a href="{{ route('reports.sales') }}" class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-white {{ request()->routeIs('reports.sales') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart"></i> Sales Report
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('reports.demand-prediction') }}" class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-white {{ request()->routeIs('reports.demand-prediction') ? 'active' : '' }}">
                    <i class="bi bi-graph-up"></i> Demand Prediction
                </a>
            </li>
            @endcan
            @can('coupons.manage')
            <li class="nav-item">
                <a href="{{ route('coupons.index') }}" class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-white {{ request()->routeIs('coupons.*') ? 'active' : '' }}">
                    <i class="bi bi-ticket-perforated"></i> Coupons
                </a>
            </li>
            @endcan
            @can('meal_plans.manage')
            <li class="nav-item">
                <a href="{{ route('meal-plans.index') }}" class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-white {{ request()->routeIs('meal-plans.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-week"></i> Meal Plans
                </a>
            </li>
            @endcan
            @can('users.manage')
            <li class="nav-item">
                <a href="{{ route('users.index') }}" class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-white {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Users
                </a>
            </li>
            @endcan
            @can('platform.manage')
            <li class="nav-item">
                <a href="{{ route('billing.index') }}" class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-white {{ request()->routeIs('billing.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-stack"></i> Platform Billing
                </a>
            </li>
            @endcan

        </ul>

        <div class="sidebar-note">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-stars text-warning"></i>
                <strong>Today's Focus</strong>
            </div>
            <p class="small text-white-50 mb-0">
                {{ Auth::user()?->isCustomer() ? 'Order available meals and follow your cafeteria requests.' : 'Keep popular meals stocked and track every order from one clean workspace.' }}
            </p>
        </div>

    </div>

    <!-- Content -->

    <div class="flex-grow-1">

        <nav class="navbar navbar-light topbar px-4">

            <div class="d-flex align-items-center w-100">
                <div>
                    <span class="me-2 text-muted">Welcome,</span>
                    <strong>{{ Auth::user()->name ?? 'Guest' }}</strong>
                </div>

                <div class="ms-auto d-flex align-items-center gap-3">
                    <button type="button" id="themeToggle" class="btn btn-outline-dark btn-sm rounded-circle theme-toggle" style="width:34px;height:34px;" title="Toggle dark mode">
                        <i class="bi bi-moon-stars"></i>
                    </button>
                    <span class="avatar-chip">{{ strtoupper(substr(Auth::user()->name ?? 'G', 0, 1)) }}</span>
                    <a href="{{ route('profile.edit') ?? '#' }}" class="text-decoration-none text-muted d-none d-md-inline">Profile</a>

                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-dark btn-sm rounded-pill px-3">Logout</button>
                    </form>
                </div>
            </div>

        </nav>

        <div class="container-fluid p-4">

            @yield('content')

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>

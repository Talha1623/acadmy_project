<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Fixit POS' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #f3f4f6;
            --sidebar: #003778;
            --sidebar-muted: #93c5fd;
            --sidebar-active: #bebe42;
            --theme-primary: #003778;
            --theme-accent: #bebe42;
            --card: #ffffff;
            --border: #e5e7eb;
            --text: #111827;
            --muted: #6b7280;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--bg);
            color: var(--text);
        }
        .app {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 260px 1fr;
        }
        .mobile-topbar {
            display: none;
            margin-bottom: 12px;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .mobile-menu-btn {
            border: 0;
            border-radius: 10px;
            background: transparent;
            padding: 6px;
            width: 52px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .mobile-menu-icon {
            width: 100%;
            display: grid;
            gap: 7px;
        }
        .mobile-menu-icon span {
            display: block;
            height: 6px;
            width: 100%;
            border-radius: 999px;
            background: #79c39a;
        }
        .mobile-backdrop {
            display: none;
        }
        .sidebar {
            background: var(--sidebar);
            color: #f9fafb;
            padding: 20px 12px;
            border-right: 1px solid #022c5e;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .brand {
            margin: 0 10px 6px 10px;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .sidebar-close {
            display: none;
            border: 1px solid rgba(255, 255, 255, 0.35);
            background: transparent;
            color: #fff;
            border-radius: 8px;
            width: 32px;
            height: 32px;
            line-height: 1;
            font-size: 18px;
        }
        .brand-logo {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: #fff;
            padding: 2px;
        }
        .role {
            margin: 0 10px 18px 10px;
            font-size: 11px;
            color: var(--sidebar-muted);
            text-transform: uppercase;
            letter-spacing: 0.9px;
        }
        .divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.16);
            margin: 6px 8px 12px;
        }
        .nav {
            display: grid;
            gap: 6px;
        }
        .menu-toggle {
            width: 100%;
            text-align: left;
            border: 0;
            background: transparent;
            color: #e5e7eb;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.2s ease;
        }
        .menu-toggle::after {
            content: "▾";
            font-size: 12px;
            opacity: 0.85;
            transition: transform 0.2s ease;
        }
        .menu-toggle[aria-expanded="true"]::after {
            transform: rotate(180deg);
        }
        .menu-toggle:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }
        .menu-toggle.active {
            background: transparent;
            color: #e5e7eb;
            box-shadow: none;
        }
        .submenu {
            margin-top: 6px;
            margin-left: 12px;
            padding-left: 10px;
            border-left: 2px solid rgba(255, 255, 255, 0.2);
            display: grid;
            gap: 4px;
        }
        .submenu a {
            font-size: 13px;
            padding: 8px 10px;
            border-radius: 8px;
        }
        .nav a {
            text-decoration: none;
            color: #e5e7eb;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .nav a:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }
        .nav a.active {
            background: transparent;
            color: #e5e7eb;
            box-shadow: none;
        }
        .logout {
            margin-top: 16px;
            padding: 10px 8px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.16);
        }
        .logout button {
            width: 100%;
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
            border: 0;
            border-radius: 10px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .logout button:hover {
            background: rgba(255, 255, 255, 0.24);
        }
        .content {
            padding: 22px;
            min-height: 100vh;
            overflow-y: auto;
        }
        .top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        .page-title {
            margin: 0;
            font-size: 24px;
        }
        .welcome {
            margin: 4px 0 0 0;
            font-size: 13px;
            color: var(--muted);
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px;
        }
        .stats {
            margin-top: 14px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
        }
        .stat {
            background: #f9fafb;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px;
        }
        .stat h3 {
            margin: 0 0 5px 0;
            font-size: 13px;
            color: var(--muted);
        }
        .stat p {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
        }
        .charts {
            margin-top: 14px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 12px;
        }
        .chart-card {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px;
            background: #ffffff;
        }
        .chart-card h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: var(--theme-primary);
        }
        .bars {
            display: flex;
            align-items: end;
            gap: 8px;
            min-height: 160px;
            padding: 8px;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
        }
        .bar-wrap {
            flex: 1;
            text-align: center;
            font-size: 11px;
            color: var(--muted);
        }
        .bar {
            width: 100%;
            border-radius: 6px 6px 0 0;
            background: var(--theme-primary);
            border: 1px solid #022c5e;
        }
        .bar.alt {
            background: var(--theme-accent);
            border-color: #9e9e36;
        }
        .line {
            position: relative;
            height: 170px;
            border-radius: 8px;
            border: 1px dashed #cbd5e1;
            background: linear-gradient(to top, #f8fafc 0%, #ffffff 100%);
            overflow: hidden;
        }
        .line svg {
            width: 100%;
            height: 100%;
            display: block;
        }
        .legend {
            margin-top: 8px;
            font-size: 12px;
            color: var(--muted);
            display: flex;
            gap: 14px;
        }
        .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }
        @media (max-width: 880px) {
            .app {
                grid-template-columns: 1fr;
            }
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                z-index: 1045;
                width: min(82vw, 310px);
                border-right: 1px solid #1f2937;
                border-bottom: 0;
                transform: translateX(-102%);
                transition: transform 0.25s ease;
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.22);
            }
            .mobile-topbar {
                display: flex;
            }
            .sidebar-close {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .mobile-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(17, 24, 39, 0.48);
                z-index: 1040;
            }
            body.sidebar-open .sidebar {
                transform: translateX(0);
            }
            body.sidebar-open .mobile-backdrop {
                display: block;
            }
            body.sidebar-open {
                overflow: hidden;
            }
        }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar" id="appSidebar">
        @php
            $userRole = $user->role ?? 'staff';
            $canAccessFeePages = in_array($userRole, ['admin', 'manager', 'staff'], true);
            $canAccessManagementPages = in_array($userRole, ['admin', 'manager'], true);
        @endphp
        <div class="sidebar-head">
            <h1 class="brand">
                @if(!empty($sidebarLogoUrl))
                    <img src="{{ $sidebarLogoUrl }}" alt="Logo" class="brand-logo">
                @endif
                <span>{{ $sidebarTitle ?? 'Fixit POS' }}</span>
            </h1>
            <button type="button" class="sidebar-close" id="sidebarClose" aria-label="Close menu">&times;</button>
        </div>
        <p class="role">{{ $sidebarPanel ?? 'ADMIN PANEL' }}</p>
        <div class="divider"></div>

        <nav class="nav">
            <a href="{{ $userRole === 'admission' ? route('pos.add-student') : route('dashboard') }}" class="{{ request()->routeIs('dashboard*') || request()->routeIs('pos.add-student*') ? 'active' : '' }}">Dashboard</a>
            <div>
                <button class="menu-toggle {{ request()->routeIs('pos.add-student*') || request()->routeIs('pos.remaining-fee*') || request()->routeIs('pos.paid-fee*') ? 'active' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#studentRecordMenu" aria-expanded="{{ request()->routeIs('pos.add-student*') || request()->routeIs('pos.remaining-fee*') || request()->routeIs('pos.paid-fee*') ? 'true' : 'false' }}" aria-controls="studentRecordMenu">
                    Student Record
                </button>
                <div class="collapse {{ request()->routeIs('pos.add-student*') || request()->routeIs('pos.remaining-fee*') || request()->routeIs('pos.paid-fee*') ? 'show' : '' }}" id="studentRecordMenu">
                    <div class="submenu">
                        <a href="{{ route('pos.add-student') }}" class="{{ request()->routeIs('pos.add-student*') ? 'active' : '' }}">Add New Student</a>
                        @if($canAccessFeePages)
                            <a href="{{ route('pos.remaining-fee') }}" class="{{ request()->routeIs('pos.remaining-fee*') ? 'active' : '' }}">Remaining Fee</a>
                            <a href="{{ route('pos.paid-fee') }}" class="{{ request()->routeIs('pos.paid-fee*') ? 'active' : '' }}">Paid Fee</a>
                        @endif
                    </div>
                </div>
            </div>
            @if($canAccessManagementPages)
                <div>
                    <button class="menu-toggle {{ request()->routeIs('pos.salary.*') || request()->routeIs('pos.all-staff*') ? 'active' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#salaryMenu" aria-expanded="{{ request()->routeIs('pos.salary.*') || request()->routeIs('pos.all-staff*') ? 'true' : 'false' }}" aria-controls="salaryMenu">
                        Staff Salary
                    </button>
                    <div class="collapse {{ request()->routeIs('pos.salary.*') || request()->routeIs('pos.all-staff*') ? 'show' : '' }}" id="salaryMenu">
                        <div class="submenu">
                            <a href="{{ route('pos.all-staff') }}" class="{{ request()->routeIs('pos.all-staff*') ? 'active' : '' }}">All Staff</a>
                            <a href="{{ route('pos.salary.generate') }}" class="{{ request()->routeIs('pos.salary.generate*') ? 'active' : '' }}">Generate Salary</a>
                            <a href="{{ route('pos.salary.paid') }}" class="{{ request()->routeIs('pos.salary.paid') ? 'active' : '' }}">Paid Salary</a>
                        </div>
                    </div>
                </div>
                <a href="{{ route('pos.total-income') }}" class="{{ request()->routeIs('pos.total-income') ? 'active' : '' }}">Total Income</a>
                <a href="{{ route('pos.expenses') }}" class="{{ request()->routeIs('pos.expenses*') ? 'active' : '' }}">Expense</a>
                <a href="{{ route('pos.settings') }}" class="{{ request()->routeIs('pos.settings') ? 'active' : '' }}">Setting</a>
            @endif
        </nav>

        <form class="logout" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </aside>

    <main class="content">
        <div class="mobile-topbar">
            <button type="button" class="mobile-menu-btn" id="sidebarToggle" aria-controls="appSidebar" aria-expanded="false" aria-label="Toggle sidebar">
                <span class="mobile-menu-icon" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>
            <strong style="color:#003778;">@yield('page-title', 'Dashboard')</strong>
        </div>
        <header class="top">
            <div>
                <h2 class="page-title">@yield('page-title', 'Dashboard')</h2>
                <p class="welcome">Welcome, {{ $user->name }}</p>
            </div>
        </header>

        <section class="card">
            @yield('content')
        </section>
    </main>
</div>
<div class="mobile-backdrop" id="sidebarBackdrop"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        const body = document.body;
        const toggleBtn = document.getElementById('sidebarToggle');
        const closeBtn = document.getElementById('sidebarClose');
        const backdrop = document.getElementById('sidebarBackdrop');
        const sidebarLinks = document.querySelectorAll('.sidebar a');

        const openSidebar = () => {
            body.classList.add('sidebar-open');
            toggleBtn?.setAttribute('aria-expanded', 'true');
        };

        const closeSidebar = () => {
            body.classList.remove('sidebar-open');
            toggleBtn?.setAttribute('aria-expanded', 'false');
        };

        toggleBtn?.addEventListener('click', () => {
            if (body.classList.contains('sidebar-open')) {
                closeSidebar();
                return;
            }
            openSidebar();
        });

        closeBtn?.addEventListener('click', closeSidebar);
        backdrop?.addEventListener('click', closeSidebar);
        sidebarLinks.forEach((link) => link.addEventListener('click', closeSidebar));

        window.addEventListener('resize', () => {
            if (window.innerWidth > 880) {
                closeSidebar();
            }
        });
    })();
</script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        :root {
            --sidebar-w: 260px;
            --sidebar-collapsed: 72px;
            --transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ── Sidebar ── */
        #sidebar {
            width: var(--sidebar-w);
            transition: width var(--transition), transform var(--transition);
            background: linear-gradient(160deg, #0f172a 0%, #1e293b 100%);
            border-right: 1px solid rgba(255,255,255,0.06);
        }

        /* Collapsed state (desktop) */
        body.sidebar-collapsed #sidebar { width: var(--sidebar-collapsed); }
        body.sidebar-collapsed .nav-label { opacity: 0; width: 0; overflow: hidden; }
        body.sidebar-collapsed .brand-text { opacity: 0; width: 0; overflow: hidden; }
        body.sidebar-collapsed .nav-item { justify-content: center; }
        body.sidebar-collapsed .nav-icon { margin-right: 0; }
        body.sidebar-collapsed #main-content { margin-left: var(--sidebar-collapsed); }

        /* Mobile hidden */
        @media (max-width: 767px) {
            #sidebar { transform: translateX(-100%); width: var(--sidebar-w) !important; }
            body.mobile-open #sidebar { transform: translateX(0); }
            #main-content { margin-left: 0 !important; }
        }

        /* Main content offset */
        #main-content {
            margin-left: var(--sidebar-w);
            transition: margin-left var(--transition);
        }

        /* Nav items */
        .nav-item {
            display: flex;
            align-items: center;
            padding: 10px 14px;
            border-radius: 10px;
            color: #94a3b8;
            text-decoration: none;
            transition: background var(--transition), color var(--transition);
            white-space: nowrap;
            overflow: hidden;
        }
        .nav-item:hover { background: rgba(255,255,255,0.07); color: #f1f5f9; }
        .nav-item.active { background: rgba(99,102,241,0.2); color: #818cf8; }
        .nav-item.active .nav-icon { color: #818cf8; }
        .nav-icon { font-size: 18px; min-width: 24px; margin-right: 12px; transition: margin var(--transition); }
        .nav-label { transition: opacity var(--transition), width var(--transition); }

        /* Brand */
        .brand-text { transition: opacity var(--transition), width var(--transition); white-space: nowrap; overflow: hidden; }

        /* Overlay (mobile) */
        #overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 40;
            backdrop-filter: blur(2px);
        }
        body.mobile-open #overlay { display: block; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 99px; }

        /* Tooltip on collapsed */
        body.sidebar-collapsed .nav-item { position: relative; }
        body.sidebar-collapsed .nav-item:hover::after {
            content: attr(data-label);
            position: absolute;
            left: calc(var(--sidebar-collapsed) - 4px);
            background: #1e293b;
            color: #f1f5f9;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 13px;
            white-space: nowrap;
            border: 1px solid rgba(255,255,255,0.1);
            pointer-events: none;
            z-index: 999;
        }

        /* Avatar ring */
        .avatar-ring {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            padding: 2px;
            border-radius: 50%;
        }
    </style>

    @livewireStyles
</head>
<body class="bg-slate-100">

<!-- Mobile Overlay -->
<div id="overlay" onclick="closeMobile()"></div>

<div class="flex h-screen overflow-hidden">

    <!-- ══════════════ SIDEBAR ══════════════ -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex flex-col">

        <!-- Brand -->
        <div class="flex items-center gap-3 px-4 py-5 border-b border-white/10">
            <div class="w-9 h-9 rounded-xl bg-indigo-500 flex items-center justify-center text-white font-bold text-lg flex-shrink-0">
                A
            </div>
            <span class="brand-text text-white font-semibold text-base tracking-wide">Admin Panel</span>
        </div>

            <button onclick="toggleCollapse()"
                class="w-full flex items-center justify-center gap-2 py-2 px-3 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 transition text-sm">
                <span id="collapse-icon">◀</span>
                <span class="nav-label text-xs">Collapse</span>
            </button>
            
        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            
            <a href="/admin"            class="nav-item {{ request()->is('admin') ? 'active' : '' }}"       data-label="Dashboard">
                <span class="nav-icon">🏠</span>
                <span class="nav-label text-sm font-medium">Dashboard</span>
            </a>
            <a href="/user"             class="nav-item {{ request()->is('user*') ? 'active' : '' }}"       data-label="Users">
                <span class="nav-icon">👤</span>
                <span class="nav-label text-sm font-medium">Users</span>
            </a>
            <a href="/position"         class="nav-item {{ request()->is('position*') ? 'active' : '' }}"   data-label="Position">
                <span class="nav-icon">📌</span>
                <span class="nav-label text-sm font-medium">Position</span>
            </a>
            <a href="/employee"         class="nav-item {{ request()->is('employee*') ? 'active' : '' }}"   data-label="Employee">
                <span class="nav-icon">👷</span>
                <span class="nav-label text-sm font-medium">Employee</span>
            </a>
            <a href="/payroll"          class="nav-item {{ request()->is('payroll*') ? 'active' : '' }}"    data-label="Payroll">
                <span class="nav-icon">💰</span>
                <span class="nav-label text-sm font-medium">Payroll</span>
            </a>
            <a href="/admin/Attendance" class="nav-item {{ request()->is('admin/Attendance*') ? 'active' : '' }}" data-label="Attendance">
                <span class="nav-icon">🗓️</span>
                <span class="nav-label text-sm font-medium">Attendance</span>
            </a>

            <!-- Divider -->
            <div class="my-3 border-t border-white/10"></div>

            <a href="/logout" class="nav-item text-red-400 hover:text-red-300 hover:bg-red-500/10" data-label="Logout">
                <span class="nav-icon">🚪</span>
                <span class="nav-label text-sm font-medium">Logout</span>
            </a>
        </nav>

        <!-- Collapse toggle (desktop only) -->
    </aside>

    <!-- ══════════════ MAIN CONTENT ══════════════ -->
    <div id="main-content" class="flex-1 flex flex-col min-w-0">

        <!-- Navbar -->
        <header class="bg-white/80 backdrop-blur-md sticky top-0 z-30 border-b border-slate-200">
            <div class="flex items-center justify-between px-6 py-3 gap-4">

                <!-- Left: Hamburger (mobile) + Page title -->
                <div class="flex items-center gap-3">
                    <button onclick="openMobile()" class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-base font-semibold text-slate-800">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-xs text-slate-400 hidden sm:block">@yield('page-subtitle', 'Welcome back!')</p>
                    </div>
                </div>

                <!-- Right: User info -->
                <div class="flex items-center gap-3">
                    <!-- Notification bell (optional placeholder) -->
                    <button class="p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-indigo-500 rounded-full"></span>
                    </button>

                    <!-- User avatar -->
                    <div class="flex items-center gap-2.5">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-medium text-slate-700 leading-tight">{{ Auth::user()->name ?? 'Admin' }}</p>
                            <p class="text-xs text-slate-400 leading-tight">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="avatar-ring">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Admin') }}&background=6366f1&color=fff&size=80"
                                class="w-9 h-9 rounded-full block">
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-6">
            @yield('content')
        </main>

    </div>
</div>

<script>
    // ── Desktop: collapse/expand ──
    function toggleCollapse() {
        document.body.classList.toggle('sidebar-collapsed');
        const icon = document.getElementById('collapse-icon');
        icon.textContent = document.body.classList.contains('sidebar-collapsed') ? '▶' : '◀';
    }

    // ── Mobile: open/close ──
    function openMobile() {
        document.body.classList.add('mobile-open');
    }
    function closeMobile() {
        document.body.classList.remove('mobile-open');
    }
</script>

@livewireScripts
</body>
</html>
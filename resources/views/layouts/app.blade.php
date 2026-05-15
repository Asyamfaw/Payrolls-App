<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Flaticon Uicons (free icon set) -->
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-solid-rounded/css/uicons-solid-rounded.css">

    <style>
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }

        :root {
            --sidebar-w: 220px;
            --sidebar-collapsed: 68px;
            --transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            --sidebar-bg: #ffffff;
            --sidebar-border: #e8ecf0;
            --accent: #2563eb;
            --accent-light: #eff6ff;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --nav-hover: #f1f5f9;
            --nav-active-bg: #eff6ff;
            --nav-active-text: #2563eb;
        }

        /* ── Sidebar ── */
        #sidebar {
            width: var(--sidebar-w);
            transition: width var(--transition), transform var(--transition);
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
        }

        body.sidebar-collapsed #sidebar { width: var(--sidebar-collapsed); }
        body.sidebar-collapsed .nav-label { opacity: 0; width: 0; overflow: hidden; white-space: nowrap; }
        body.sidebar-collapsed .brand-text { opacity: 0; width: 0; overflow: hidden; }
        body.sidebar-collapsed .nav-item { justify-content: center; padding: 10px; }
        body.sidebar-collapsed .nav-icon { margin-right: 0; }
        body.sidebar-collapsed #main-content { margin-left: var(--sidebar-collapsed); }
        body.sidebar-collapsed .sidebar-footer { display: none; }
        body.sidebar-collapsed .section-label { display: none; }

        @media (max-width: 767px) {
            #sidebar { transform: translateX(-100%); width: var(--sidebar-w) !important; }
            body.mobile-open #sidebar { transform: translateX(0); }
            #main-content { margin-left: 0 !important; }
        }

        #main-content {
            margin-left: var(--sidebar-w);
            transition: margin-left var(--transition);
        }

        /* Nav items */
        .nav-item {
            display: flex;
            align-items: center;
            padding: 9px 12px;
            border-radius: 8px;
            color: var(--text-secondary);
            text-decoration: none;
            transition: background var(--transition), color var(--transition);
            white-space: nowrap;
            overflow: hidden;
            gap: 10px;
        }
        .nav-item:hover { background: var(--nav-hover); color: var(--text-primary); }
        .nav-item.active { background: var(--nav-active-bg); color: var(--nav-active-text); font-weight: 600; }
        .nav-item.active .nav-icon { color: var(--nav-active-text); }
        .nav-icon {
            font-size: 17px;
            min-width: 22px;
            text-align: center;
            transition: margin var(--transition);
            flex-shrink: 0;
        }
        .nav-label { transition: opacity var(--transition), width var(--transition); font-size: 13.5px; font-weight: 500; }

        .section-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #94a3b8;
            padding: 12px 12px 4px;
        }

        /* Brand */
        .brand-text { transition: opacity var(--transition), width var(--transition); white-space: nowrap; overflow: hidden; }

        /* Overlay */
        #overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.3);
            z-index: 40;
        }
        body.mobile-open #overlay { display: block; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 99px; }

        /* Tooltip on collapsed */
        body.sidebar-collapsed .nav-item { position: relative; }
        body.sidebar-collapsed .nav-item:hover::after {
            content: attr(data-label);
            position: absolute;
            left: calc(var(--sidebar-collapsed) + 8px);
            top: 50%;
            transform: translateY(-50%);
            background: #1e293b;
            color: #f8fafc;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 12px;
            white-space: nowrap;
            pointer-events: none;
            z-index: 999;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        /* Quick Run button */
        .quick-run-btn {
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: background 0.2s;
            letter-spacing: 0.02em;
        }
        .quick-run-btn:hover { background: #1d4ed8; }

        /* Header */
        header {
            background: #ffffff;
            border-bottom: 1px solid #e8ecf0;
        }

        /* Avatar upload */
        .avatar-wrapper { position: relative; cursor: pointer; }
        .avatar-wrapper:hover .avatar-overlay { opacity: 1; }
        .avatar-overlay {
            position: absolute; inset: 0;
            background: rgba(0,0,0,0.45);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            opacity: 0;
            transition: opacity 0.2s;
        }
        .avatar-overlay i { color: white; font-size: 14px; }

        /* Main bg */
        #main-content main { background: #f4f7fa; }

        /* Sidebar footer divider */
        .sidebar-footer {
            border-top: 1px solid var(--sidebar-border);
            padding: 12px;
        }

        /* ── Theme Toggle Button ── */
        .theme-toggle {
            position: relative;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s, color 0.2s;
            background: transparent;
            color: var(--text-secondary);
        }
        .theme-toggle:hover {
            background: var(--nav-hover);
        }
        .theme-toggle .icon-sun,
        .theme-toggle .icon-moon {
            position: absolute;
            font-size: 18px;
            display: flex;
            transition: opacity 0.3s, transform 0.3s;
        }
        .theme-toggle .icon-moon { opacity: 1; transform: rotate(0deg); }
        .theme-toggle .icon-sun  { opacity: 0; transform: rotate(-90deg); }
        body.dark-mode .theme-toggle .icon-moon { opacity: 0; transform: rotate(90deg); }
        body.dark-mode .theme-toggle .icon-sun  { opacity: 1; transform: rotate(0deg); }

        /* ══════════════════════════════════════ */
        /*          DARK MODE OVERRIDES          */
        /* ══════════════════════════════════════ */
        body.dark-mode {
            --sidebar-bg: #1e293b;
            --sidebar-border: #334155;
            --accent: #3b82f6;
            --accent-light: #1e3a5f;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --nav-hover: #334155;
            --nav-active-bg: #1e3a5f;
            --nav-active-text: #60a5fa;
        }

        body.dark-mode { background: #0f172a !important; }
        body.dark-mode #main-content main { background: #0f172a; }
        body.dark-mode header { background: #1e293b !important; border-color: #334155 !important; }
        body.dark-mode .px-6.pt-5.pb-2 { background: #0f172a !important; }
        body.dark-mode .px-6.pt-5.pb-2 h1 { color: #f1f5f9 !important; }
        body.dark-mode .px-6.pt-5.pb-2 p { color: #94a3b8 !important; }

        /* Sidebar dark */
        body.dark-mode #sidebar { background: #1e293b; border-color: #334155; }
        body.dark-mode .sidebar-footer { border-color: #334155; }
        body.dark-mode .section-label { color: #64748b; }
        body.dark-mode .nav-item:hover { background: #334155; color: #e2e8f0; }
        body.dark-mode .nav-item.active { background: #1e3a5f; color: #60a5fa; }
        body.dark-mode .nav-item.active .nav-icon { color: #60a5fa; }

        /* Navbar search dark */
        body.dark-mode .hidden.md\:flex { background: #334155 !important; border-color: #475569 !important; }
        body.dark-mode .hidden.md\:flex span { color: #64748b !important; }

        /* Collapse button dark */
        body.dark-mode button[onclick="toggleCollapse()"] { border-color: #334155 !important; color: #94a3b8 !important; }
        body.dark-mode button[onclick="toggleCollapse()"]:hover { background: #334155 !important; }

        /* Tooltip dark */
        body.dark-mode.sidebar-collapsed .nav-item:hover::after { background: #0f172a; color: #e2e8f0; }

        /* ── Cards (dashboard + livewire panels) ── */
        body.dark-mode .dash-card,
        body.dark-mode .panel-card {
            background: #1e293b !important;
            border-color: #334155 !important;
        }
        body.dark-mode .dash-card .card-label { color: #64748b !important; }
        body.dark-mode .dash-card .card-value { color: #f1f5f9 !important; }
        body.dark-mode .dash-card .card-sub { color: #94a3b8 !important; }
        body.dark-mode .period-badge { background: #334155 !important; border-color: #475569 !important; }
        body.dark-mode .period-badge div:first-child { color: #64748b !important; }
        body.dark-mode .period-badge div:last-child { color: #f1f5f9 !important; }

        /* Section headers */
        body.dark-mode .section-title { color: #f1f5f9 !important; }
        body.dark-mode .panel-header { border-color: #334155 !important; }
        body.dark-mode .panel-header h3 { color: #f1f5f9 !important; }
        body.dark-mode .panel-header p { color: #64748b !important; }

        /* Progress bar */
        body.dark-mode .progress-track { background: #334155 !important; }

        /* Action card */
        body.dark-mode .action-card { background: linear-gradient(135deg, #1e293b 0%, #1e1b2e 100%) !important; border-color: #334155 !important; }
        body.dark-mode .action-item { border-color: rgba(100,116,139,0.2) !important; }
        body.dark-mode .action-item div[style*="font-weight:600"] { color: #f1f5f9 !important; }

        /* ── Tables (both dashboard & livewire) ── */
        body.dark-mode .payroll-table thead th,
        body.dark-mode .data-table thead th {
            background: #1e293b !important;
            color: #64748b !important;
            border-color: #334155 !important;
        }
        body.dark-mode .payroll-table tbody tr:hover,
        body.dark-mode .data-table tbody tr:hover { background: #334155 !important; }
        body.dark-mode .payroll-table tbody td,
        body.dark-mode .data-table tbody td {
            color: #cbd5e1 !important;
            border-color: #334155 !important;
        }

        /* ── Form inputs (livewire) ── */
        body.dark-mode .form-input,
        body.dark-mode .form-select,
        body.dark-mode .search-input,
        body.dark-mode .search-box {
            background: #334155 !important;
            border-color: #475569 !important;
            color: #f1f5f9 !important;
        }
        body.dark-mode .form-input:focus,
        body.dark-mode .form-select:focus,
        body.dark-mode .search-input:focus,
        body.dark-mode .search-box:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.2) !important;
            background: #1e293b !important;
        }
        body.dark-mode .form-input::placeholder,
        body.dark-mode .search-input::placeholder,
        body.dark-mode .search-box::placeholder { color: #64748b !important; }
        body.dark-mode .form-label { color: #94a3b8 !important; }

        /* ── Alerts ── */
        body.dark-mode .alert-error,
        body.dark-mode .alert-err { background: #3b1a1a !important; border-color: #7f1d1d !important; }
        body.dark-mode .alert-success,
        body.dark-mode .alert-ok { background: #14331f !important; border-color: #166534 !important; }

        /* ── Badges ── */
        body.dark-mode .badge-up { background: #14332a !important; }
        body.dark-mode .badge-info { background: #1e3a5f !important; }
        body.dark-mode .salary-badge { background: #14332a !important; }
        body.dark-mode .status-paid { background: #1e3a5f !important; }
        body.dark-mode .role-admin { background: #422006 !important; }
        body.dark-mode .role-user { background: #1e3a5f !important; }
        body.dark-mode .status-present { background: #14332a !important; }
        body.dark-mode .status-absent { background: #3b1a1a !important; }
        body.dark-mode .status-sick { background: #422006 !important; }
        body.dark-mode .status-permit { background: #2e1065 !important; }

        /* ── Avatar border ── */
        body.dark-mode #user-avatar { border-color: #475569 !important; }

        /* ══════════════════════════════════════════════ */
        /*    DARK MODE: INLINE TEXT COLOR OVERRIDES     */
        /* ══════════════════════════════════════════════ */

        /* Dark text → Light text */
        body.dark-mode [style*="color:#0f172a"] { color: #f1f5f9 !important; }
        body.dark-mode [style*="color: #0f172a"] { color: #f1f5f9 !important; }
        body.dark-mode [style*="color:#334155"] { color: #cbd5e1 !important; }
        body.dark-mode [style*="color: #334155"] { color: #cbd5e1 !important; }
        body.dark-mode [style*="color:#1e293b"] { color: #e2e8f0 !important; }

        /* Secondary text → Lighter secondary */
        body.dark-mode [style*="color:#64748b"] { color: #94a3b8 !important; }
        body.dark-mode [style*="color: #64748b"] { color: #94a3b8 !important; }
        body.dark-mode [style*="color:#94a3b8"] { color: #64748b !important; }
        body.dark-mode [style*="color: #94a3b8"] { color: #64748b !important; }

        /* Muted text */
        body.dark-mode [style*="color:#cbd5e1"] { color: #94a3b8 !important; }

        /* Keep accent colors but adjust backgrounds */
        body.dark-mode [style*="background:#eff6ff"] { background: #1e3a5f !important; }
        body.dark-mode [style*="background: #eff6ff"] { background: #1e3a5f !important; }
        body.dark-mode [style*="background:#f0fdf4"] { background: #14332a !important; }
        body.dark-mode [style*="background:#fee2e2"] { background: #3b1a1a !important; }
        body.dark-mode [style*="background:#fef3c7"] { background: #422006 !important; }
        body.dark-mode [style*="background:#dbeafe"] { background: #1e3a5f !important; }
        body.dark-mode [style*="background:#f8fafc"] { background: #1e293b !important; }
        body.dark-mode [style*="background:#f1f5f9"] { background: #334155 !important; }
        body.dark-mode [style*="background:#f4f7fa"] { background: #0f172a !important; }
        body.dark-mode [style*="background:#ecfdf5"] { background: #14332a !important; }
        body.dark-mode [style*="background:#ede9fe"] { background: #2e1065 !important; }
        body.dark-mode [style*="background:#fef2f2"] { background: #3b1a1a !important; }

        /* User avatar initials in Livewire views */
        body.dark-mode .user-avatar { background: #1e3a5f !important; color: #60a5fa !important; }

        /* Quick-run button dark */
        body.dark-mode .quick-run-btn { background: #3b82f6; }
        body.dark-mode .quick-run-btn:hover { background: #2563eb; }

        /* Sign out link stays red */
        body.dark-mode .nav-item[style*="color:#ef4444"] { color: #f87171 !important; }
        body.dark-mode .nav-item[style*="color:#ef4444"] .nav-icon { color: #f87171 !important; }

        /* Navbar icon buttons hover */
        body.dark-mode .p-2.rounded-lg { color: #94a3b8; }
        body.dark-mode .p-2.rounded-lg:hover { background: #334155 !important; }

        /* Border overrides */
        body.dark-mode [style*="border-color: var(--sidebar-border)"] { border-color: #334155 !important; }
        body.dark-mode [style*="border: 1px solid #e2e8f0"] { border-color: #475569 !important; }
        body.dark-mode [style*="border-bottom: 1px solid"] { border-color: #334155 !important; }
    </style>

    @livewireStyles
</head>
<body class="bg-slate-100">

<!-- Hidden file input for photo upload -->
<input type="file" id="avatar-upload" accept="image/*" style="display:none" onchange="handleAvatarChange(event)">

<!-- Mobile Overlay -->
<div id="overlay" onclick="closeMobile()"></div>

<div class="flex h-screen overflow-hidden">

    <!-- ══════════════ SIDEBAR ══════════════ -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex flex-col">

        <!-- Brand -->
        <div class="flex items-center gap-3 px-4 py-4 border-b" style="border-color: var(--sidebar-border)">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-sm flex-shrink-0" style="background: var(--accent)">
                <i class="fi fi-sr-layout-fluid" style="font-size:14px; display:flex"></i>
            </div>
            <span class="brand-text font-bold text-sm" style="color: var(--text-primary)">Admin Panel</span>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-3 px-3 space-y-0.5">

            <div class="section-label">Main</div>

            <a href="/admin" class="nav-item {{ request()->is('admin') ? 'active' : '' }}" data-label="Dashboard">
                <i class="fi fi-rr-home nav-icon" style="display:flex; align-items:center"></i>
                <span class="nav-label">Dashboard</span>
            </a>
            <a href="/user" class="nav-item {{ request()->is('user*') ? 'active' : '' }}" data-label="Users">
                <i class="fi fi-rr-user nav-icon" style="display:flex; align-items:center"></i>
                <span class="nav-label">Users</span>
            </a>

            <div class="section-label">Organization</div>

            <a href="/position" class="nav-item {{ request()->is('position*') ? 'active' : '' }}" data-label="Position">
                <i class="fi fi-rr-briefcase nav-icon" style="display:flex; align-items:center"></i>
                <span class="nav-label">Position</span>
            </a>
            <a href="/employee" class="nav-item {{ request()->is('employee*') ? 'active' : '' }}" data-label="Employee">
                <i class="fi fi-rr-users nav-icon" style="display:flex; align-items:center"></i>
                <span class="nav-label">Employee</span>
            </a>

            <div class="section-label">Payroll</div>

            <a href="/payroll" class="nav-item {{ request()->is('payroll*') ? 'active' : '' }}" data-label="Payroll">
                <i class="fi fi-rr-wallet nav-icon" style="display:flex; align-items:center"></i>
                <span class="nav-label">Payroll</span>
            </a>
            <a href="/admin/Attendance" class="nav-item {{ request()->is('admin/Attendance*') ? 'active' : '' }}" data-label="Attendance">
                <i class="fi fi-rr-calendar nav-icon" style="display:flex; align-items:center"></i>
                <span class="nav-label">Attendance</span>
            </a>
        </nav>

        <!-- Footer: Quick Run + Support + Sign Out -->
        <div class="sidebar-footer space-y-1">
            <button class="quick-run-btn">
                <i class="fi fi-sr-play" style="vertical-align:middle; margin-right:6px; font-size:12px"></i>
                QUICK RUN
            </button>
            <a href="#" class="nav-item mt-2" data-label="Support">
                <i class="fi fi-rr-interrogation nav-icon" style="display:flex; align-items:center"></i>
                <span class="nav-label">Support</span>
            </a>
            <a href="/logout" class="nav-item" style="color:#ef4444" data-label="Sign Out">
                <i class="fi fi-rr-exit nav-icon" style="display:flex; align-items:center; color:#ef4444"></i>
                <span class="nav-label">Sign Out</span>
            </a>
        </div>

        <!-- Collapse toggle -->
        <button onclick="toggleCollapse()"
            class="flex items-center justify-center gap-2 py-2 px-3 text-xs font-medium border-t transition"
            style="color: var(--text-secondary); border-color: var(--sidebar-border); background: transparent"
            onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
            <i id="collapse-icon" class="fi fi-rr-angle-left" style="display:flex; font-size:13px"></i>
            <span class="nav-label">Collapse</span>
        </button>
    </aside>

    <!-- ══════════════ MAIN CONTENT ══════════════ -->
    <div id="main-content" class="flex-1 flex flex-col min-w-0">

        <!-- Navbar -->
        <header class="sticky top-0 z-30">
            <div class="flex items-center justify-between px-6 py-3 gap-4">

                <!-- Left -->
                <div class="flex items-center gap-3">
                    <button onclick="openMobile()" class="md:hidden p-2 rounded-lg transition" style="color: var(--text-secondary)" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                        <i class="fi fi-rr-menu-burger" style="display:flex; font-size:18px"></i>
                    </button>

                    <!-- Search bar like PaySync -->
                    <div class="hidden md:flex items-center gap-2 rounded-lg px-3 py-2 text-sm" style="background:#f4f7fa; border: 1px solid #e2e8f0; min-width:240px">
                        <i class="fi fi-rr-search" style="display:flex; color:#94a3b8; font-size:14px"></i>
                        <span style="color:#94a3b8">Search...</span>
                    </div>
                    <div class="md:hidden">
                        <h1 class="text-base font-semibold" style="color: var(--text-primary)">@yield('page-title', 'Dashboard')</h1>
                    </div>
                </div>

                <!-- Right -->
                <div class="flex items-center gap-2">
                    <!-- Notification -->
                    <button class="p-2 rounded-lg transition relative" style="color: var(--text-secondary)" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                        <i class="fi fi-rr-bell" style="display:flex; font-size:18px"></i>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full" style="background: var(--accent)"></span>
                    </button>

                    <!-- Help -->
                    <button class="p-2 rounded-lg transition" style="color: var(--text-secondary)" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                        <i class="fi fi-rr-interrogation" style="display:flex; font-size:18px"></i>
                    </button>

                    <!-- Dark/Light Mode Toggle -->
                    <button class="theme-toggle" onclick="toggleDarkMode()" title="Toggle dark mode" id="theme-toggle-btn">
                        <i class="fi fi-rr-moon icon-moon"></i>
                        <i class="fi fi-rr-sun icon-sun"></i>
                    </button>

                    <!-- Settings -->
                    <button class="p-2 rounded-lg transition" style="color: var(--text-secondary)" onmouseover="this.style.background='var(--nav-hover)'" onmouseout="this.style.background='transparent'">
                        <i class="fi fi-rr-settings" style="display:flex; font-size:18px"></i>
                    </button>

                    <!-- User avatar with change photo -->
                    <div class="avatar-wrapper ml-1" onclick="triggerAvatarUpload()" title="Change profile photo">
                        <img id="user-avatar"
                            src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Admin') }}&background=2563eb&color=fff&size=80"
                            class="w-9 h-9 rounded-full block object-cover"
                            style="border: 2px solid #e2e8f0">
                        <div class="avatar-overlay">
                            <i class="fi fi-rr-camera" style="display:flex; font-size:13px"></i>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page title bar -->
        <div class="px-6 pt-5 pb-2" style="background:#f4f7fa">
            <h1 class="text-xl font-bold" style="color: var(--text-primary)">@yield('page-title', 'Dashboard')</h1>
            <p class="text-sm mt-0.5" style="color: var(--text-secondary)">@yield('page-subtitle', 'Welcome back!')</p>
        </div>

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
        if (document.body.classList.contains('sidebar-collapsed')) {
            icon.className = 'fi fi-rr-angle-right';
        } else {
            icon.className = 'fi fi-rr-angle-left';
        }
        icon.style.display = 'flex';
        icon.style.fontSize = '13px';
    }

    // ── Mobile ──
    function openMobile() { document.body.classList.add('mobile-open'); }
    function closeMobile() { document.body.classList.remove('mobile-open'); }

    // ── Avatar change ──
    function triggerAvatarUpload() {
        document.getElementById('avatar-upload').click();
    }

    function handleAvatarChange(event) {
        const file = event.target.files[0];
        if (!file) return;

        // Validate file type
        if (!file.type.startsWith('image/')) {
            Swal.fire({ icon: 'error', title: 'Invalid file', text: 'Please select an image file.', confirmButtonColor: '#2563eb' });
            return;
        }

        // Validate file size (max 2MB)
        if (file.size > 2 * 1024 * 1024) {
            Swal.fire({ icon: 'error', title: 'File too large', text: 'Please select an image under 2MB.', confirmButtonColor: '#2563eb' });
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            // Update avatar preview
            document.getElementById('user-avatar').src = e.target.result;

            // Save to localStorage for persistence across page loads
            localStorage.setItem('admin_avatar', e.target.result);

            Swal.fire({
                icon: 'success',
                title: 'Photo updated!',
                text: 'Your profile photo has been changed.',
                confirmButtonColor: '#2563eb',
                timer: 2000,
                showConfirmButton: false
            });
        };
        reader.readAsDataURL(file);

        // Here you would also send to server via FormData:
        // const formData = new FormData();
        // formData.append('avatar', file);
        // fetch('/admin/avatar', { method: 'POST', body: formData });
    }

    // ── Load saved avatar on page load ──
    window.addEventListener('DOMContentLoaded', function() {
        const saved = localStorage.getItem('admin_avatar');
        if (saved) {
            document.getElementById('user-avatar').src = saved;
        }
    });

    // ── Dark Mode Toggle ──
    function toggleDarkMode() {
        document.body.classList.toggle('dark-mode');
        const isDark = document.body.classList.contains('dark-mode');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    }

    // ── Load saved theme on page load ──
    (function() {
        const theme = localStorage.getItem('theme');
        if (theme === 'dark') {
            document.body.classList.add('dark-mode');
        }
    })();
</script>

@livewireScripts
</body>
</html>
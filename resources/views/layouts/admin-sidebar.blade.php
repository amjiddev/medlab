<style>
    .medlab-sidebar {
        width: 250px;
        min-width: 250px;
        min-height: 100vh;
        background: #073b46;
        color: white;
        padding: 25px 15px;
        flex-shrink: 0;
        font-family: Arial, sans-serif;
        overflow-y: auto;
    }

    /* Sidebar header: toggle button + title */
    .sidebar-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 35px;
    }

    .medlab-sidebar h2 {
        text-align: center;
        margin: 0;
        flex: 1;
        font-size: 25px;
        color: white;
    }

    /* Toggle button — hidden on desktop, shown on mobile only */
    .sidebar-toggle {
        display: none;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        background: #087f8c;
        border: none;
        border-radius: 6px;
        color: white;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
    }

    .sidebar-toggle:hover {
        background: #0a9aa8;
    }

    .medlab-sidebar a {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #d9e8eb;
        text-decoration: none;
        padding: 13px 15px;
        margin-bottom: 7px;
        border-radius: 6px;
        font-size: 14px;
        transition: background 0.2s;
    }

    .medlab-sidebar a:hover,
    .medlab-sidebar a.active {
        background: #087f8c;
        color: white;
    }

    .nav-icon {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .sidebar-label {
        white-space: nowrap;
        overflow: hidden;
    }

    /* Dropdown */
    .sidebar-dropdown {
        margin-bottom: 7px;
    }

    .sidebar-dropdown summary {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        color: #d9e8eb;
        padding: 13px 15px;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
        list-style: none;
        transition: background 0.2s;
    }

    .sidebar-dropdown summary::-webkit-details-marker {
        display: none;
    }

    .sidebar-dropdown summary:hover,
    .sidebar-dropdown[open] summary {
        background: #087f8c;
        color: white;
    }

    .dropdown-arrow {
        transition: transform 0.2s;
        font-size: 12px;
    }

    .sidebar-dropdown[open] .dropdown-arrow {
        transform: rotate(180deg);
    }

    .dropdown-links {
        padding: 8px 0 0 12px;
    }

    .dropdown-links a {
        padding: 11px 15px;
        margin-bottom: 5px;
        font-size: 13px;
        border-left: 2px solid #087f8c;
        border-radius: 0 6px 6px 0;
    }

    .medlab-sidebar .logout-form {
        margin-top: 25px;
    }

    .medlab-sidebar .logout-form button {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        text-align: left;
        background: #bd4141;
        border: none;
        color: white;
        padding: 13px 15px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
    }

    .medlab-sidebar .logout-form button:hover {
        background: #a83232;
    }

    /*
     * Pagination (Laravel's Tailwind pagination links, but this app
     * does not load Tailwind CSS, so the w-5 h-5 SVG arrows and the
     * flex/hidden utility classes did nothing and the prev/next
     * chevrons rendered giant. This styles the pagination output
     * on every admin list page (Test Management, Patients, etc.).
     */
    .pagination nav {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        font-size: 13px;
    }

    /* The mobile-only duplicate Previous/Next block — the desktop
       block below already has Previous, page numbers and Next. */
    .pagination nav > div:first-child {
        display: none;
    }

    .pagination nav > div:last-child {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex: 1;
        min-width: 0;
    }

    .pagination nav p {
        margin: 0;
        color: #71838d;
        font-size: 13px;
    }

    /* Prev/next chevron SVGs: keep them small icon size */
    .pagination nav svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    /* Page-links pill */
    .pagination nav .relative {
        display: inline-flex;
        align-items: stretch;
        background: #fff;
        border: 1px solid #dbe4e9;
        border-radius: 7px;
        overflow: hidden;
    }

    .pagination nav .relative a,
    .pagination nav .relative span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        min-height: 34px;
        padding: 0 10px;
        font-size: 13px;
        line-height: 1;
        color: #263b48;
        text-decoration: none;
        border-right: 1px solid #edf1f4;
    }

    .pagination nav .relative > *:last-child {
        border-right: none;
    }

    .pagination nav .relative a:hover {
        background: #f0f7f8;
        color: #087e8b;
    }

    /* Current page */
    .pagination nav span[aria-current="page"] span {
        background: #087e8b;
        color: #fff;
    }

    /* Disabled Previous / Next */
    .pagination nav span[aria-disabled="true"] {
        opacity: 0.45;
    }

    /*
     * MOBILE ONLY (max-width: 800px):
     * The sidebar becomes a slim fixed icon rail on the left (64px).
     * Tapping the toggle button expands it to 250px with page names.
     * Desktop / laptop layout is not touched at all.
     */
    @media(max-width: 800px) {
        .sidebar-toggle {
            display: flex;
        }

        .medlab-sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            height: 100dvh;
            width: 64px;
            min-width: 64px;
            min-height: 100vh;
            padding: 15px 8px;
            z-index: 1000;
            overflow-x: hidden;
            overflow-y: auto;
            transition: width 0.25s ease;
        }

        /* Collapsed: icons only */
        .medlab-sidebar .sidebar-label,
        .medlab-sidebar .dropdown-arrow {
            display: none;
        }

        .medlab-sidebar h2 {
            display: none;
        }

        .medlab-sidebar .sidebar-header {
            justify-content: center;
            margin-bottom: 25px;
        }

        .medlab-sidebar a,
        .sidebar-dropdown summary {
            justify-content: center;
            padding: 13px 0;
        }

        .medlab-sidebar .dropdown-links {
            display: none;
        }

        .medlab-sidebar .logout-form button {
            justify-content: center;
            padding: 13px 0;
        }

        /* Keep page content clear of the fixed icon rail */
        .medlab-sidebar ~ .main {
            margin-left: 64px;
        }

        /* Expanded: full sidebar with page names */
        .medlab-sidebar.sidebar-open {
            width: 250px;
            min-width: 250px;
            padding: 25px 15px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.4);
        }

        .medlab-sidebar.sidebar-open .sidebar-label,
        .medlab-sidebar.sidebar-open .dropdown-arrow {
            display: inline;
        }

        .medlab-sidebar.sidebar-open h2 {
            display: block;
        }

        .medlab-sidebar.sidebar-open .sidebar-header {
            justify-content: flex-start;
        }

        .medlab-sidebar.sidebar-open a,
        .medlab-sidebar.sidebar-open .sidebar-dropdown summary {
            justify-content: flex-start;
            padding: 13px 15px;
        }

        .medlab-sidebar.sidebar-open .dropdown-links {
            display: block;
        }

        .medlab-sidebar.sidebar-open .logout-form button {
            justify-content: flex-start;
            padding: 13px 15px;
        }
    }
</style>

<aside class="medlab-sidebar" id="medlabSidebar">

    <div class="sidebar-header">
        <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">&#9776;</button>
        <h2>MEDLAB</h2>
    </div>

    {{-- Dashboard --}}
    @if(Route::has('dashboard'))
        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            <span class="sidebar-label">Dashboard</span>
        </a>
    @endif

    {{-- Registration --}}
    @if(Route::has('registration.index'))
        <a href="{{ route('registration.index') }}"
           class="{{ request()->routeIs('registration.*') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
            <span class="sidebar-label">Registration</span>
        </a>
    @endif

    {{-- Test Results --}}
    @if(Route::has('results.index'))
        <a href="{{ route('results.index') }}"
           class="{{ request()->routeIs('results.*') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3h6"/><path d="M10 3v6L4.5 19a2 2 0 0 0 1.8 3h11.4a2 2 0 0 0 1.8-3L14 9V3"/><line x1="7.5" y1="14" x2="16.5" y2="14"/></svg>
            <span class="sidebar-label">Test Results</span>
        </a>
    @endif

    {{-- Patients --}}
    @if(Route::has('patients.index'))
        <a href="{{ route('patients.index') }}"
           class="{{ request()->routeIs('patients.*') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <span class="sidebar-label">Patients</span>
        </a>
    @endif

    {{-- Test Management --}}
    @if(Route::has('tests.index'))
        <a href="{{ route('tests.index') }}"
           class="{{ request()->routeIs('tests.*') ? 'active' : '' }}">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg>
            <span class="sidebar-label">Test Management</span>
        </a>
    @endif

    {{-- Additional Pages Dropdown --}}
    <details class="sidebar-dropdown"
        {{ request()->routeIs(
            'doctors.*',
            'reports.*',
            'payments.*',
            'activity-logs.*',
            'settings.*',
            'home-page-settings.*'
        ) ? 'open' : '' }}>

        <summary>
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
            <span class="sidebar-label">Additional Pages</span>
            <span class="dropdown-arrow">&#9660;</span>
        </summary>

        <div class="dropdown-links">

            {{-- Doctors --}}
            @if(Route::has('doctors.index'))
                <a href="{{ route('doctors.index') }}"
                   class="{{ request()->routeIs('doctors.*') ? 'active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    <span class="sidebar-label">Doctors</span>
                </a>
            @endif

            {{-- Report History --}}
            @if(Route::has('reports.history'))
                <a href="{{ route('reports.history') }}"
                   class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    <span class="sidebar-label">Report History</span>
                </a>
            @endif

            {{-- Payments --}}
            @if(Route::has('payments.index'))
                <a href="{{ route('payments.index') }}"
                   class="{{ request()->routeIs('payments.*') ? 'active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                    <span class="sidebar-label">Payments</span>
                </a>
            @endif

            {{-- Activity Logs --}}
            @if(Route::has('activity-logs.index'))
                <a href="{{ route('activity-logs.index') }}"
                   class="{{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span class="sidebar-label">Activity Logs</span>
                </a>
            @endif

            {{-- Laboratory Settings --}}
            @if(Route::has('settings.index'))
                <a href="{{ route('settings.index') }}"
                   class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                    <span class="sidebar-label">Laboratory Settings</span>
                </a>
            @endif

            {{-- Home Page Settings --}}
            @if(Route::has('home-page-settings.index'))
                <a href="{{ route('home-page-settings.index') }}"
                   class="{{ request()->routeIs('home-page-settings.*') ? 'active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    <span class="sidebar-label">Home Page Settings</span>
                </a>
            @endif

        </div>
    </details>

    {{-- Logout --}}
    <form action="{{ route('logout') }}" method="POST" class="logout-form">
        @csrf
        <button type="submit">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            <span class="sidebar-label">Logout</span>
        </button>
    </form>

</aside>

<script>
(function () {
    var sidebar = document.getElementById('medlabSidebar');
    var toggle = document.getElementById('sidebarToggle');
    if (!sidebar || !toggle) return;

    var KEY = 'medlab-sidebar-open';

    // Restore last state (mobile only — the class has no effect on desktop)
    try {
        if (localStorage.getItem(KEY) === '1') sidebar.classList.add('sidebar-open');
    } catch (e) {}

    // Toggle button: open (names) / close (icons only)
    toggle.addEventListener('click', function () {
        var open = sidebar.classList.toggle('sidebar-open');
        try { localStorage.setItem(KEY, open ? '1' : '0'); } catch (e) {}
    });

    // On mobile, tapping a menu link collapses the sidebar so the page is visible
    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 800) {
                sidebar.classList.remove('sidebar-open');
                try { localStorage.setItem(KEY, '0'); } catch (e) {}
            }
        });
    });

    // Tapping "Additional Pages" while collapsed first expands the sidebar
    var dropdown = sidebar.querySelector('.sidebar-dropdown');
    if (dropdown) {
        dropdown.querySelector('summary').addEventListener('click', function (e) {
            if (window.innerWidth <= 800 && !sidebar.classList.contains('sidebar-open')) {
                e.preventDefault();
                sidebar.classList.add('sidebar-open');
                try { localStorage.setItem(KEY, '1'); } catch (e) {}
                dropdown.open = true;
            }
        });
    }
})();
</script>

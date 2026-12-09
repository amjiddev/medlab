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

    .medlab-sidebar h2 {
        text-align: center;
        margin: 0 0 35px;
        font-size: 25px;
        color: white;
    }

    .medlab-sidebar a {
        display: block;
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

    /* Dropdown */
    .sidebar-dropdown {
        margin-bottom: 7px;
    }

    .sidebar-dropdown summary {
        display: flex;
        justify-content: space-between;
        align-items: center;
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

    @media(max-width: 800px) {
        .medlab-sidebar {
            width: 100%;
            min-width: 100%;
            min-height: auto;
        }
    }
</style>

<aside class="medlab-sidebar">

    <h2>MEDLAB</h2>

    {{-- Dashboard --}}
    @if(Route::has('dashboard'))
        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            Dashboard
        </a>
    @endif

    {{-- Registration --}}
    @if(Route::has('registration.index'))
        <a href="{{ route('registration.index') }}"
           class="{{ request()->routeIs('registration.*') ? 'active' : '' }}">
            Registration
        </a>
    @endif

    {{-- Test Results --}}
    @if(Route::has('results.index'))
        <a href="{{ route('results.index') }}"
           class="{{ request()->routeIs('results.*') ? 'active' : '' }}">
            Test Results
        </a>
    @endif

    {{-- Patients --}}
    @if(Route::has('patients.index'))
        <a href="{{ route('patients.index') }}"
           class="{{ request()->routeIs('patients.*') ? 'active' : '' }}">
            Patients
        </a>
    @endif

    {{-- Test Management --}}
    @if(Route::has('tests.index'))
        <a href="{{ route('tests.index') }}"
           class="{{ request()->routeIs('tests.*') ? 'active' : '' }}">
            Test Management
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
            <span>Additional Pages</span>
            <span class="dropdown-arrow">▼</span>
        </summary>

        <div class="dropdown-links">

            {{-- Doctors --}}
            @if(Route::has('doctors.index'))
                <a href="{{ route('doctors.index') }}"
                   class="{{ request()->routeIs('doctors.*') ? 'active' : '' }}">
                    Doctors
                </a>
            @endif

            {{-- Report History --}}
            @if(Route::has('reports.history'))
                <a href="{{ route('reports.history') }}"
                   class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    Report History
                </a>
            @endif

            {{-- Payments --}}
            @if(Route::has('payments.index'))
                <a href="{{ route('payments.index') }}"
                   class="{{ request()->routeIs('payments.*') ? 'active' : '' }}">
                    Payments
                </a>
            @endif

            {{-- Activity Logs --}}
            @if(Route::has('activity-logs.index'))
                <a href="{{ route('activity-logs.index') }}"
                   class="{{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                    Activity Logs
                </a>
            @endif

            {{-- Laboratory Settings --}}
            @if(Route::has('settings.index'))
                <a href="{{ route('settings.index') }}"
                   class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    Laboratory Settings
                </a>
            @endif

            {{-- Home Page Settings --}}
            @if(Route::has('home-page-settings.index'))
                <a href="{{ route('home-page-settings.index') }}"
                   class="{{ request()->routeIs('home-page-settings.*') ? 'active' : '' }}">
                    Home Page Settings
                </a>
            @endif

        </div>
    </details>

    {{-- Logout --}}
    <form action="{{ route('logout') }}" method="POST" class="logout-form">
        @csrf
        <button type="submit">Logout</button>
    </form>

</aside>

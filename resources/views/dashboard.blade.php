<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | MedLab</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            display: flex;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #f4f7fa;
            color: #263b48;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 35px;
        }

        /* Topbar */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .topbar h1 {
            font-size: 27px;
            color: #173b4a;
        }

        /* Welcome Dropdown */
        .profile-dropdown {
            position: relative;
        }

        .profile-dropdown-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            background: #f1f9fa;
            border: 1px solid #087e8b;
            border-radius: 10px;
            color: #087e8b;
            font-size: 15px;
            cursor: pointer;
        }

        .profile-dropdown-btn:hover {
            background: #e2f3f5;
        }

        .profile-dropdown-btn .arrow {
            transition: transform .2s;
        }

        .profile-dropdown-btn.active .arrow {
            transform: rotate(180deg);
        }

        .profile-dropdown-menu {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 230px;
            background: white;
            border: 1px solid #e4ebef;
            border-radius: 10px;
            box-shadow: 0 8px 25px rgba(20,50,65,.13);
            padding: 7px;
            z-index: 1000;
            display: none;
        }

        .profile-dropdown-menu.show {
            display: block;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 7px;
            background: transparent;
            color: #344b57;
            text-decoration: none;
            font-size: 14px;
            text-align: left;
            cursor: pointer;
        }

        .dropdown-item:hover {
            background: #eef7f8;
            color: #087e8b;
        }

        .dropdown-item svg {
            width: 18px;
            height: 18px;
        }

        .dropdown-divider {
            height: 1px;
            background: #edf1f4;
            margin: 6px 4px;
        }

        .logout-item {
            color: #c03939;
        }

        .logout-item:hover {
            background: #fff0f0;
            color: #b42323;
        }

        /* Welcome Banner */
        .welcome {
            background: linear-gradient(110deg,#087e8b,#19a6a6);
            color: white;
            padding: 34px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .welcome h2 {
            font-size: 29px;
            margin-bottom: 10px;
        }

        .welcome p {
            font-size: 17px;
        }

        /* Statistics */
        .stats {
            display: grid;
            grid-template-columns: repeat(3,1fr);
            gap: 22px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 28px;
            border-radius: 15px;
            border: 1px solid #e4ebef;
        }

        .stat-card p {
            color: #82939d;
            font-size: 15px;
            margin-bottom: 18px;
        }

        .stat-card h2 {
            font-size: 32px;
            color: #173f50;
        }

        /* Registration Section */
        .section {
            background: white;
            padding: 25px;
            border-radius: 13px;
            overflow: hidden;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .section-header h3 {
            font-size: 19px;
            color: #173f50;
        }

        .per-page-form {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .per-page-form label {
            font-size: 13px;
            color: #64748b;
        }

        .per-page-form select {
            padding: 8px 28px 8px 10px;
            border: 1px solid #d8e0e7;
            border-radius: 6px;
            background: white;
            color: #263b48;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .recent-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        .recent-table th,
        .recent-table td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #edf1f4;
            font-size: 13px;
            white-space: nowrap;
        }

        .recent-table th {
            color: #71838d;
            background: #f8fafb;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            background: #e7f5ed;
            color: #23834b;
        }

        .empty-message {
            text-align: center !important;
            padding: 25px !important;
            color: #84939c !important;
        }

        .action-buttons {
            display: flex;
            gap: 7px;
        }

        .action-btn {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
        }

        .view-btn {
            background: #087e8b;
        }

        .print-btn {
            background: #475569;
        }

        /* Pagination */
        .pagination-wrapper {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 22px;
        }

        .page-link {
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            background: white;
            color: #475569;
            text-decoration: none;
            font-size: 13px;
        }

        .page-link:hover {
            background: #e8f5f5;
            border-color: #087e8b;
            color: #087e8b;
        }

        .page-link.active {
            background: #087e8b;
            border-color: #087e8b;
            color: white;
            font-weight: bold;
        }

        .page-link.disabled {
            color: #a0aab5;
            background: #f8fafc;
            pointer-events: none;
        }

        .page-dots {
            padding: 0 5px;
            color: #64748b;
        }

        .pagination-info {
            margin-right: 10px;
            color: #64748b;
            font-size: 13px;
        }

        /* Modal Overlay */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15,35,45,.58);
            display: none;
            justify-content: center;
            align-items: center;
            padding: 20px;
            z-index: 9999;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-box {
            width: 100%;
            max-width: 460px;
            max-height: 90vh;
            overflow-y: auto;
            background: white;
            border-radius: 14px;
            box-shadow: 0 15px 50px rgba(0,0,0,.2);
            animation: modalOpen .2s ease;
        }

        @keyframes modalOpen {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #edf1f4;
        }

        .modal-header h2 {
            font-size: 19px;
            color: #173f50;
        }

        .modal-close {
            width: 34px;
            height: 34px;
            border: none;
            border-radius: 7px;
            background: #f1f5f9;
            color: #475569;
            font-size: 23px;
            cursor: pointer;
        }

        .modal-close:hover {
            background: #fee2e2;
            color: #dc2626;
        }

        .modal-body {
            padding: 24px;
        }

        /* Profile Information Modal */
        .profile-information {
            text-align: center;
        }

        .profile-image-container {
            width: 105px;
            height: 105px;
            margin: 0 auto 16px;
            border-radius: 50%;
            overflow: hidden;
            background: #e4f3f5;
            border: 4px solid #e8f5f6;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-placeholder {
            font-size: 38px;
            font-weight: bold;
            color: #087e8b;
        }

        .profile-information h3 {
            font-size: 21px;
            color: #173f50;
            margin-bottom: 8px;
        }

        .profile-role {
            display: inline-block;
            padding: 7px 13px;
            background: #e7f5ed;
            color: #23834b;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 22px;
        }

        .profile-details {
            text-align: left;
            border: 1px solid #edf1f4;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 22px;
        }

        .profile-detail-row {
            padding: 14px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid #edf1f4;
        }

        .profile-detail-row:last-child {
            border-bottom: none;
        }

        .profile-detail-label {
            font-size: 12px;
            color: #82939d;
        }

        .profile-detail-value {
            font-size: 13px;
            color: #263b48;
            font-weight: bold;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .edit-profile-btn {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: #087e8b;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .edit-profile-btn:hover {
            background: #066b76;
        }

        /* Edit Form */
        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #344b57;
            margin-bottom: 7px;
        }

        .form-group input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d8e0e7;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
            color: #263b48;
        }

        .form-group input:focus {
            border-color: #087e8b;
            box-shadow: 0 0 0 3px rgba(8,126,139,.1);
        }

        .form-help {
            font-size: 12px;
            color: #82939d;
            line-height: 1.5;
            margin-bottom: 16px;
        }

        .form-divider {
            border: none;
            border-top: 1px solid #edf1f4;
            margin: 22px 0;
        }

        .password-input-wrapper {
            position: relative;
            width: 100%;
        }

        .password-input-wrapper input {
            padding-right: 45px !important;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #71838d;
            cursor: pointer;
            padding: 4px;
            display: flex;
            align-items: center;
        }

        .password-toggle:hover {
            color: #087e8b;
        }

        .password-toggle svg {
            width: 19px;
            height: 19px;
        }

        .image-upload {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .image-preview {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e8f5f6;
            background: #e4f3f5;
        }

        .image-upload input {
            border: none;
            padding: 0;
            font-size: 12px;
            max-width: 230px;
        }

        .form-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
        }

        .error-box {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 12px 14px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .success-box {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
            padding: 12px 14px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 8px;
        }

        .cancel-btn,
        .save-btn {
            padding: 11px 17px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }

        .cancel-btn {
            background: #f1f5f9;
            color: #475569;
        }

        .save-btn {
            background: #087e8b;
            color: white;
        }

        .save-btn:hover {
            background: #066b76;
        }

        @media(max-width: 900px) {
            .stats {
                grid-template-columns: repeat(2,1fr);
            }
        }

        @media(max-width: 800px) {
            .main {
                padding: 18px;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 500px) {
            .topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .profile-dropdown {
                align-self: flex-end;
            }

            .section-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .pagination-wrapper {
                justify-content: center;
            }

            .pagination-info {
                width: 100%;
                text-align: center;
                margin: 0 0 8px;
            }

            .modal-overlay {
                padding: 12px;
            }

            .modal-header,
            .modal-body {
                padding: 18px;
            }

            .modal-footer button {
                flex: 1;
            }
        }
    </style>
</head>

<body>

    @include('layouts.admin-sidebar')

    <main class="main">

        {{-- Topbar --}}
        <header class="topbar">

            <h1>Dashboard</h1>

            <div class="profile-dropdown" id="profileDropdown">

                <button
                    type="button"
                    class="profile-dropdown-btn"
                    id="profileDropdownBtn"
                    onclick="toggleProfileDropdown()"
                    aria-expanded="false"
                >
                    <span>Welcome, {{ Auth::user()->name }}</span>

                    <svg class="arrow" width="15" height="15"
                         viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <div class="profile-dropdown-menu" id="profileDropdownMenu">

                    <button
                        type="button"
                        class="dropdown-item"
                        onclick="openProfileModal()"
                    >
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                        </svg>
                        Admin Profile
                    </button>

                    <a href="{{ url('/') }}" target="_blank" class="dropdown-item">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M2 12h20"/>
                            <path d="M12 2a15 15 0 0 1 0 20"/>
                            <path d="M12 2a15 15 0 0 0 0 20"/>
                        </svg>
                        Visit Website
                    </a>

                    <div class="dropdown-divider"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="dropdown-item logout-item">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                <path d="M16 17l5-5-5-5"/>
                                <path d="M21 12H9"/>
                            </svg>
                            Logout
                        </button>
                    </form>

                </div>

            </div>

        </header>

        {{-- Welcome Banner --}}
        <section class="welcome">
            <h2>Welcome to MedLab!</h2>
            <p>Manage your laboratory operations from one place.</p>
        </section>

        {{-- Dashboard Statistics --}}
        <section class="stats">

            <div class="stat-card">
                <p>Total Patients</p>
                <h2>{{ number_format($stats['totalPatients']) }}</h2>
            </div>

            <div class="stat-card">
                <p>Today's Registrations</p>
                <h2>{{ number_format($stats['todayRegistrations']) }}</h2>
            </div>

            <div class="stat-card">
                <p>Pending Tests</p>
                <h2>{{ number_format($stats['pendingTests']) }}</h2>
            </div>

            <div class="stat-card">
                <p>Completed Tests</p>
                <h2>{{ number_format($stats['completedTests']) }}</h2>
            </div>

            <div class="stat-card">
                <p>Today's Revenue</p>
                <h2>Rs. {{ number_format($stats['todayRevenue'], 2) }}</h2>
            </div>

            <div class="stat-card">
                <p>Total Doctors</p>
                <h2>{{ number_format($stats['totalDoctors']) }}</h2>
            </div>

        </section>

        {{-- Recent Registrations --}}
        <section class="section">

            <div class="section-header">

                <h3>Recent Patient Registrations</h3>

                <form method="GET" action="{{ url()->current() }}" class="per-page-form">

                    <label for="per_page">Show per page:</label>

                    <select name="per_page" id="per_page" onchange="this.form.submit()">
                        <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                    </select>

                </form>

            </div>

            <div class="table-wrapper">

                <table class="recent-table">

                    <thead>
                        <tr>
                            <th>Visit ID</th>
                            <th>Patient Name</th>
                            <th>Doctor</th>
                            <th>Registration Date</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($recentRegistrations as $visit)

                            <tr>
                                <td>{{ $visit->visit_code }}</td>
                                <td>{{ $visit->patient->name ?? 'N/A' }}</td>
                                <td>{{ $visit->doctor->name ?? 'N/A' }}</td>

                                <td>
                                    {{ $visit->registration_date
                                        ? \Carbon\Carbon::parse($visit->registration_date)->format('d M Y')
                                        : 'N/A' }}
                                </td>

                                <td>Rs. {{ number_format($visit->total_amount, 2) }}</td>

                                <td>
                                    <span class="status">
                                        {{ ucfirst($visit->visit_status ?? 'Pending') }}
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a
                                            href="{{ route('registration.slip', $visit->id) }}"
                                            target="_blank"
                                            class="action-btn view-btn"
                                        >
                                            View Slip
                                        </a>

                                        <a
                                            href="{{ route('registration.slip', $visit->id) }}"
                                            target="_blank"
                                            class="action-btn print-btn"
                                        >
                                            Print
                                        </a>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="empty-message">
                                    No patient registrations found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            @if($recentRegistrations->hasPages())

                @php
                    $currentPage = $recentRegistrations->currentPage();
                    $lastPage = $recentRegistrations->lastPage();
                    $startPage = max(1, $currentPage - 1);
                    $endPage = min($lastPage, $currentPage + 1);
                @endphp

                <div class="pagination-wrapper">

                    <div class="pagination-info">
                        Showing <strong>{{ $recentRegistrations->firstItem() }}</strong>
                        to <strong>{{ $recentRegistrations->lastItem() }}</strong>
                        of <strong>{{ $recentRegistrations->total() }}</strong> results
                    </div>

                    @if($recentRegistrations->onFirstPage())
                        <span class="page-link disabled">Previous</span>
                    @else
                        <a href="{{ $recentRegistrations->previousPageUrl() }}"
                           class="page-link">Previous</a>
                    @endif

                    @if($startPage > 1)

                        <a href="{{ $recentRegistrations->url(1) }}" class="page-link">1</a>

                        @if($startPage > 2)
                            <span class="page-dots">...</span>
                        @endif

                    @endif

                    @for($page = $startPage; $page <= $endPage; $page++)

                        @if($page == $currentPage)
                            <span class="page-link active">{{ $page }}</span>
                        @else
                            <a href="{{ $recentRegistrations->url($page) }}"
                               class="page-link">{{ $page }}</a>
                        @endif

                    @endfor

                    @if($endPage < $lastPage)

                        @if($endPage < $lastPage - 1)
                            <span class="page-dots">...</span>
                        @endif

                        <a href="{{ $recentRegistrations->url($lastPage) }}"
                           class="page-link">{{ $lastPage }}</a>

                    @endif

                    @if($recentRegistrations->hasMorePages())
                        <a href="{{ $recentRegistrations->nextPageUrl() }}"
                           class="page-link">Next</a>
                    @else
                        <span class="page-link disabled">Next</span>
                    @endif

                </div>

            @endif

        </section>

    </main>

    {{-- FIRST MODAL: ADMIN PROFILE INFORMATION --}}
    <div class="modal-overlay" id="profileViewOverlay" onclick="closeProfileView(event)">

        <div class="modal-box" onclick="event.stopPropagation()">

            <div class="modal-header">
                <h2>Admin Profile</h2>

                <button type="button" class="modal-close"
                        onclick="closeProfileView()">&times;</button>
            </div>

            <div class="modal-body">

                @if(session('profile_success'))
                    <div class="success-box">
                        {{ session('profile_success') }}
                    </div>
                @endif

                <div class="profile-information">

                    <div class="profile-image-container">

                        @if(Auth::user()->profile_image)
                            <img
                                src="{{ asset('storage/' . Auth::user()->profile_image) }}"
                                alt="Admin Profile Image"
                            >
                        @else
                            <span class="profile-placeholder">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                        @endif

                    </div>

                    <h3>{{ Auth::user()->name }}</h3>

                    <span class="profile-role">
                        Laboratory Administrator
                    </span>

                </div>

                <div class="profile-details">

                    <div class="profile-detail-row">
                        <span class="profile-detail-label">Admin Name</span>
                        <span class="profile-detail-value">
                            {{ Auth::user()->name }}
                        </span>
                    </div>

                    <div class="profile-detail-row">
                        <span class="profile-detail-label">Role</span>
                        <span class="profile-detail-value">
                            Laboratory Administrator
                        </span>
                    </div>

                    <div class="profile-detail-row">
                        <span class="profile-detail-label">Email Address</span>
                        <span class="profile-detail-value">
                            {{ Auth::user()->email }}
                        </span>
                    </div>

                </div>

                <button
                    type="button"
                    class="edit-profile-btn"
                    onclick="openEditProfileModal()"
                >
                    Edit Profile
                </button>

            </div>

        </div>

    </div>

    {{-- SECOND MODAL: EDIT ADMIN PROFILE --}}
    <div class="modal-overlay" id="editProfileOverlay" onclick="closeEditProfile(event)">

        <div class="modal-box" onclick="event.stopPropagation()">

            <div class="modal-header">

                <h2>Edit Admin Profile</h2>

                <button type="button" class="modal-close"
                        onclick="closeEditProfile()">&times;</button>

            </div>

            <div class="modal-body">

                @if($errors->any())

                    <div class="error-box">
                        <strong>Please correct the following errors:</strong>

                        <ul style="padding-left:18px; margin-top:7px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>

                @endif

                <form
                    action="{{ route('profile.update') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    @csrf
                    @method('PUT')

                    {{-- Profile Image --}}
                    <div class="form-group">

                        <label>Profile Image</label>

                        <div class="image-upload">

                            @if(Auth::user()->profile_image)
                                <img
                                    id="profileImagePreview"
                                    class="image-preview"
                                    src="{{ asset('storage/' . Auth::user()->profile_image) }}"
                                    alt="Profile Preview"
                                >
                            @else
                                <img
                                    id="profileImagePreview"
                                    class="image-preview"
                                    src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23e4f3f5'/%3E%3Ctext x='50' y='62' font-size='42' text-anchor='middle' fill='%23087e8b'%3E{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}%3C/text%3E%3C/svg%3E"
                                    alt="Profile Preview"
                                >
                            @endif

                            <input
                                type="file"
                                name="profile_image"
                                id="profile_image"
                                accept=".jpg,.jpeg,.png,.webp"
                                onchange="previewProfileImage(event)"
                            >

                        </div>

                        <p class="form-help">
                            JPG, JPEG, PNG or WEBP. Maximum size 2MB.
                        </p>

                        @error('profile_image')
                            <div class="form-error">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- Admin Name --}}
                    <div class="form-group">

                        <label for="name">Admin Name</label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', Auth::user()->name) }}"
                            placeholder="Enter admin name"
                            required
                        >

                        @error('name')
                            <div class="form-error">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- Email --}}
                    <div class="form-group">

                        <label for="email">Email Address</label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email', Auth::user()->email) }}"
                            placeholder="Enter email address"
                            required
                        >

                        @error('email')
                            <div class="form-error">{{ $message }}</div>
                        @enderror

                    </div>

                    <hr class="form-divider">

                    <h3 style="font-size:15px;color:#173f50;margin-bottom:12px;">
                        Change Password
                    </h3>

                    <p class="form-help">
                        Leave these fields empty if you do not want to change your password.
                        Current password is required when setting a new password.
                    </p>

                    {{-- Current Password --}}
                    <div class="form-group">

                        <label for="current_password">Current Password</label>

                        <div class="password-input-wrapper">

                            <input
                                type="password"
                                name="current_password"
                                id="current_password"
                                placeholder="Enter current password"
                                autocomplete="current-password"
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                onclick="togglePassword('current_password',this)"
                                aria-label="Show password"
                            >
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>

                        </div>

                        @error('current_password')
                            <div class="form-error">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- New Password --}}
                    <div class="form-group">

                        <label for="new_password">New Password</label>

                        <div class="password-input-wrapper">

                            <input
                                type="password"
                                name="new_password"
                                id="new_password"
                                placeholder="Enter new password"
                                autocomplete="new-password"
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                onclick="togglePassword('new_password',this)"
                                aria-label="Show password"
                            >
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>

                        </div>

                        @error('new_password')
                            <div class="form-error">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- Confirm Password --}}
                    <div class="form-group">

                        <label for="new_password_confirmation">
                            Confirm New Password
                        </label>

                        <div class="password-input-wrapper">

                            <input
                                type="password"
                                name="new_password_confirmation"
                                id="new_password_confirmation"
                                placeholder="Confirm new password"
                                autocomplete="new-password"
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                onclick="togglePassword('new_password_confirmation',this)"
                                aria-label="Show password"
                            >
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button
                            type="button"
                            class="cancel-btn"
                            onclick="closeEditProfile()"
                        >
                            Cancel
                        </button>

                        <button type="submit" class="save-btn">
                            Save Changes
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <script>

        const dropdownMenu = document.getElementById('profileDropdownMenu');
        const dropdownButton = document.getElementById('profileDropdownBtn');

        const profileViewOverlay = document.getElementById('profileViewOverlay');
        const editProfileOverlay = document.getElementById('editProfileOverlay');

        // Dropdown
        function toggleProfileDropdown() {

            const isOpen = dropdownMenu.classList.toggle('show');

            dropdownButton.classList.toggle('active', isOpen);

            dropdownButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

        }

        function closeProfileDropdown() {

            dropdownMenu.classList.remove('show');

            dropdownButton.classList.remove('active');

            dropdownButton.setAttribute('aria-expanded', 'false');

        }

        // First Modal: View Profile
        function openProfileModal() {

            closeProfileDropdown();

            editProfileOverlay.classList.remove('active');

            profileViewOverlay.classList.add('active');

            document.body.style.overflow = 'hidden';

        }

        function closeProfileView(event) {

            if (event && event.target !== profileViewOverlay) return;

            profileViewOverlay.classList.remove('active');

            document.body.style.overflow = '';

        }

        // Second Modal: Edit Profile
        function openEditProfileModal() {

            profileViewOverlay.classList.remove('active');

            editProfileOverlay.classList.add('active');

            document.body.style.overflow = 'hidden';

        }

        function closeEditProfile(event) {

            if (event && event.target !== editProfileOverlay) return;

            editProfileOverlay.classList.remove('active');

            document.body.style.overflow = '';

        }

        // Image Preview
        function previewProfileImage(event) {

            const file = event.target.files[0];

            if (!file) return;

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Please select a JPG, PNG or WEBP image.');
                event.target.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Image size must not exceed 2MB.');
                event.target.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function(e) {
                document.getElementById('profileImagePreview').src = e.target.result;
            };

            reader.readAsDataURL(file);

        }

        // Password Show / Hide
        function togglePassword(inputId, button) {

            const input = document.getElementById(inputId);

            if (!input) return;

            if (input.type === 'password') {

                input.type = 'text';

                button.innerHTML = `
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3l18 18"/>
                        <path d="M10.6 10.6a2 2 0 002.8 2.8"/>
                        <path d="M9.9 5.2A10.8 10.8 0 0112 5c6.5 0 10 7 10 7a15.5 15.5 0 01-3 3.8"/>
                        <path d="M6.6 6.6C3.6 8.3 2 12 2 12s3.5 7 10 7c1.4 0 2.7-.3 3.8-.8"/>
                    </svg>
                `;

                button.setAttribute('aria-label', 'Hide password');

            } else {

                input.type = 'password';

                button.innerHTML = `
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                `;

                button.setAttribute('aria-label', 'Show password');

            }

        }

        // Close Dropdown on Outside Click
        document.addEventListener('click', function(event) {

            const dropdown = document.getElementById('profileDropdown');

            if (!dropdown.contains(event.target)) {
                closeProfileDropdown();
            }

        });

        // Escape Key
        document.addEventListener('keydown', function(event) {

            if (event.key === 'Escape') {

                closeProfileDropdown();

                profileViewOverlay.classList.remove('active');

                editProfileOverlay.classList.remove('active');

                document.body.style.overflow = '';

            }

        });

        // Automatically open Edit Modal after validation errors
        @if($errors->any())
            openEditProfileModal();
        @elseif(session('profile_success'))
            openProfileModal();
        @endif

    </script>

</body>
</html>

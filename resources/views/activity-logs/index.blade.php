<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs | MedLab</title>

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
            background: #f1f5f9;
            color: #1e293b;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
            flex-wrap: wrap;
        }

        h1 {
            margin: 0;
            font-size: 27px;
        }

        .subtitle {
            color: #64748b;
            margin-top: 7px;
            font-size: 14px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        .summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .summary-label {
            color: #64748b;
            font-size: 14px;
        }

        .summary-value {
            font-size: 29px;
            font-weight: bold;
            margin-top: 12px;
            color: #0f766e;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 14px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 13px;
            background: white;
        }

        .filter-actions {
            display: flex;
            gap: 9px;
            margin-top: 17px;
        }

        .btn {
            padding: 10px 17px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-primary {
            background: #087e8b;
            color: white;
        }

        .btn-light {
            background: #e2e8f0;
            color: #334155;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            text-align: left;
            padding: 14px 12px;
            white-space: nowrap;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
            vertical-align: top;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            background: #e0f2fe;
            color: #0369a1;
        }

        .module-badge {
            background: #ccfbf1;
            color: #0f766e;
        }

        .muted {
            color: #64748b;
            font-size: 12px;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748b;
        }

        /* Table Top Controls */
        .table-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 17px;
            flex-wrap: wrap;
        }

        .table-top h3 {
            margin: 0;
        }

        .per-page-form {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .per-page-form label {
            margin: 0;
            color: #64748b;
            font-size: 12px;
            white-space: nowrap;
        }

        .per-page-form select {
            width: 85px;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
        }

        /* Custom Pagination */
        .pagination-wrapper {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-top: 22px;
            padding-top: 17px;
            border-top: 1px solid #e2e8f0;
        }

        .pagination {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 5px;
        }

        .pagination a,
        .pagination span {
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            background: #ffffff;
            color: #475569;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
        }

        .pagination a:hover {
            background: #e6f4f4;
            border-color: #087e8b;
            color: #087e8b;
        }

        .pagination .active {
            background: #087e8b;
            border-color: #087e8b;
            color: #ffffff;
        }

        .pagination .disabled {
            color: #a0aec0;
            background: #f8fafc;
            cursor: not-allowed;
        }

        .pagination .dots {
            border: none;
            background: transparent;
            min-width: 20px;
        }

        @media(max-width: 1100px) {
            .filter-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 800px) {
            body {
                flex-direction: column;
            }

            .main {
                padding: 18px;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 22px;
            }
        }

        @media(max-width: 600px) {
            .table-top {
                align-items: flex-start;
            }

            .pagination-wrapper {
                justify-content: center;
            }

            .pagination {
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    {{-- Shared Admin Sidebar --}}
    @include('layouts.admin-sidebar')

    <main class="main">

        <div class="page-header">
            <div>
                <h1>Activity Logs</h1>
                <div class="subtitle">
                    Monitor and review administrative activities.
                </div>
            </div>
        </div>

        {{-- Total Activities --}}
        <div class="card">
            <div class="summary">
                <div>
                    <div class="summary-label">
                        Total Activities (All Records)
                    </div>

                    <div class="summary-value">
                        {{ number_format(\App\Models\ActivityLog::count()) }}
                    </div>
                </div>

                <div style="font-size:35px;">📋</div>
            </div>
        </div>

        {{-- Activity Filters --}}
        <div class="card">

            <h3 style="margin-top:0;">Filter Activities</h3>

            <form method="GET" action="{{ route('activity-logs.index') }}">

                <div class="filter-grid">

                    <div>
                        <label>Search</label>

                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="User, description, IP..."
                        >
                    </div>

                    <div>
                        <label>Action</label>

                        <select name="action">
                            <option value="">All Actions</option>

                            @foreach($actions as $item)
                                <option
                                    value="{{ $item }}"
                                    {{ $action === $item ? 'selected' : '' }}
                                >
                                    {{ ucfirst($item) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>Module</label>

                        <select name="module">
                            <option value="">All Modules</option>

                            @foreach($modules as $item)
                                <option
                                    value="{{ $item }}"
                                    {{ $module === $item ? 'selected' : '' }}
                                >
                                    {{ $item }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>From Date</label>

                        <input
                            type="date"
                            name="date_from"
                            value="{{ $dateFrom }}"
                        >
                    </div>

                    <div>
                        <label>To Date</label>

                        <input
                            type="date"
                            name="date_to"
                            value="{{ $dateTo }}"
                        >
                    </div>

                </div>

                <div class="filter-actions">

                    <button type="submit" class="btn btn-primary">
                        Apply Filters
                    </button>

                    <a
                        href="{{ route('activity-logs.index') }}"
                        class="btn btn-light"
                    >
                        Reset
                    </a>

                </div>

            </form>
        </div>

        {{-- Activity History --}}
        <div class="card">

            {{-- Table Heading and Per Page Dropdown --}}
            <div class="table-top">

                <h3>Activity History</h3>

                <form
                    method="GET"
                    action="{{ route('activity-logs.index') }}"
                    class="per-page-form"
                >

                    {{-- Preserve existing filters --}}
                    <input type="hidden" name="search" value="{{ $search }}">
                    <input type="hidden" name="action" value="{{ $action }}">
                    <input type="hidden" name="module" value="{{ $module }}">
                    <input type="hidden" name="date_from" value="{{ $dateFrom }}">
                    <input type="hidden" name="date_to" value="{{ $dateTo }}">

                    <label for="per_page">Show per page:</label>

                    <select
                        name="per_page"
                        id="per_page"
                        onchange="this.form.submit()"
                    >
                        <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                    </select>

                </form>

            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Module</th>
                            <th>Description</th>
                            <th>IP Address</th>
                            <th>Date & Time</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($activities as $activity)

                            <tr>

                                <td>
                                    {{ $activities->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    @if($activity->user)

                                        <strong>
                                            {{ $activity->user->name }}
                                        </strong>

                                        <div class="muted">
                                            {{ $activity->user->email }}
                                        </div>

                                    @else

                                        <span class="muted">
                                            System / Guest
                                        </span>

                                    @endif
                                </td>

                                <td>
                                    <span class="badge">
                                        {{ ucfirst($activity->action) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge module-badge">
                                        {{ $activity->module }}
                                    </span>
                                </td>

                                <td>
                                    {{ $activity->description }}
                                </td>

                                <td>
                                    {{ $activity->ip_address ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $activity->created_at->format('d M Y') }}

                                    <div class="muted">
                                        {{ $activity->created_at->format('h:i A') }}
                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="empty">
                                    No activity records found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Custom Bottom Right Pagination --}}
            @if($activities->hasPages())

                @php
                    $currentPage = $activities->currentPage();
                    $lastPage = $activities->lastPage();

                    $startPage = max(1, $currentPage - 1);
                    $endPage = min($lastPage, $currentPage + 1);
                @endphp

                <div class="pagination-wrapper">

                    <div class="pagination">

                        {{-- Previous --}}
                        @if($activities->onFirstPage())

                            <span class="disabled">Previous</span>

                        @else

                            <a href="{{ $activities->previousPageUrl() }}">
                                Previous
                            </a>

                        @endif

                        {{-- First Page --}}
                        @if($startPage > 1)

                            <a href="{{ $activities->url(1) }}">1</a>

                            @if($startPage > 2)
                                <span class="dots">...</span>
                            @endif

                        @endif

                        {{-- Middle Pages --}}
                        @for($page = $startPage; $page <= $endPage; $page++)

                            @if($page == $currentPage)

                                <span class="active">{{ $page }}</span>

                            @else

                                <a href="{{ $activities->url($page) }}">
                                    {{ $page }}
                                </a>

                            @endif

                        @endfor

                        {{-- Last Page --}}
                        @if($endPage < $lastPage)

                            @if($endPage < $lastPage - 1)
                                <span class="dots">...</span>
                            @endif

                            <a href="{{ $activities->url($lastPage) }}">
                                {{ $lastPage }}
                            </a>

                        @endif

                        {{-- Next --}}
                        @if($activities->hasMorePages())

                            <a href="{{ $activities->nextPageUrl() }}">
                                Next
                            </a>

                        @else

                            <span class="disabled">Next</span>

                        @endif

                    </div>

                </div>

            @endif

        </div>

    </main>

</body>
</html>

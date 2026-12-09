<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report History | MedLab</title>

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
            background: #f3f6fa;
            color: #263445;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 27px;
            margin-bottom: 7px;
        }

        .header p {
            color: #718096;
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            margin-bottom: 22px;
        }

        .card h2 {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .filters {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto auto;
            gap: 12px;
            align-items: end;
        }

        .field label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .field input,
        .field select {
            width: 100%;
            padding: 11px;
            border: 1px solid #dce3ea;
            border-radius: 6px;
            font-size: 13px;
        }

        button {
            border: none;
            cursor: pointer;
            border-radius: 6px;
            padding: 11px 16px;
            background: #087f8c;
            color: white;
            font-weight: bold;
        }

        .reset {
            background: #64748b;
            color: white;
            text-decoration: none;
            padding: 11px 16px;
            border-radius: 6px;
            font-size: 13px;
            text-align: center;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #edf0f3;
            font-size: 13px;
        }

        th {
            background: #f7f9fb;
            color: #526273;
        }

        .status {
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            background: #fff2d8;
            color: #996500;
        }

        .status.completed,
        .status.verified {
            background: #e1f7e9;
            color: #176b38;
        }

        .status.processing {
            background: #e5f2ff;
            color: #1765a5;
        }

        .view-btn,
        .report-btn {
            display: inline-block;
            text-decoration: none;
            padding: 8px 11px;
            border-radius: 5px;
            font-size: 12px;
            margin: 2px;
        }

        .view-btn {
            background: #e5f2ff;
            color: #1765a5;
        }

        .report-btn {
            background: #e1f7e9;
            color: #176b38;
        }

        .pending-text {
            display: inline-block;
            color: #996500;
            font-size: 11px;
            padding: 7px;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #718096;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        /* Records header and per-page dropdown */
        .records-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .records-header h2 {
            margin-bottom: 0;
        }

        .per-page-form {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .per-page-form label {
            font-size: 13px;
            color: #526273;
        }

        .per-page-form select {
            padding: 9px 12px;
            border: 1px solid #dce3ea;
            border-radius: 6px;
            background: white;
            color: #263445;
            cursor: pointer;
            font-size: 13px;
        }

        /* Custom pagination */
        .pagination-wrapper {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 22px;
        }

        .page-link {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-width: 36px;
            height: 36px;
            padding: 0 12px;
            border: 1px solid #dce3ea;
            border-radius: 6px;
            background: #fff;
            color: #334155;
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .page-link:hover {
            background: #f1f5f9;
            border-color: #087f8c;
            color: #087f8c;
        }

        .page-link.active {
            background: #087f8c;
            color: #fff;
            border-color: #087f8c;
            font-weight: bold;
        }

        .page-link.disabled {
            color: #a0aab5;
            background: #f5f7f9;
            border-color: #e5e9ee;
            cursor: not-allowed;
        }

        .page-dots {
            padding: 0 5px;
            color: #718096;
        }

        @media(max-width: 1100px) {
            .filters {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 800px) {
            body {
                flex-direction: column;
            }

            .main {
                width: 100%;
                padding: 18px;
            }
        }

        @media(max-width: 600px) {
            .filters {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 16px;
            }

            .header h1 {
                font-size: 23px;
            }

            .records-header {
                align-items: flex-start;
            }

            .pagination-wrapper {
                justify-content: center;
            }

            .page-link {
                min-width: 32px;
                height: 34px;
                padding: 0 9px;
            }
        }
    </style>
</head>

<body>

    {{-- Shared Admin Sidebar --}}
    @include('layouts.admin-sidebar')

    <main class="main">

        <div class="header">
            <h1>Report History</h1>
            <p>Search and review patient registration and laboratory test history.</p>
        </div>

        @if(session('success'))
            <div class="alert-error" style="background:#dcfce7;color:#166534;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->has('report'))
            <div class="alert-error">
                {{ $errors->first('report') }}
            </div>
        @endif

        {{-- Search and Filters --}}
        <section class="card">

            <h2>Search & Filters</h2>

            <form action="{{ route('reports.history') }}" method="GET">

                {{-- Preserve per-page selection --}}
                <input type="hidden" name="per_page" value="{{ $perPage ?? 10 }}">

                <div class="filters">

                    <div class="field">
                        <label>Search Patient / Visit / Doctor / Test</label>

                        <input
                            type="text"
                            name="search"
                            value="{{ $search ?? '' }}"
                            placeholder="Patient name, ID, visit ID, doctor or test"
                        >
                    </div>

                    <div class="field">
                        <label>From Date</label>

                        <input
                            type="date"
                            name="date_from"
                            value="{{ $dateFrom ?? '' }}"
                        >
                    </div>

                    <div class="field">
                        <label>To Date</label>

                        <input
                            type="date"
                            name="date_to"
                            value="{{ $dateTo ?? '' }}"
                        >
                    </div>

                    <div class="field">
                        <label>Visit Status</label>

                        <select name="status">

                            <option value="">All Statuses</option>

                            <option value="pending"
                                {{ ($status ?? '') === 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="processing"
                                {{ ($status ?? '') === 'processing' ? 'selected' : '' }}>
                                Processing
                            </option>

                            <option value="completed"
                                {{ ($status ?? '') === 'completed' ? 'selected' : '' }}>
                                Completed
                            </option>

                            <option value="verified"
                                {{ ($status ?? '') === 'verified' ? 'selected' : '' }}>
                                Verified
                            </option>

                        </select>
                    </div>

                    <button type="submit">
                        Search
                    </button>

                    <a href="{{ route('reports.history') }}" class="reset">
                        Reset
                    </a>

                </div>

            </form>

        </section>

        {{-- Patient Visit Records --}}
        <section class="card">

            <div class="records-header">

                <h2>Patient Visit Records</h2>

                {{-- Per Page Dropdown --}}
                <form
                    action="{{ route('reports.history') }}"
                    method="GET"
                    class="per-page-form"
                >

                    {{-- Preserve all active filters --}}
                    <input type="hidden" name="search" value="{{ $search ?? '' }}">

                    <input type="hidden" name="date_from" value="{{ $dateFrom ?? '' }}">

                    <input type="hidden" name="date_to" value="{{ $dateTo ?? '' }}">

                    <input type="hidden" name="status" value="{{ $status ?? '' }}">

                    <label for="per_page">Show per page:</label>

                    <select
                        name="per_page"
                        id="per_page"
                        onchange="this.form.submit()"
                    >
                        <option value="10" {{ ($perPage ?? 10) == 10 ? 'selected' : '' }}>
                            10
                        </option>

                        <option value="25" {{ ($perPage ?? 10) == 25 ? 'selected' : '' }}>
                            25
                        </option>

                        <option value="50" {{ ($perPage ?? 10) == 50 ? 'selected' : '' }}>
                            50
                        </option>

                        <option value="100" {{ ($perPage ?? 10) == 100 ? 'selected' : '' }}>
                            100
                        </option>
                    </select>

                </form>

            </div>

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>Visit ID</th>
                            <th>Patient ID</th>
                            <th>Patient Name</th>
                            <th>Doctor</th>
                            <th>Registration Date</th>
                            <th>Tests</th>
                            <th>Total Amount</th>
                            <th>Balance</th>
                            <th>Payment</th>
                            <th>Visit Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($visits as $visit)

                            <tr>

                                <td>{{ $visit->visit_code }}</td>

                                <td>
                                    {{ $visit->patient?->patient_code ?? '-' }}
                                </td>

                                <td>
                                    {{ $visit->patient?->name ?? 'Patient unavailable' }}
                                </td>

                                <td>
                                    {{ $visit->doctor?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($visit->registration_date)->format('d M Y') }}
                                </td>

                                <td>
                                    @foreach($visit->visitTests as $visitTest)
                                        <div>
                                            {{ $visitTest->test?->name ?? 'Test unavailable' }}
                                        </div>
                                    @endforeach
                                </td>

                                <td>
                                    Rs. {{ number_format($visit->total_amount, 2) }}
                                </td>

                                <td>
                                    Rs. {{ number_format($visit->remaining_balance, 2) }}
                                </td>

                                <td>
                                    {{ ucfirst($visit->payment_status) }}
                                </td>

                                <td>
                                    <span class="status {{ strtolower($visit->visit_status) }}">
                                        {{ ucfirst($visit->visit_status) }}
                                    </span>
                                </td>

                                <td>

                                    <a
                                        href="{{ route('registration.slip', $visit->id) }}"
                                        target="_blank"
                                        class="view-btn"
                                    >
                                        View Slip
                                    </a>

                                    @if($visit->visit_status === 'completed')

                                        <a
                                            href="{{ route('reports.show', $visit->id) }}"
                                            target="_blank"
                                            class="report-btn"
                                        >
                                            View Report
                                        </a>

                                    @else

                                        <span class="pending-text">
                                            Report Pending
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="11" class="empty">
                                    No patient visit records found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Custom Pagination --}}
            @if($visits->hasPages())

                @php
                    $currentPage = $visits->currentPage();
                    $lastPage = $visits->lastPage();

                    $startPage = max(1, $currentPage - 1);
                    $endPage = min($lastPage, $currentPage + 1);
                @endphp

                <div class="pagination-wrapper">

                    {{-- Previous Button --}}
                    @if($visits->onFirstPage())

                        <span class="page-link disabled">
                            Previous
                        </span>

                    @else

                        <a
                            href="{{ $visits->previousPageUrl() }}"
                            class="page-link"
                        >
                            Previous
                        </a>

                    @endif

                    {{-- First Page --}}
                    @if($startPage > 1)

                        <a
                            href="{{ $visits->url(1) }}"
                            class="page-link"
                        >
                            1
                        </a>

                        @if($startPage > 2)
                            <span class="page-dots">...</span>
                        @endif

                    @endif

                    {{-- Numbered Pages --}}
                    @for($page = $startPage; $page <= $endPage; $page++)

                        @if($page == $currentPage)

                            <span class="page-link active">
                                {{ $page }}
                            </span>

                        @else

                            <a
                                href="{{ $visits->url($page) }}"
                                class="page-link"
                            >
                                {{ $page }}
                            </a>

                        @endif

                    @endfor

                    {{-- Last Page --}}
                    @if($endPage < $lastPage)

                        @if($endPage < $lastPage - 1)
                            <span class="page-dots">...</span>
                        @endif

                        <a
                            href="{{ $visits->url($lastPage) }}"
                            class="page-link"
                        >
                            {{ $lastPage }}
                        </a>

                    @endif

                    {{-- Next Button --}}
                    @if($visits->hasMorePages())

                        <a
                            href="{{ $visits->nextPageUrl() }}"
                            class="page-link"
                        >
                            Next
                        </a>

                    @else

                        <span class="page-link disabled">
                            Next
                        </span>

                    @endif

                </div>

            @endif

        </section>

    </main>

</body>
</html>

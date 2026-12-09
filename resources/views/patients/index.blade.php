<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Records | MedLab</title>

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
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 26px;
        }

        .admin {
            background: white;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 14px;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e7edf1;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 8px;
        }

        .section-header h3 {
            margin: 0;
        }

        .description {
            color: #84939c;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .alert-success {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 7px;
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            font-size: 13px;
        }

        .per-page-form {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .per-page-form label {
            font-size: 13px;
            color: #64748b;
            white-space: nowrap;
        }

        .per-page-form select {
            padding: 8px 28px 8px 10px;
            border: 1px solid #d8e0e7;
            border-radius: 6px;
            background: white;
            color: #263b48;
            font-size: 13px;
            cursor: pointer;
            outline: none;
        }

        .per-page-form select:focus {
            border-color: #087e8b;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 22px;
        }

        .search-input {
            flex: 1;
            min-width: 0;
            padding: 13px;
            border: 1px solid #dbe4e9;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
        }

        .search-input:focus {
            border-color: #087e8b;
        }

        .search-btn {
            padding: 13px 22px;
            background: #087e8b;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }

        .search-btn:hover {
            background: #066671;
        }

        .reset-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 13px 18px;
            background: #64748b;
            color: white;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
        }

        .reset-btn:hover {
            background: #475569;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 980px;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #edf1f4;
            font-size: 13px;
            white-space: nowrap;
        }

        th {
            background: #f8fafb;
            color: #71838d;
        }

        td {
            color: #344b57;
        }

        .patient-id {
            color: #087e8b;
            font-weight: bold;
        }

        .visit-count {
            display: inline-block;
            background: #e7f5f5;
            color: #087e8b;
            padding: 6px 10px;
            border-radius: 15px;
            font-size: 11px;
        }

        .history-btn {
            display: inline-block;
            background: #087e8b;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            white-space: nowrap;
        }

        .history-btn:hover {
            background: #066671;
        }

        /* Action Icons */
        .action-cell {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .icon-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            transition: 0.2s ease;
        }

        .icon-btn svg {
            width: 17px;
            height: 17px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .edit-btn {
            background: #e0f2fe;
            color: #0369a1;
        }

        .edit-btn:hover {
            background: #bae6fd;
        }

        .delete-btn {
            background: #fee2e2;
            color: #dc2626;
        }

        .delete-btn:hover {
            background: #fecaca;
        }

        .empty-message {
            text-align: center;
            padding: 25px;
            color: #84939c;
        }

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
            background: #ffffff;
            color: #475569;
            text-decoration: none;
            font-size: 13px;
            transition: all 0.2s ease;
        }

        .page-link:hover {
            background: #e8f5f5;
            border-color: #087e8b;
            color: #087e8b;
        }

        .page-link.active {
            background: #087e8b;
            border-color: #087e8b;
            color: #ffffff;
            font-weight: bold;
        }

        .page-link.disabled {
            color: #a0aab5;
            background: #f8fafc;
            cursor: not-allowed;
            pointer-events: none;
        }

        .page-dots {
            padding: 0 5px;
            color: #64748b;
            font-size: 13px;
        }

        @media(max-width: 800px) {
            body {
                flex-direction: column;
            }

            .main {
                padding: 18px;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .section {
                padding: 16px;
            }

            .search-form {
                flex-direction: column;
            }

            .search-btn,
            .reset-btn {
                width: 100%;
                text-align: center;
            }
        }

        @media(max-width: 500px) {
            .section-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .pagination-wrapper {
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    @include('layouts.admin-sidebar')

    <main class="main">

        <header class="topbar">
            <h1>Patient Records</h1>

            <div class="admin">
                Welcome, {{ Auth::user()->name }}
            </div>
        </header>

        <section class="section">

            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="section-header">

                <h3>All Patients</h3>

                <form
                    method="GET"
                    action="{{ route('patients.index') }}"
                    class="per-page-form"
                >
                    <input
                        type="hidden"
                        name="search"
                        value="{{ $search }}"
                    >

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

            <p class="description">
                Search patients by Patient ID, name or phone number.
            </p>

            <form
                action="{{ route('patients.index') }}"
                method="GET"
                class="search-form"
            >
                <input
                    type="text"
                    name="search"
                    class="search-input"
                    placeholder="Enter Patient ID, Name or Phone..."
                    value="{{ $search }}"
                >

                <input
                    type="hidden"
                    name="per_page"
                    value="{{ $perPage }}"
                >

                <button type="submit" class="search-btn">
                    Search
                </button>

                <a href="{{ route('patients.index') }}" class="reset-btn">
                    Reset
                </a>
            </form>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Patient ID</th>
                            <th>Patient Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Gender</th>
                            <th>Age</th>
                            <th>Total Visits</th>
                            <th>History</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($patients as $patient)

                            <tr>

                                <td class="patient-id">
                                    {{ $patient->patient_code }}
                                </td>

                                <td>{{ $patient->name }}</td>

                                <td>{{ $patient->phone ?: 'N/A' }}</td>

                                <td>{{ $patient->email ?: 'N/A' }}</td>

                                <td>
                                    {{ $patient->gender
                                        ? ucfirst($patient->gender)
                                        : 'N/A' }}
                                </td>

                                <td>
                                    {{ $patient->age !== null
                                        ? $patient->age . ' Years'
                                        : 'N/A' }}
                                </td>

                                <td>
                                    <span class="visit-count">
                                        {{ $patient->visits_count }} Visits
                                    </span>
                                </td>

                                <td>
                                    <a
                                        href="{{ route('patients.history', $patient->id) }}"
                                        class="history-btn"
                                    >
                                        View History
                                    </a>
                                </td>

                                <td>
                                    <div class="action-cell">

                                        {{-- Edit Patient --}}
                                        <a
                                            href="{{ route('patients.edit', $patient->id) }}"
                                            class="icon-btn edit-btn"
                                            title="Edit Patient"
                                            aria-label="Edit Patient"
                                        >
                                            <svg viewBox="0 0 24 24">
                                                <path d="M12 20h9"/>
                                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                            </svg>
                                        </a>

                                        {{-- Delete Patient --}}
                                        <form
                                            action="{{ route('patients.destroy', $patient->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this patient record? The record will be moved to trash, not permanently erased.');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="icon-btn delete-btn"
                                                title="Delete Patient"
                                                aria-label="Delete Patient"
                                            >
                                                <svg viewBox="0 0 24 24">
                                                    <path d="M3 6h18"/>
                                                    <path d="M8 6V4h8v2"/>
                                                    <path d="m19 6-1 14H6L5 6"/>
                                                    <path d="M10 11v5"/>
                                                    <path d="M14 11v5"/>
                                                </svg>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="empty-message">
                                    No patient records found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Custom Pagination --}}
            @if($patients->hasPages())

                @php
                    $currentPage = $patients->currentPage();
                    $lastPage = $patients->lastPage();

                    $startPage = max(1, $currentPage - 1);
                    $endPage = min($lastPage, $currentPage + 1);
                @endphp

                <div class="pagination-wrapper">

                    @if($patients->onFirstPage())
                        <span class="page-link disabled">Previous</span>
                    @else
                        <a href="{{ $patients->previousPageUrl() }}" class="page-link">
                            Previous
                        </a>
                    @endif

                    @if($startPage > 1)

                        <a href="{{ $patients->url(1) }}" class="page-link">1</a>

                        @if($startPage > 2)
                            <span class="page-dots">...</span>
                        @endif

                    @endif

                    @foreach(range($startPage, $endPage) as $page)

                        @if($page == $currentPage)
                            <span class="page-link active">{{ $page }}</span>
                        @else
                            <a href="{{ $patients->url($page) }}" class="page-link">
                                {{ $page }}
                            </a>
                        @endif

                    @endforeach

                    @if($endPage < $lastPage)

                        @if($endPage < $lastPage - 1)
                            <span class="page-dots">...</span>
                        @endif

                        <a href="{{ $patients->url($lastPage) }}" class="page-link">
                            {{ $lastPage }}
                        </a>

                    @endif

                    @if($patients->hasMorePages())
                        <a href="{{ $patients->nextPageUrl() }}" class="page-link">
                            Next
                        </a>
                    @else
                        <span class="page-link disabled">Next</span>
                    @endif

                </div>

            @endif

        </section>

    </main>

</body>
</html>

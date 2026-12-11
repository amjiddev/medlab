<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Results | MedLab</title>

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
            background: #f4f7fb;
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
            margin-bottom: 8px;
        }

        .header p {
            color: #718096;
            font-size: 14px;
        }

        .panel {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #00000008;
            margin-bottom: 20px;
        }

        .filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        input, select {
            padding: 11px;
            border: 1px solid #d8e0e7;
            border-radius: 6px;
            font-size: 14px;
        }

        input {
            flex: 1;
            min-width: 200px;
        }

        button, .btn {
            display: inline-block;
            padding: 11px 15px;
            border: none;
            border-radius: 6px;
            background: #197b83;
            color: white;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            white-space: nowrap;
        }

        /* Action Buttons */
        .actions {
            display: flex;
            align-items: center;
            gap: 5px;
            flex-wrap: nowrap;
            white-space: nowrap;
        }

        .actions .btn-enter {
            height: 32px;
            min-height: 32px;
            padding: 0 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #197b83;
            color: #ffffff;
            font-size: 11px;
            font-weight: 500;
            border-radius: 6px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .actions .btn-enter:hover {
            background: #12666d;
        }

        /* Print and Delete Icons */
        .btn-icon {
            width: 32px;
            min-width: 32px;
            height: 32px;
            min-height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .btn-icon svg {
            width: 16px;
            height: 16px;
            display: block;
        }

        .btn-print {
            background: #e8f0ff;
            color: #2563eb;
        }

        .btn-print:hover {
            background: #2563eb;
            color: #ffffff;
        }

        .btn-delete {
            background: #feecec;
            color: #dc2626;
        }

        .btn-delete:hover {
            background: #dc2626;
            color: #ffffff;
        }

        /* Print test-selection modal */
        .print-menu-wrap {
            display: inline-flex;
            flex-shrink: 0;
        }

        .print-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 1000;
            background: rgba(15, 23, 42, 0.55);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            box-sizing: border-box;
        }

        .print-modal-overlay[hidden] {
            display: none;
        }

        .print-modal {
            background: #ffffff;
            width: 420px;
            max-width: 100%;
            max-height: calc(100vh - 32px);
            overflow-y: auto;
            overflow-x: hidden;
            border-radius: 14px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.35);
            padding: 20px;
            box-sizing: border-box;
            white-space: normal;
            text-align: left;
        }

        .print-modal-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 6px;
        }

        .print-modal-head strong {
            font-size: 17px;
            color: #16323f;
        }

        .print-modal-patient {
            font-size: 13px;
            color: #718096;
            margin-top: 3px;
        }

        .print-modal-close {
            background: #f1f5f9;
            color: #475569;
            border: none;
            width: 32px;
            height: 32px;
            min-width: 32px;
            border-radius: 8px;
            font-size: 18px;
            line-height: 1;
            cursor: pointer;
            padding: 0;
        }

        .print-modal-close:hover {
            background: #e2e8f0;
        }

        .print-modal-tools {
            display: flex;
            justify-content: flex-end;
            gap: 4px;
            margin-bottom: 8px;
        }

        .print-modal-tools button {
            background: none;
            border: none;
            color: #197b83;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            padding: 4px 6px;
        }

        .print-test-option {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            box-sizing: border-box;
            padding: 12px 14px;
            margin-bottom: 8px;
            border: 1px solid #e5eaf0;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
            color: #263445;
            background: #ffffff;
        }

        .print-test-option:hover {
            border-color: #197b83;
            background: #f0f9fa;
        }

        .print-test-option input[type="checkbox"] {
            flex: none;
            min-width: 0;
            width: 19px;
            height: 19px;
            padding: 0;
            margin: 0;
            accent-color: #197b83;
            cursor: pointer;
        }

        .print-test-option.is-disabled {
            opacity: 0.55;
            cursor: not-allowed;
            background: #f8fafc;
        }

        .print-test-option.is-disabled:hover {
            border-color: #e5eaf0;
            background: #f8fafc;
        }

        .print-test-option.is-disabled input[type="checkbox"] {
            cursor: not-allowed;
        }

        .print-test-name {
            flex: 1;
            min-width: 0;
            font-weight: bold;
            overflow-wrap: break-word;
        }

        .print-test-name small {
            color: #718096;
            font-weight: normal;
            white-space: nowrap;
        }

        .print-test-option .status {
            flex-shrink: 0;
        }

        .print-selected-btn {
            width: 100%;
            margin-top: 6px;
            background: #197b83;
            color: #ffffff;
            border: none;
            border-radius: 9px;
            padding: 13px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        .print-selected-btn:hover {
            background: #12666d;
        }

        .print-selected-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .print-cancel-btn {
            width: 100%;
            margin-top: 8px;
            background: #f1f5f9;
            color: #475569;
            border: none;
            border-radius: 9px;
            padding: 12px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .print-cancel-btn:hover {
            background: #e2e8f0;
        }

        .delete-form {
            display: inline-flex;
            margin: 0;
            flex-shrink: 0;
        }

        .reset {
            background: #64748b;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #edf0f3;
            text-align: left;
            font-size: 13px;
            white-space: nowrap;
        }

        th {
            background: #f5f8fa;
            color: #526273;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #fff2d8;
            color: #946200;
            font-size: 12px;
        }

        .status-completed {
            background: #e1f7eb;
            color: #167044;
        }

        .success {
            background: #e1f7eb;
            color: #167044;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .errors {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #718096;
        }

        /* Registered Tests Header */
        .registered-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 18px;
        }

        .registered-header h3 {
            margin: 0;
        }

        .per-page-form {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #64748b;
        }

        .per-page-form select {
            padding: 7px 10px;
            border: 1px solid #dbe3eb;
            border-radius: 6px;
            background: #ffffff;
            color: #334155;
            outline: none;
            cursor: pointer;
        }

        /* Custom Pagination */
        .pagination-wrapper {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-top: 22px;
            gap: 6px;
        }

        .pagination {
            display: flex;
            align-items: center;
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
            color: #526273;
            text-decoration: none;
            font-size: 13px;
            transition: all 0.2s ease;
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
            background: #f8fafc;
            color: #b5c0cc;
            cursor: not-allowed;
        }

        .pagination .dots {
            min-width: 25px;
            border: none;
            background: transparent;
            padding: 0;
        }

        .pagination-info {
            margin-right: 12px;
            color: #64748b;
            font-size: 13px;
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
                flex-direction: column;
            }

            .filters input,
            .filters select,
            .filters button,
            .filters .btn {
                width: 100%;
            }

            .panel {
                padding: 16px;
            }

            .registered-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .pagination-wrapper {
                justify-content: flex-start;
                flex-wrap: wrap;
            }

            .pagination {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

    {{-- Shared Admin Sidebar --}}
    @include('layouts.admin-sidebar')

    <main class="main">

        <div class="header">
            <h1>Test Result Management</h1>
            <p>Manage patient laboratory test results.</p>
        </div>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="errors">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Search and Filters --}}
        <div class="panel">

            <form method="GET" action="{{ route('results.index') }}" class="filters">

                <input
                    type="text"
                    name="search"
                    placeholder="Search patient, Patient ID or test..."
                    value="{{ $search }}"
                >

                <select name="status">
                    <option value="">All Statuses</option>

                    <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="processing" {{ $status == 'processing' ? 'selected' : '' }}>
                        Processing
                    </option>

                    <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>
                        Completed
                    </option>
                </select>

                {{-- Preserve per-page selection --}}
                <input type="hidden" name="per_page" value="{{ $perPage }}">

                <button type="submit">
                    Search
                </button>

                <a href="{{ route('results.index') }}" class="btn reset">
                    Reset
                </a>

            </form>

        </div>

        {{-- Registered Tests --}}
        <div class="panel">

            <div class="registered-header">

                <h3>Registered Tests</h3>

                {{-- Per Page Dropdown --}}
                <form method="GET"
                      action="{{ route('results.index') }}"
                      class="per-page-form">

                    <input type="hidden" name="search" value="{{ $search }}">

                    <input type="hidden" name="status" value="{{ $status }}">

                    <label for="per_page">Show:</label>

                    <select name="per_page"
                            id="per_page"
                            onchange="this.form.submit()">

                        <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>
                            10
                        </option>

                        <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>
                            25
                        </option>

                        <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>
                            50
                        </option>

                        <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>
                            100
                        </option>

                    </select>

                    <span>entries</span>

                </form>

            </div>

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>Patient ID</th>
                            <th>Patient Name</th>
                            <th>Test Name</th>
                            <th>Doctor</th>
                            <th>Registration Date</th>
                            <th>Status</th>
                            <th>Results</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($visitTests as $visitTest)

                            <tr>

                                <td>
                                    {{ $visitTest->patientVisit->patient->patient_code ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $visitTest->patientVisit->patient->name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $visitTest->test->name ?? 'Test unavailable' }}
                                </td>

                                <td>
                                    {{ $visitTest->patientVisit->doctor->name ?? 'Not assigned' }}
                                </td>

                                <td>
                                    {{ $visitTest->patientVisit->registration_date
                                        ? \Carbon\Carbon::parse($visitTest->patientVisit->registration_date)->format('d M Y')
                                        : 'N/A' }}
                                </td>

                                <td>

                                    <span class="status {{ strtolower($visitTest->status) === 'completed' ? 'status-completed' : '' }}">
                                        {{ ucfirst($visitTest->status) }}
                                    </span>

                                </td>

                                <td>
                                    {{ $visitTest->results->count() }}
                                </td>

                                <td>

                                    <div class="actions">

                                        {{-- Enter Result --}}
                                        <a
                                            href="{{ route('results.create', $visitTest->id) }}"
                                            class="btn btn-enter"
                                        >
                                            Enter Result
                                        </a>

                                        {{-- Print: select which tests of this patient to print --}}
                                        @php
                                            $siblingTests = $visitTest->patientVisit->visitTests;
                                            $hasCompletedTest = $siblingTests->contains(function ($sibling) {
                                                return strtolower($sibling->status) === 'completed';
                                            });
                                        @endphp

                                        @if($hasCompletedTest)

                                            <div class="print-menu-wrap">

                                                <button
                                                    type="button"
                                                    class="btn-icon btn-print"
                                                    title="Print Report"
                                                    aria-label="Print Report"
                                                    data-print-toggle
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="2"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round">

                                                        <polyline points="6 9 6 2 18 2 18 9"/>

                                                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>

                                                        <rect x="6" y="14" width="12" height="8"/>

                                                        <path d="M18 12h.01"/>

                                                    </svg>
                                                </button>

                                                <div class="print-modal-overlay" data-print-dropdown hidden>

                                                    <div class="print-modal">

                                                        <div class="print-modal-head">
                                                            <div>
                                                                <strong>Select tests to print</strong>
                                                                <div class="print-modal-patient">
                                                                    {{ $visitTest->patientVisit->patient->patient_code ?? '' }}
                                                                    &middot;
                                                                    {{ $visitTest->patientVisit->patient->name ?? '' }}
                                                                </div>
                                                            </div>
                                                            <button type="button" class="print-modal-close" data-print-close aria-label="Close">&times;</button>
                                                        </div>

                                                        <div class="print-modal-tools">
                                                            <button type="button" data-print-all>Select All</button>
                                                            <button type="button" data-print-clear>Clear</button>
                                                        </div>

                                                        @foreach($siblingTests as $sibling)
                                                            @php
                                                                $siblingCompleted = strtolower($sibling->status) === 'completed';
                                                            @endphp
                                                            <label class="print-test-option {{ $siblingCompleted ? '' : 'is-disabled' }}">
                                                                <input
                                                                    type="checkbox"
                                                                    value="{{ $sibling->id }}"
                                                                    data-print-test
                                                                    {{ $siblingCompleted ? '' : 'disabled' }}
                                                                >
                                                                <span class="print-test-name">
                                                                    {{ $sibling->test->name ?? 'Test unavailable' }}
                                                                    <small>({{ $sibling->results->count() }} results)</small>
                                                                </span>
                                                                <span class="status {{ $siblingCompleted ? 'status-completed' : '' }}">
                                                                    {{ ucfirst($sibling->status) }}
                                                                </span>
                                                            </label>
                                                        @endforeach

                                                        <button
                                                            type="button"
                                                            class="print-selected-btn"
                                                            data-print-selected
                                                            data-report-url="{{ route('reports.show', $visitTest->patient_visit_id) }}"
                                                        >
                                                            Print Selected
                                                        </button>

                                                        <button type="button" class="print-cancel-btn" data-print-close>
                                                            Cancel
                                                        </button>

                                                    </div>

                                                </div>
                                            </div>

                                        @endif

                                        {{-- Delete Test --}}
                                        <form
                                            action="{{ route('results.destroy', $visitTest->id) }}"
                                            method="POST"
                                            class="delete-form"
                                            onsubmit="return confirm('Are you sure you want to delete this test and its associated results? This action cannot be undone.');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn-icon btn-delete"
                                                title="Delete Test"
                                                aria-label="Delete Test"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="2"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round">

                                                    <polyline points="3 6 5 6 21 6"/>

                                                    <path d="M19 6l-1 14H6L5 6"/>

                                                    <path d="M10 11v6"/>

                                                    <path d="M14 11v6"/>

                                                    <path d="M9 6V4h6v2"/>

                                                </svg>
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="empty">
                                    No registered tests found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Custom Pagination --}}
            @if($visitTests->total() > $perPage)

                @php
                    $currentPage = $visitTests->currentPage();
                    $lastPage = $visitTests->lastPage();

                    $startPage = max(1, $currentPage - 1);
                    $endPage = min($lastPage, $currentPage + 1);
                @endphp

                <div class="pagination-wrapper">

                    <div class="pagination-info">
                        Showing
                        <strong>{{ $visitTests->firstItem() }}</strong>
                        to
                        <strong>{{ $visitTests->lastItem() }}</strong>
                        of
                        <strong>{{ $visitTests->total() }}</strong>
                        results
                    </div>

                    <div class="pagination">

                        {{-- Previous --}}
                        @if($visitTests->onFirstPage())
                            <span class="disabled">‹</span>
                        @else
                            <a href="{{ $visitTests->previousPageUrl() }}">
                                ‹
                            </a>
                        @endif

                        {{-- First Page --}}
                        @if($startPage > 1)

                            <a href="{{ $visitTests->url(1) }}">
                                1
                            </a>

                            @if($startPage > 2)
                                <span class="dots">...</span>
                            @endif

                        @endif

                        {{-- Current Page Range --}}
                        @for($page = $startPage; $page <= $endPage; $page++)

                            @if($page == $currentPage)

                                <span class="active">
                                    {{ $page }}
                                </span>

                            @else

                                <a href="{{ $visitTests->url($page) }}">
                                    {{ $page }}
                                </a>

                            @endif

                        @endfor

                        {{-- Last Page --}}
                        @if($endPage < $lastPage)

                            @if($endPage < $lastPage - 1)
                                <span class="dots">...</span>
                            @endif

                            <a href="{{ $visitTests->url($lastPage) }}">
                                {{ $lastPage }}
                            </a>

                        @endif

                        {{-- Next --}}
                        @if($visitTests->hasMorePages())

                            <a href="{{ $visitTests->nextPageUrl() }}">
                                ›
                            </a>

                        @else

                            <span class="disabled">›</span>

                        @endif

                    </div>

                </div>

            @endif

        </div>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            var openModal = null;

            function closeModal() {
                if (openModal) {
                    openModal.hidden = true;
                    openModal = null;
                    document.body.style.overflow = '';
                }
            }

            function updatePrintButton(modal) {
                var checked = modal.querySelectorAll('[data-print-test]:checked').length;
                var button = modal.querySelector('[data-print-selected]');

                button.textContent = 'Print Selected (' + checked + (checked === 1 ? ' test' : ' tests') + ')';
                button.disabled = checked === 0;
            }

            document.querySelectorAll('[data-print-toggle]').forEach(function (toggle) {

                var modal = toggle.parentElement.querySelector('[data-print-dropdown]');

                updatePrintButton(modal);

                toggle.addEventListener('click', function (event) {
                    event.stopPropagation();
                    closeModal();
                    modal.hidden = false;
                    openModal = modal;
                    document.body.style.overflow = 'hidden';
                });

                modal.addEventListener('click', function (event) {
                    if (event.target === modal) {
                        closeModal();
                    }
                });

                modal.querySelectorAll('[data-print-close]').forEach(function (button) {
                    button.addEventListener('click', closeModal);
                });

                modal.querySelectorAll('[data-print-test]').forEach(function (box) {
                    box.addEventListener('change', function () {
                        updatePrintButton(modal);
                    });
                });

                modal.querySelector('[data-print-all]').addEventListener('click', function () {
                    modal.querySelectorAll('[data-print-test]:not(:disabled)').forEach(function (box) {
                        box.checked = true;
                    });
                    updatePrintButton(modal);
                });

                modal.querySelector('[data-print-clear]').addEventListener('click', function () {
                    modal.querySelectorAll('[data-print-test]').forEach(function (box) {
                        box.checked = false;
                    });
                    updatePrintButton(modal);
                });

                modal.querySelector('[data-print-selected]').addEventListener('click', function () {
                    var ids = Array.from(modal.querySelectorAll('[data-print-test]:checked'))
                        .map(function (box) { return box.value; });

                    if (!ids.length) {
                        return;
                    }

                    window.open(this.dataset.reportUrl + '?tests=' + ids.join(','), '_blank');
                    closeModal();
                });
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeModal();
                }
            });
        });
    </script>

</body>
</html>

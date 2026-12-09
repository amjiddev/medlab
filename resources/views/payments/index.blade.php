<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Management | MedLab</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            display: flex;
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #263238;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            margin: 0 0 8px;
            color: #073b4c;
        }

        .page-header p {
            color: #64748b;
            margin: 0;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            margin-bottom: 22px;
        }

        /* Financial Summary Cards */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            border-left: 4px solid #087f8c;
        }

        .summary-card.today {
            border-left-color: #16a34a;
        }

        .summary-card.monthly {
            border-left-color: #2563eb;
        }

        .summary-card.total {
            border-left-color: #087f8c;
        }

        .summary-card.outstanding {
            border-left-color: #dc2626;
        }

        .summary-label {
            color: #64748b;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .summary-value {
            color: #073b4c;
            font-size: 23px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .summary-note {
            color: #94a3b8;
            font-size: 12px;
            margin-top: 9px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 18px;
        }

        .errors {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px 30px;
            border-radius: 6px;
            margin-bottom: 18px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 13px;
        }

        .search-form input {
            max-width: 400px;
        }

        button, .reset-btn {
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            font-size: 13px;
        }

        .search-btn {
            background: #087f8c;
            color: white;
        }

        .reset-btn {
            background: #e2e8f0;
            color: #334155;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 13px 10px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #f8fafc;
            color: #475569;
        }

        .balance {
            color: #dc2626;
            font-weight: bold;
        }

        .paid {
            color: #15803d;
            font-weight: bold;
        }

        /* Add Payment Button */

        .add-payment-btn {
            background: #087f8c;
            color: white;
            white-space: nowrap;
            min-width: 115px;
        }

        .add-payment-btn:hover {
            background: #06636d;
        }

        .add-payment-btn.active {
            background: #475569;
        }

        /* Dropdown Payment Form */

        .payment-details-row {
            display: none;
        }

        .payment-details-row.show {
            display: table-row;
        }

        .payment-details-row td {
            background: #f8fafc;
            padding: 20px;
        }

        .payment-dropdown {
            background: #ffffff;
            border: 1px solid #dbe5eb;
            border-left: 4px solid #087f8c;
            border-radius: 9px;
            padding: 20px;
        }

        .payment-dropdown h4 {
            margin: 0 0 17px;
            color: #073b4c;
            font-size: 15px;
        }

        .payment-form {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .payment-field label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            color: #475569;
            margin-bottom: 7px;
        }

        .payment-field textarea {
            resize: vertical;
        }

        .payment-form-actions {
            grid-column: 1 / -1;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 5px;
        }

        .receive-btn {
            background: #087f8c;
            color: white;
            min-width: 160px;
        }

        .receive-btn:hover {
            background: #06636d;
        }

        .cancel-payment-btn {
            background: #e2e8f0;
            color: #334155;
        }

        .receipt-btn {
            display: inline-block;
            background: #087f8c;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            white-space: nowrap;
        }

        .receipt-btn:hover {
            background: #06636d;
        }

        /* Pagination */

        .pagination {
            margin-top: 22px;
        }

        .pagination-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 17px;
        }

        .pagination-info {
            color: #64748b;
            font-size: 13px;
        }

        .per-page-form {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .per-page-form label {
            font-size: 13px;
            color: #475569;
            font-weight: bold;
            white-space: nowrap;
        }

        .per-page-select {
            width: 85px;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #fff;
            color: #334155;
            cursor: pointer;
        }

        .pagination-links {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 6px;
        }

        .pagination-links a,
        .pagination-links span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 11px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            color: #475569;
            background: #ffffff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .pagination-links a:hover {
            background: #f0fdfa;
            border-color: #087f8c;
            color: #087f8c;
        }

        .pagination-links .active {
            background: #087f8c;
            border-color: #087f8c;
            color: #ffffff;
        }

        .pagination-links .disabled {
            color: #cbd5e1;
            background: #f8fafc;
            cursor: not-allowed;
        }

        .pagination-links .dots {
            border: none;
            background: transparent;
            min-width: 20px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .section-heading h3 {
            margin: 0;
            color: #073b4c;
        }

        .history-badge {
            background: #ccfbf1;
            color: #0f766e;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        /* Payment History Filters */

        .date-filter-form {
            display: flex;
            gap: 12px;
            align-items: end;
            flex-wrap: wrap;
            margin-bottom: 22px;
            padding: 15px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        .date-filter-group {
            min-width: 180px;
            flex: 1;
        }

        .date-filter-group label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            color: #475569;
            margin-bottom: 7px;
        }

        .filter-btn {
            background: #087f8c;
            color: white;
        }

        .date-filter-form .reset-btn {
            display: inline-block;
        }

        /* Filtered Collection */

        .filtered-collection {
            background: #f0fdfa;
            border-left: 4px solid #087f8c;
            padding: 18px 22px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .filtered-collection .summary-value {
            color: #087f8c;
            font-size: 26px;
            margin-top: 8px;
        }

        /* Payment Method Summary */

        .method-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin: 20px 0;
        }

        .method-summary-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 18px;
            border-top: 3px solid #087f8c;
        }

        .method-summary-label {
            color: #64748b;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .method-summary-value {
            color: #0f766e;
            font-size: 20px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        @media(max-width: 1100px) {
            .summary-grid,
            .method-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 800px) {
            body {
                flex-direction: column;
            }

            .main {
                width: 100%;
                padding: 15px;
            }

            .search-form {
                flex-wrap: wrap;
            }
        }

        @media(max-width: 500px) {
            .summary-grid,
            .method-summary-grid {
                grid-template-columns: 1fr;
            }

            .summary-value {
                font-size: 21px;
            }

            .date-filter-group {
                min-width: 100%;
            }

            .card {
                padding: 16px;
            }

            .payment-form {
                grid-template-columns: 1fr;
            }

            .payment-form-actions {
                flex-direction: column;
            }

            .payment-form-actions button {
                width: 100%;
            }

            .pagination-top {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

    {{-- Shared Admin Sidebar --}}
    @include('layouts.admin-sidebar')

    <main class="main">

        <div class="page-header">
            <h1>Payment Management</h1>
            <p>Manage patient payments, financial summary and outstanding balances.</p>
        </div>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="errors">
                <strong>Please correct the following:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Financial Summary -->

        <div class="summary-grid">

            <div class="summary-card today">
                <div class="summary-label">Today's Collection</div>

                <div class="summary-value">
                    Rs. {{ number_format((float) ($todayCollection ?? 0), 2) }}
                </div>

                <div class="summary-note">
                    Payments received today
                </div>
            </div>

            <div class="summary-card monthly">
                <div class="summary-label">Monthly Collection</div>

                <div class="summary-value">
                    Rs. {{ number_format((float) ($monthlyCollection ?? 0), 2) }}
                </div>

                <div class="summary-note">
                    Payments received this month
                </div>
            </div>

            <div class="summary-card total">
                <div class="summary-label">Total Collection</div>

                <div class="summary-value">
                    Rs. {{ number_format((float) ($totalCollection ?? 0), 2) }}
                </div>

                <div class="summary-note">
                    All received payments
                </div>
            </div>

            <div class="summary-card outstanding">
                <div class="summary-label">Outstanding Balance</div>

                <div class="summary-value">
                    Rs. {{ number_format((float) ($totalOutstanding ?? 0), 2) }}
                </div>

                <div class="summary-note">
                    Remaining patient balances
                </div>
            </div>

        </div>

        <!-- Outstanding Payments -->

        <div class="card">

            <div class="section-heading">
                <h3>Outstanding Patient Payments</h3>
            </div>

            <form method="GET"
                  action="{{ route('payments.index') }}"
                  class="search-form">

                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    placeholder="Search Patient ID, Name, Phone or Visit ID"
                >

                {{-- Preserve history filters and pagination setting --}}
                <input type="hidden" name="date_from" value="{{ $dateFrom ?? '' }}">
                <input type="hidden" name="date_to" value="{{ $dateTo ?? '' }}">
                <input type="hidden" name="payment_method" value="{{ $paymentMethod ?? '' }}">
                <input type="hidden" name="payments_per_page" value="{{ $paymentsPerPage ?? 10 }}">

                <button type="submit" class="search-btn">
                    Search
                </button>

                <a href="{{ route('payments.index') }}" class="reset-btn">
                    Reset
                </a>

            </form>

            {{-- Outstanding Pagination Settings --}}

            <div class="pagination-top">

                <div class="pagination-info">
                    Showing
                    <strong>{{ $visits->firstItem() ?? 0 }}</strong>
                    to
                    <strong>{{ $visits->lastItem() ?? 0 }}</strong>
                    of
                    <strong>{{ $visits->total() }}</strong>
                    outstanding records
                </div>

                <form method="GET"
                      action="{{ route('payments.index') }}"
                      class="per-page-form">

                    <input type="hidden" name="search" value="{{ $search ?? '' }}">
                    <input type="hidden" name="date_from" value="{{ $dateFrom ?? '' }}">
                    <input type="hidden" name="date_to" value="{{ $dateTo ?? '' }}">
                    <input type="hidden" name="payment_method" value="{{ $paymentMethod ?? '' }}">
                    <input type="hidden" name="payments_per_page" value="{{ $paymentsPerPage ?? 10 }}">

                    <label for="visits_per_page">Show:</label>

                    <select
                        name="visits_per_page"
                        id="visits_per_page"
                        class="per-page-select"
                        onchange="this.form.submit()"
                    >
                        @foreach([10, 25, 50, 100] as $size)
                            <option
                                value="{{ $size }}"
                                {{ (int) ($visitsPerPage ?? 10) === $size ? 'selected' : '' }}
                            >
                                {{ $size }}
                            </option>
                        @endforeach
                    </select>

                    <span class="pagination-info">entries</span>

                </form>

            </div>

            <div class="table-wrap">
                <table>

                    <thead>
                        <tr>
                            <th>Visit ID</th>
                            <th>Patient</th>
                            <th>Total Amount</th>
                            <th>Paid Amount</th>
                            <th>Remaining</th>
                            <th>Add Payment</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($visits as $visit)

                            <tr>

                                <td>
                                    <strong>{{ $visit->visit_code }}</strong>
                                    <br>
                                    <small>
                                        {{ $visit->registration_date ? \Carbon\Carbon::parse($visit->registration_date)->format('d M Y') : '' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $visit->patient->name ?? 'N/A' }}
                                    <br>
                                    <small>{{ $visit->patient->patient_code ?? 'N/A' }}</small>
                                    <br>
                                    <small>{{ $visit->patient->phone ?? 'No phone' }}</small>
                                </td>

                                <td>
                                    Rs. {{ number_format((float) $visit->total_amount, 2) }}
                                </td>

                                <td class="paid">
                                    Rs. {{ number_format((float) $visit->paid_amount, 2) }}
                                </td>

                                <td class="balance">
                                    Rs. {{ number_format((float) $visit->remaining_balance, 2) }}
                                </td>

                                <td>
                                    <button
                                        type="button"
                                        class="add-payment-btn"
                                        id="toggle-btn-{{ $visit->id }}"
                                        onclick="togglePaymentForm({{ $visit->id }})"
                                        aria-expanded="false"
                                        aria-controls="payment-form-{{ $visit->id }}"
                                    >
                                        + Add Payment
                                    </button>
                                </td>

                            </tr>

                            {{-- Expandable Payment Form Row --}}

                            <tr
                                class="payment-details-row"
                                id="payment-form-{{ $visit->id }}"
                            >
                                <td colspan="6">

                                    <div class="payment-dropdown">

                                        <h4>
                                            Receive Payment —
                                            {{ $visit->patient->name ?? 'N/A' }}
                                            ({{ $visit->visit_code }})
                                        </h4>

                                        <form
                                            action="{{ route('payments.store', $visit->id) }}"
                                            method="POST"
                                            class="payment-form"
                                        >
                                            @csrf

                                            <div class="payment-field">
                                                <label>Payment Amount (Rs.)</label>

                                                <input
                                                    type="number"
                                                    name="amount"
                                                    step="0.01"
                                                    min="0.01"
                                                    max="{{ $visit->remaining_balance }}"
                                                    placeholder="Enter payment amount"
                                                    value="{{ old('amount') }}"
                                                    required
                                                >

                                                <small class="muted">
                                                    Remaining:
                                                    Rs. {{ number_format((float) $visit->remaining_balance, 2) }}
                                                </small>
                                            </div>

                                            <div class="payment-field">
                                                <label>Payment Method</label>

                                                <select name="payment_method" required>
                                                    <option value="cash">Cash</option>
                                                    <option value="bank_transfer">Bank Transfer</option>
                                                    <option value="card">Card</option>
                                                    <option value="online_payment">Online Payment</option>
                                                </select>
                                            </div>

                                            <div class="payment-field">
                                                <label>Transaction Reference (Optional)</label>

                                                <input
                                                    type="text"
                                                    name="transaction_reference"
                                                    placeholder="Enter transaction reference"
                                                >
                                            </div>

                                            <div class="payment-field">
                                                <label>Notes (Optional)</label>

                                                <textarea
                                                    name="notes"
                                                    rows="2"
                                                    placeholder="Enter payment notes"
                                                ></textarea>
                                            </div>

                                            <div class="payment-form-actions">

                                                <button
                                                    type="button"
                                                    class="cancel-payment-btn"
                                                    onclick="togglePaymentForm({{ $visit->id }})"
                                                >
                                                    Cancel
                                                </button>

                                                <button type="submit" class="receive-btn">
                                                    Receive Payment
                                                </button>

                                            </div>

                                        </form>

                                    </div>

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" style="text-align:center; padding:25px;">
                                    No outstanding payments found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Outstanding Patient Payments Pagination --}}

            @if($visits->hasPages())

                <div class="pagination">

                    <div class="pagination-links">

                        {{-- Previous --}}

                        @if($visits->onFirstPage())
                            <span class="disabled">Previous</span>
                        @else
                            <a href="{{ $visits->previousPageUrl() }}">Previous</a>
                        @endif

                        {{-- Page Numbers --}}

                        @foreach($visits->getUrlRange(1, $visits->lastPage()) as $page => $url)

                            @if($page == $visits->currentPage())
                                <span class="active">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}">{{ $page }}</a>
                            @endif

                        @endforeach

                        {{-- Next --}}

                        @if($visits->hasMorePages())
                            <a href="{{ $visits->nextPageUrl() }}">Next</a>
                        @else
                            <span class="disabled">Next</span>
                        @endif

                    </div>

                </div>

            @endif

        </div>


        <!-- Payment History -->

        <div class="card">

            <div class="section-heading">
                <h3>Payment History</h3>

                <span class="history-badge">
                    {{ $filteredPaymentCount ?? 0 }} Matching Payments
                </span>
            </div>

            <!-- Payment History Filters -->

            <form method="GET"
                  action="{{ route('payments.index') }}"
                  class="date-filter-form">

                <input
                    type="hidden"
                    name="search"
                    value="{{ $search ?? '' }}"
                >

                {{-- Preserve independent pagination settings --}}
                <input
                    type="hidden"
                    name="visits_per_page"
                    value="{{ $visitsPerPage ?? 10 }}"
                >

                <input
                    type="hidden"
                    name="payments_per_page"
                    value="{{ $paymentsPerPage ?? 10 }}"
                >

                <div class="date-filter-group">
                    <label for="date_from">From Date</label>

                    <input
                        type="date"
                        id="date_from"
                        name="date_from"
                        value="{{ $dateFrom ?? '' }}"
                    >
                </div>

                <div class="date-filter-group">
                    <label for="date_to">To Date</label>

                    <input
                        type="date"
                        id="date_to"
                        name="date_to"
                        value="{{ $dateTo ?? '' }}"
                    >
                </div>

                <div class="date-filter-group">
                    <label for="payment_method">Payment Method</label>

                    <select name="payment_method" id="payment_method">
                        <option value="">All Payment Methods</option>

                        <option value="cash"
                            {{ ($paymentMethod ?? '') === 'cash' ? 'selected' : '' }}>
                            Cash
                        </option>

                        <option value="bank_transfer"
                            {{ ($paymentMethod ?? '') === 'bank_transfer' ? 'selected' : '' }}>
                            Bank Transfer
                        </option>

                        <option value="card"
                            {{ ($paymentMethod ?? '') === 'card' ? 'selected' : '' }}>
                            Card
                        </option>

                        <option value="online_payment"
                            {{ ($paymentMethod ?? '') === 'online_payment' ? 'selected' : '' }}>
                            Online Payment
                        </option>
                    </select>
                </div>

                <button type="submit" class="filter-btn">
                    Apply Filters
                </button>

                <a href="{{ route('payments.index') }}" class="reset-btn">
                    Reset
                </a>

            </form>

            <!-- Filtered Collection Total -->

            <div class="filtered-collection">

                <div class="summary-label">
                    Filtered Collection
                </div>

                <div class="summary-value">
                    Rs. {{ number_format((float) ($filteredCollection ?? 0), 2) }}
                </div>

                <div class="summary-note">
                    Total received payments matching the selected search, date and payment method filters.
                </div>

                <div class="summary-note">
                    Matching Payment Records:
                    <strong>{{ $filteredPaymentCount ?? 0 }}</strong>
                </div>

            </div>

            <!-- Payment Method Summary Cards -->

            <div class="method-summary-grid">

                <div class="method-summary-card">
                    <div class="method-summary-label">Cash Collection</div>

                    <div class="method-summary-value">
                        Rs. {{ number_format((float) ($paymentMethodSummary['cash'] ?? 0), 2) }}
                    </div>
                </div>

                <div class="method-summary-card">
                    <div class="method-summary-label">Bank Transfer Collection</div>

                    <div class="method-summary-value">
                        Rs. {{ number_format((float) ($paymentMethodSummary['bank_transfer'] ?? 0), 2) }}
                    </div>
                </div>

                <div class="method-summary-card">
                    <div class="method-summary-label">Card Collection</div>

                    <div class="method-summary-value">
                        Rs. {{ number_format((float) ($paymentMethodSummary['card'] ?? 0), 2) }}
                    </div>
                </div>

                <div class="method-summary-card">
                    <div class="method-summary-label">Online Payment Collection</div>

                    <div class="method-summary-value">
                        Rs. {{ number_format((float) ($paymentMethodSummary['online_payment'] ?? 0), 2) }}
                    </div>
                </div>

            </div>

            <!-- Payment History Pagination Settings -->

            <div class="pagination-top">

                <div class="pagination-info">
                    Showing
                    <strong>{{ $payments->firstItem() ?? 0 }}</strong>
                    to
                    <strong>{{ $payments->lastItem() ?? 0 }}</strong>
                    of
                    <strong>{{ $payments->total() }}</strong>
                    payment records
                </div>

                <form method="GET"
                      action="{{ route('payments.index') }}"
                      class="per-page-form">

                    <input type="hidden" name="search" value="{{ $search ?? '' }}">
                    <input type="hidden" name="date_from" value="{{ $dateFrom ?? '' }}">
                    <input type="hidden" name="date_to" value="{{ $dateTo ?? '' }}">
                    <input type="hidden" name="payment_method" value="{{ $paymentMethod ?? '' }}">
                    <input type="hidden" name="visits_per_page" value="{{ $visitsPerPage ?? 10 }}">

                    <label for="payments_per_page">Show:</label>

                    <select
                        name="payments_per_page"
                        id="payments_per_page"
                        class="per-page-select"
                        onchange="this.form.submit()"
                    >
                        @foreach([10, 25, 50, 100] as $size)
                            <option
                                value="{{ $size }}"
                                {{ (int) ($paymentsPerPage ?? 10) === $size ? 'selected' : '' }}
                            >
                                {{ $size }}
                            </option>
                        @endforeach
                    </select>

                    <span class="pagination-info">entries</span>

                </form>

            </div>

            <!-- Payment History Table -->

            <div class="table-wrap">
                <table>

                    <thead>
                        <tr>
                            <th>Receipt No.</th>
                            <th>Patient</th>
                            <th>Visit ID</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Payment Date</th>
                            <th>Received By</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($payments as $payment)

                            <tr>

                                <td>
                                    <strong>
                                        PAY-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}
                                    </strong>
                                </td>

                                <td>
                                    <strong>
                                        {{ $payment->patientVisit->patient->name ?? 'N/A' }}
                                    </strong>
                                    <br>
                                    <small>
                                        {{ $payment->patientVisit->patient->patient_code ?? 'N/A' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $payment->patientVisit->visit_code ?? 'N/A' }}
                                </td>

                                <td class="paid">
                                    Rs. {{ number_format((float) $payment->amount, 2) }}
                                </td>

                                <td>
                                    {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                </td>

                                <td>
                                    {{ $payment->payment_date?->format('d M Y, h:i A') ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $payment->receiver->name ?? 'Admin' }}
                                </td>

                                <td>
                                    <a
                                        href="{{ route('payments.receipt', $payment->id) }}"
                                        target="_blank"
                                        class="receipt-btn"
                                    >
                                        Print Receipt
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" style="text-align:center; padding:25px; color:#64748b;">
                                    No payment history found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Payment History Pagination --}}

            @if($payments->hasPages())

                <div class="pagination">

                    <div class="pagination-links">

                        {{-- Previous --}}

                        @if($payments->onFirstPage())
                            <span class="disabled">Previous</span>
                        @else
                            <a href="{{ $payments->previousPageUrl() }}">Previous</a>
                        @endif

                        {{-- Page Numbers --}}

                        @foreach($payments->getUrlRange(1, $payments->lastPage()) as $page => $url)

                            @if($page == $payments->currentPage())
                                <span class="active">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}">{{ $page }}</a>
                            @endif

                        @endforeach

                        {{-- Next --}}

                        @if($payments->hasMorePages())
                            <a href="{{ $payments->nextPageUrl() }}">Next</a>
                        @else
                            <span class="disabled">Next</span>
                        @endif

                    </div>

                </div>

            @endif

        </div>

    </main>

    <script>
        function togglePaymentForm(visitId) {

            const formRow = document.getElementById('payment-form-' + visitId);
            const toggleBtn = document.getElementById('toggle-btn-' + visitId);

            if (!formRow || !toggleBtn) {
                return;
            }

            const isOpen = formRow.classList.contains('show');

            formRow.classList.toggle('show', !isOpen);

            toggleBtn.classList.toggle('active', !isOpen);

            toggleBtn.setAttribute('aria-expanded', String(!isOpen));

            toggleBtn.innerHTML = isOpen ? '+ Add Payment' : '− Close Form';
        }
    </script>

</body>
</html>

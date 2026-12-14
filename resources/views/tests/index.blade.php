<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Management | MedLab</title>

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

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e7edf1;
            margin-bottom: 22px;
        }

        .card h3 {
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dbe4e9;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #087e8b;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        /* Parameter Section */

        .parameter-section {
            grid-column: 1 / -1;
            margin-top: 5px;
        }

        .parameter-section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .parameter-section-heading h4 {
            color: #073b4c;
            font-size: 17px;
        }

        .add-parameter-btn {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #087e8b;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 23px;
            line-height: 1;
            cursor: pointer;
            transition: 0.2s;
        }

        .add-parameter-btn:hover {
            background: #066671;
            transform: translateY(-1px);
        }

        .parameter-container {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .parameter-row {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr)) 38px;
            gap: 14px;
            align-items: end;
            padding: 18px;
            background: #f8fafc;
            border: 1px solid #dbe5ef;
            border-radius: 9px;
        }

        .parameter-row .form-group {
            min-width: 0;
        }

        .parameter-row input {
            background: white;
        }

        .remove-parameter-btn {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #feecec;
            color: #bd4545;
            border: 1px solid #f5caca;
            border-radius: 7px;
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
            transition: 0.2s;
        }

        .remove-parameter-btn:hover {
            background: #dc2626;
            color: white;
            border-color: #dc2626;
        }

        .remove-parameter-btn:disabled {
            opacity: 0;
            cursor: default;
            pointer-events: none;
        }

        /* Sub Test Section */

        .subtest-block {
            padding: 18px;
            background: #f8fafc;
            border: 1px solid #dbe5ef;
            border-radius: 9px;
            margin-bottom: 12px;
        }

        .subtest-heading {
            display: flex;
            gap: 14px;
            align-items: end;
            margin-bottom: 12px;
        }

        .subtest-heading .form-group {
            flex: 1;
            min-width: 0;
        }

        .subtest-heading input {
            background: white;
        }

        .subtest-parameters {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .add-sub-parameter-btn {
            margin-top: 12px;
            padding: 8px 14px;
            background: #e8f1ff;
            color: #2563a8;
            border: 1px solid #bfd9f5;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .add-sub-parameter-btn:hover {
            background: #d6e7ff;
        }

        .subtest-hint {
            color: #71838d;
            font-size: 12px;
            margin-top: 4px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 13px;
        }

        .checkbox-group input {
            width: auto;
        }

        .submit-btn {
            padding: 13px 23px;
            background: #087e8b;
            border: none;
            color: white;
            border-radius: 7px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #066671;
        }

        /* Search */

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            padding: 12px;
            border: 1px solid #dbe4e9;
            border-radius: 7px;
        }

        .search-btn {
            padding: 12px 20px;
            background: #087e8b;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }

        .reset-btn {
            display: inline-block;
            padding: 12px 18px;
            background: #64748b;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }

        /* Table */

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 13px 10px;
            text-align: left;
            border-bottom: 1px solid #edf1f4;
            font-size: 13px;
            vertical-align: middle;
        }

        th {
            background: #f8fafb;
            color: #71838d;
            white-space: nowrap;
        }

        .status {
            padding: 6px 10px;
            border-radius: 15px;
            font-size: 11px;
            white-space: nowrap;
        }

        .active-status {
            background: #e5f7ed;
            color: #16834b;
        }

        .inactive-status {
            background: #feecec;
            color: #bd4545;
        }

        /* Parameter Status */

        .parameter-status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .parameters-added {
            background: #e1f7eb;
            color: #167044;
        }

        .no-parameters {
            background: #f1f5f9;
            color: #64748b;
        }

        /* Actions */

        .edit-btn {
            display: inline-block;
            padding: 7px 11px;
            background: #e8f1ff;
            color: #2563a8;
            text-decoration: none;
            border-radius: 5px;
            font-size: 12px;
        }

        .delete-btn {
            padding: 7px 11px;
            background: #feecec;
            color: #bd4545;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .action-buttons form {
            margin: 0;
        }

        /* Messages */

        .success {
            padding: 13px;
            background: #e5f7ed;
            color: #16834b;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .errors {
            padding: 13px 20px;
            background: #feecec;
            color: #bd4545;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .pagination {
            margin-top: 20px;
        }

        /* List header with per-page selector (top right) */

        .list-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .list-header h3 {
            margin-bottom: 0;
        }

        .per-page-form {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #71838d;
            margin-left: auto;
        }

        .per-page-form select {
            padding: 9px 10px;
            border: 1px solid #dbe4e9;
            border-radius: 7px;
            font-size: 13px;
            background: white;
            cursor: pointer;
        }

        /* Custom pagination: Previous / 1 2 3 / Next, bottom right */

        .medlab-pagination {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 13px;
        }

        .pagination-showing {
            color: #71838d;
        }

        .pagination-pages {
            display: inline-flex;
            align-items: stretch;
            background: #fff;
            border: 1px solid #dbe4e9;
            border-radius: 7px;
            overflow: hidden;
            margin-left: auto;
        }

        .pagination-pages .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 34px;
            padding: 0 12px;
            color: #263b48;
            text-decoration: none;
            border-right: 1px solid #edf1f4;
            white-space: nowrap;
        }

        .pagination-pages .page-link:last-child {
            border-right: none;
        }

        .pagination-pages a.page-link:hover {
            background: #f0f7f8;
            color: #087e8b;
        }

        .pagination-pages .page-link.current {
            background: #087e8b;
            color: #fff;
        }

        .pagination-pages .page-link.disabled {
            opacity: 0.45;
            cursor: default;
        }

        /* Responsive */

        @media(max-width: 1100px) {
            .parameter-row {
                grid-template-columns: repeat(2, minmax(0, 1fr)) 38px;
            }

            .parameter-row .form-group:nth-child(3),
            .parameter-row .form-group:nth-child(4) {
                grid-row: 2;
            }

            .parameter-row .remove-parameter-btn {
                grid-column: 3;
                grid-row: 1;
            }
        }

        @media(max-width: 800px) {
            body {
                flex-direction: column;
            }

            .main {
                padding: 18px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width,
            .parameter-section {
                grid-column: auto;
            }

            .search-form {
                flex-direction: column;
            }

            .card {
                padding: 18px;
            }
        }

        @media(max-width: 500px) {
            .parameter-row {
                grid-template-columns: 1fr 36px;
                gap: 12px;
            }

            .parameter-row .form-group {
                grid-column: 1;
                grid-row: auto;
            }

            .parameter-row .remove-parameter-btn {
                grid-column: 2;
                grid-row: 1;
                align-self: start;
            }
        }
    </style>
</head>

<body>

    @include('layouts.admin-sidebar')

    <main class="main">

        <header class="topbar">
            <h1>Test Management</h1>

            <div class="admin">
                Welcome, {{ Auth::user()->name }}
            </div>
        </header>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="errors">
                <strong>Please correct the following errors:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Add Test Form -->

        <section class="card">

            <h3>Add New Laboratory Test</h3>

            <form action="{{ route('tests.store') }}" method="POST">
                @csrf

                <div class="form-grid">

                    <div class="form-group">
                        <label>Test Code *</label>

                        <input
                            type="text"
                            name="test_code"
                            value="{{ old('test_code') }}"
                            placeholder="Example: TST-004"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Test Name *</label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter test name"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Category *</label>

                        <input
                            type="text"
                            name="category"
                            value="{{ old('category') }}"
                            placeholder="Example: Hematology"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Default Price (PKR) *</label>

                        <input
                            type="number"
                            name="default_price"
                            value="{{ old('default_price') }}"
                            min="0"
                            step="0.01"
                            placeholder="Enter price"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Processing Time</label>

                        <input
                            type="text"
                            name="processing_time"
                            value="{{ old('processing_time') }}"
                            placeholder="Example: 24 Hours"
                        >
                    </div>

                    <div class="form-group full-width">
                        <label>Description</label>

                        <textarea
                            name="description"
                            rows="3"
                            placeholder="Enter test description"
                        >{{ old('description') }}</textarea>
                    </div>

                    <!-- Dynamic Parameter Rows -->

                    <div class="parameter-section">

                        <div class="parameter-section-heading">

                            <h4>Test Parameter & Reference Range</h4>

                            <button
                                type="button"
                                class="add-parameter-btn"
                                id="addParameterBtn"
                                title="Add another parameter"
                                aria-label="Add another parameter"
                            >
                                +
                            </button>

                        </div>

                        <div class="parameter-container" id="parameterContainer">

                            @php
                                $oldParameters = old('parameters', [
                                    [
                                        'parameter' => '',
                                        'unit' => '',
                                        'nr_male' => '',
                                        'nr_female' => '',
                                    ]
                                ]);
                            @endphp

                            @foreach($oldParameters as $index => $parameter)

                                <div class="parameter-row">

                                    <div class="form-group">
                                        <label>Parameter</label>

                                        <input
                                            type="text"
                                            name="parameters[{{ $index }}][parameter]"
                                            value="{{ $parameter['parameter'] ?? '' }}"
                                            placeholder="Example: Hemoglobin"
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label>Unit</label>

                                        <input
                                            type="text"
                                            name="parameters[{{ $index }}][unit]"
                                            value="{{ $parameter['unit'] ?? '' }}"
                                            placeholder="Example: g/dL"
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label>NR (Male)</label>

                                        <input
                                            type="text"
                                            name="parameters[{{ $index }}][nr_male]"
                                            value="{{ $parameter['nr_male'] ?? '' }}"
                                            placeholder="Example: 13.5 - 17.5"
                                        >
                                    </div>

                                    <div class="form-group">
                                        <label>NR (Female)</label>

                                        <input
                                            type="text"
                                            name="parameters[{{ $index }}][nr_female]"
                                            value="{{ $parameter['nr_female'] ?? '' }}"
                                            placeholder="Example: 12.0 - 15.5"
                                        >
                                    </div>

                                    <button
                                        type="button"
                                        class="remove-parameter-btn"
                                        title="Remove this row"
                                        aria-label="Remove this row"
                                        {{ $loop->first ? 'disabled' : '' }}
                                    >
                                        &times;
                                    </button>

                                </div>

                            @endforeach

                        </div>

                    </div>

                    <!-- Sub Test and Parameter Section -->

                    <div class="parameter-section">

                        <div class="parameter-section-heading">

                            <h4>Sub Test and Parameter</h4>

                            <button
                                type="button"
                                class="add-parameter-btn"
                                id="addSubTestBtn"
                                title="Add sub laboratory test"
                                aria-label="Add sub laboratory test"
                            >
                                +
                            </button>

                        </div>

                        <div id="subTestContainer">

                            @php
                                $oldSubTests = old('sub_tests', []);
                            @endphp

                            @foreach($oldSubTests as $subIndex => $subTest)

                                <div class="subtest-block">

                                    <div class="subtest-heading">

                                        <div class="form-group">
                                            <label>Sub Test Name</label>

                                            <input
                                                type="text"
                                                name="sub_tests[{{ $subIndex }}][name]"
                                                value="{{ $subTest['name'] ?? '' }}"
                                                placeholder="Example: Physical Examination"
                                            >
                                        </div>

                                        <button
                                            type="button"
                                            class="remove-parameter-btn remove-subtest-btn"
                                            title="Remove this sub test"
                                            aria-label="Remove this sub test"
                                        >
                                            &times;
                                        </button>

                                    </div>

                                    <div class="subtest-parameters">

                                        @php
                                            $oldSubParameters = $subTest['parameters'] ?? [
                                                [
                                                    'parameter' => '',
                                                    'unit' => '',
                                                    'nr_male' => '',
                                                    'nr_female' => '',
                                                ]
                                            ];
                                        @endphp

                                        @foreach($oldSubParameters as $paramIndex => $parameter)

                                            <div class="parameter-row">

                                                <div class="form-group">
                                                    <label>Parameter</label>

                                                    <input
                                                        type="text"
                                                        name="sub_tests[{{ $subIndex }}][parameters][{{ $paramIndex }}][parameter]"
                                                        value="{{ $parameter['parameter'] ?? '' }}"
                                                        placeholder="Example: Appearance"
                                                    >
                                                </div>

                                                <div class="form-group">
                                                    <label>Unit</label>

                                                    <input
                                                        type="text"
                                                        name="sub_tests[{{ $subIndex }}][parameters][{{ $paramIndex }}][unit]"
                                                        value="{{ $parameter['unit'] ?? '' }}"
                                                        placeholder="Example: /HPF"
                                                    >
                                                </div>

                                                <div class="form-group">
                                                    <label>NR (Male)</label>

                                                    <input
                                                        type="text"
                                                        name="sub_tests[{{ $subIndex }}][parameters][{{ $paramIndex }}][nr_male]"
                                                        value="{{ $parameter['nr_male'] ?? '' }}"
                                                        placeholder="Example: Clear"
                                                    >
                                                </div>

                                                <div class="form-group">
                                                    <label>NR (Female)</label>

                                                    <input
                                                        type="text"
                                                        name="sub_tests[{{ $subIndex }}][parameters][{{ $paramIndex }}][nr_female]"
                                                        value="{{ $parameter['nr_female'] ?? '' }}"
                                                        placeholder="Example: Clear"
                                                    >
                                                </div>

                                                <button
                                                    type="button"
                                                    class="remove-parameter-btn"
                                                    title="Remove this row"
                                                    aria-label="Remove this row"
                                                    {{ $loop->first ? 'disabled' : '' }}
                                                >
                                                    &times;
                                                </button>

                                            </div>

                                        @endforeach

                                    </div>

                                    <button
                                        type="button"
                                        class="add-sub-parameter-btn"
                                    >
                                        + Add Parameter
                                    </button>

                                </div>

                            @endforeach

                        </div>

                        <p class="subtest-hint">
                            Sub tests have no separate price or processing time — they are part of this test.
                        </p>

                    </div>

                    <div class="form-group full-width">

                        <label class="checkbox-group">

                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                {{ old('is_active', '1') ? 'checked' : '' }}
                            >

                            Active Test

                        </label>

                    </div>

                    <div class="form-group full-width">

                        <button type="submit" class="submit-btn">
                            Add Laboratory Test
                        </button>

                    </div>

                </div>
            </form>

        </section>

        <!-- Test List -->

        <section class="card">

            <div class="list-header">
                <h3>All Laboratory Tests</h3>

                <form
                    action="{{ route('tests.index') }}"
                    method="GET"
                    class="per-page-form"
                >
                    @if($search ?? '')
                        <input type="hidden" name="search" value="{{ $search }}">
                    @endif

                    <label for="per_page">Per page</label>

                    <select name="per_page" id="per_page" onchange="this.form.submit()">
                        @foreach([10, 25, 50, 100] as $option)
                            <option value="{{ $option }}" {{ ($perPage ?? 10) == $option ? 'selected' : '' }}>{{ $option }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <form
                action="{{ route('tests.index') }}"
                method="GET"
                class="search-form"
            >

                <input type="hidden" name="per_page" value="{{ $perPage ?? 10 }}">

                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    placeholder="Search by test code, name, category or parameter"
                >

                <button type="submit" class="search-btn">
                    Search
                </button>

                <a href="{{ route('tests.index') }}" class="reset-btn">
                    Reset
                </a>

            </form>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Test Code</th>
                            <th>Test Name</th>
                            <th>Category</th>
                            <th>Test Parameters</th>
                            <th>Price (PKR)</th>
                            <th>Processing Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($tests as $test)

                            <tr>

                                <td>
                                    {{ $test->test_code }}
                                </td>

                                <td>
                                    {{ $test->name }}
                                </td>

                                <td>
                                    {{ $test->category }}
                                </td>

                                <!-- Simple Parameter Status Only -->

                                <td>
                                    @if($test->parameters->isNotEmpty())

                                        <span class="parameter-status parameters-added">
                                            Parameters Added
                                        </span>

                                    @else

                                        <span class="parameter-status no-parameters">
                                            No Parameters
                                        </span>

                                    @endif

                                    @if($test->subTests->isNotEmpty())

                                        <div style="margin-top:6px;font-size:11px;color:#64748b;">
                                            Sub tests: {{ $test->subTests->pluck('name')->join(', ') }}
                                        </div>

                                    @endif
                                </td>

                                <td>
                                    Rs. {{ number_format($test->default_price, 2) }}
                                </td>

                                <td>
                                    {{ $test->processing_time ?: 'N/A' }}
                                </td>

                                <td>

                                    @if($test->is_active)

                                        <span class="status active-status">
                                            Active
                                        </span>

                                    @else

                                        <span class="status inactive-status">
                                            Inactive
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <div class="action-buttons">

                                        <a
                                            href="{{ route('tests.edit', $test->id) }}"
                                            class="edit-btn"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('tests.destroy', $test->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this test?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="delete-btn"
                                            >
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="8"
                                    style="text-align:center;padding:25px;"
                                >
                                    No laboratory tests found.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="pagination">
                {{ $tests->links('vendor.pagination.medlab') }}
            </div>

        </section>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const container = document.getElementById('parameterContainer');
            const addButton = document.getElementById('addParameterBtn');

            let nextIndex = container.querySelectorAll('.parameter-row').length;

            function createParameterRow(index) {

                const row = document.createElement('div');

                row.className = 'parameter-row';

                row.innerHTML = `
                    <div class="form-group">
                        <label>Parameter</label>
                        <input
                            type="text"
                            name="parameters[${index}][parameter]"
                            placeholder="Example: Hemoglobin"
                        >
                    </div>

                    <div class="form-group">
                        <label>Unit</label>
                        <input
                            type="text"
                            name="parameters[${index}][unit]"
                            placeholder="Example: g/dL"
                        >
                    </div>

                    <div class="form-group">
                        <label>NR (Male)</label>
                        <input
                            type="text"
                            name="parameters[${index}][nr_male]"
                            placeholder="Example: 13.5 - 17.5"
                        >
                    </div>

                    <div class="form-group">
                        <label>NR (Female)</label>
                        <input
                            type="text"
                            name="parameters[${index}][nr_female]"
                            placeholder="Example: 12.0 - 15.5"
                        >
                    </div>

                    <button
                        type="button"
                        class="remove-parameter-btn"
                        title="Remove this row"
                        aria-label="Remove this row"
                    >
                        &times;
                    </button>
                `;

                return row;
            }

            addButton.addEventListener('click', function () {

                const newRow = createParameterRow(nextIndex);

                container.appendChild(newRow);

                nextIndex++;

            });

            container.addEventListener('click', function (event) {

                const removeButton = event.target.closest('.remove-parameter-btn');

                if (!removeButton || removeButton.disabled) {
                    return;
                }

                const row = removeButton.closest('.parameter-row');

                if (
                    row &&
                    container.querySelectorAll('.parameter-row').length > 1
                ) {
                    row.remove();
                }

            });

            // Sub tests: each block has its own name and parameter rows.
            const subTestContainer = document.getElementById('subTestContainer');
            const addSubTestButton = document.getElementById('addSubTestBtn');

            // Next free sub-test index, from the highest index already
            // in the form, so a removed block never causes a clash.
            function nextSubTestIndex() {

                let highest = -1;

                subTestContainer
                    .querySelectorAll('.subtest-block input[name^="sub_tests["]')
                    .forEach(function (input) {

                        const match = input.name.match(/sub_tests\[(\d+)\]/);

                        if (match) {
                            highest = Math.max(highest, parseInt(match[1], 10));
                        }

                    });

                return highest + 1;
            }

            function createSubParameterRow(subIndex, paramIndex) {

                const row = document.createElement('div');

                row.className = 'parameter-row';

                row.innerHTML = `
                    <div class="form-group">
                        <label>Parameter</label>
                        <input
                            type="text"
                            name="sub_tests[${subIndex}][parameters][${paramIndex}][parameter]"
                            placeholder="Example: Appearance"
                        >
                    </div>

                    <div class="form-group">
                        <label>Unit</label>
                        <input
                            type="text"
                            name="sub_tests[${subIndex}][parameters][${paramIndex}][unit]"
                            placeholder="Example: /HPF"
                        >
                    </div>

                    <div class="form-group">
                        <label>NR (Male)</label>
                        <input
                            type="text"
                            name="sub_tests[${subIndex}][parameters][${paramIndex}][nr_male]"
                            placeholder="Example: Clear"
                        >
                    </div>

                    <div class="form-group">
                        <label>NR (Female)</label>
                        <input
                            type="text"
                            name="sub_tests[${subIndex}][parameters][${paramIndex}][nr_female]"
                            placeholder="Example: Clear"
                        >
                    </div>

                    <button
                        type="button"
                        class="remove-parameter-btn"
                        title="Remove this row"
                        aria-label="Remove this row"
                    >
                        &times;
                    </button>
                `;

                return row;
            }

            function createSubTestBlock(subIndex) {

                const block = document.createElement('div');

                block.className = 'subtest-block';

                block.innerHTML = `
                    <div class="subtest-heading">
                        <div class="form-group">
                            <label>Sub Test Name</label>
                            <input
                                type="text"
                                name="sub_tests[${subIndex}][name]"
                                placeholder="Example: Physical Examination"
                            >
                        </div>

                        <button
                            type="button"
                            class="remove-parameter-btn remove-subtest-btn"
                            title="Remove this sub test"
                            aria-label="Remove this sub test"
                        >
                            &times;
                        </button>
                    </div>

                    <div class="subtest-parameters"></div>

                    <button
                        type="button"
                        class="add-sub-parameter-btn"
                    >
                        + Add Parameter
                    </button>
                `;

                block
                    .querySelector('.subtest-parameters')
                    .appendChild(createSubParameterRow(subIndex, 0));

                return block;
            }

            addSubTestButton.addEventListener('click', function () {

                subTestContainer.appendChild(
                    createSubTestBlock(nextSubTestIndex())
                );

            });

            subTestContainer.addEventListener('click', function (event) {

                const removeSubTestButton = event.target.closest('.remove-subtest-btn');

                if (removeSubTestButton) {

                    const block = removeSubTestButton.closest('.subtest-block');

                    if (block) {
                        block.remove();
                    }

                    return;
                }

                const addParameterButton = event.target.closest('.add-sub-parameter-btn');

                if (addParameterButton) {

                    const block = addParameterButton.closest('.subtest-block');
                    const parametersBox = block.querySelector('.subtest-parameters');

                    // Read the sub-test index from the block's own
                    // name input, so rows always land under the
                    // same sub-test even after a block was removed.
                    const nameInput = block.querySelector(
                        'input[name^="sub_tests["][name$="[name]"]'
                    );
                    const subIndex = nameInput
                        ? nameInput.name.match(/sub_tests\[(\d+)\]/)[1]
                        : 0;

                    // Next free parameter index in this block.
                    let paramIndex = 0;

                    parametersBox
                        .querySelectorAll('.parameter-row input[name*="[parameter]"]')
                        .forEach(function (input) {

                            const match = input.name.match(/\[parameters\]\[(\d+)\]/);

                            if (match) {
                                paramIndex = Math.max(
                                    paramIndex,
                                    parseInt(match[1], 10) + 1
                                );
                            }

                        });

                    parametersBox.appendChild(
                        createSubParameterRow(subIndex, paramIndex)
                    );

                    return;
                }

                const removeButton = event.target.closest('.remove-parameter-btn');

                if (!removeButton || removeButton.disabled) {
                    return;
                }

                const parametersBox = removeButton.closest('.subtest-parameters');

                if (!parametersBox) {
                    return;
                }

                const row = removeButton.closest('.parameter-row');

                if (
                    row &&
                    parametersBox.querySelectorAll('.parameter-row').length > 1
                ) {
                    row.remove();
                }

            });

        });
    </script>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Management | MedLab</title>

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
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            margin-bottom: 25px;
        }

        .card h2 {
            font-size: 19px;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .field input,
        .field textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #dce3ea;
            border-radius: 6px;
            outline: none;
            font-size: 14px;
        }

        .field input:focus,
        .field textarea:focus {
            border-color: #087f8c;
        }

        .full {
            grid-column: 1 / -1;
        }

        .checkbox {
            display: flex !important;
            gap: 9px;
            align-items: center;
            font-size: 14px;
        }

        .checkbox input {
            width: auto;
        }

        button {
            border: none;
            cursor: pointer;
            border-radius: 6px;
            padding: 11px 20px;
            background: #087f8c;
            color: white;
            font-weight: bold;
        }

        button:hover {
            opacity: 0.9;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            padding: 11px;
            border: 1px solid #dce3ea;
            border-radius: 6px;
        }

        .reset {
            background: #64748b;
            text-decoration: none;
            color: white;
            padding: 11px 18px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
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
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #edf0f3;
            font-size: 13px;
            white-space: nowrap;
        }

        th {
            background: #f7f9fb;
            color: #526273;
        }

        .edit-btn {
            background: #e5f2ff;
            color: #1765a5;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 12px;
            white-space: nowrap;
        }

        .delete-btn {
            background: #feecec;
            color: #bd4545;
            padding: 8px 12px;
            font-size: 12px;
            white-space: nowrap;
        }

        .success {
            background: #e1f7e9;
            color: #176b38;
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .errors {
            background: #feecec;
            color: #bd4545;
            padding: 13px 30px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .status {
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            background: #e1f7e9;
            color: #176b38;
        }

        .inactive {
            background: #feecec;
            color: #bd4545;
        }

        /* Doctors List Header */
        .doctors-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .doctors-header h2 {
            margin-bottom: 0;
        }

        /* Per Page Dropdown */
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
            padding: 9px 30px 9px 10px;
            border: 1px solid #dce3ea;
            border-radius: 6px;
            background: #ffffff;
            color: #263445;
            font-size: 13px;
            cursor: pointer;
            outline: none;
        }

        .per-page-form select:focus {
            border-color: #087f8c;
        }

        /* Custom Pagination */
        .pagination-wrapper {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 22px;
        }

        .page-link {
            min-width: 36px;
            height: 36px;
            padding: 0 11px;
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

        .empty-message {
            text-align: center;
            padding: 30px !important;
            color: #84939c;
        }

        @media(max-width: 800px) {
            body {
                flex-direction: column;
            }

            .main {
                padding: 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .search-form {
                flex-direction: column;
            }

            .card {
                padding: 18px;
            }

            .doctors-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .pagination-wrapper {
                justify-content: center;
            }
        }

        @media(max-width: 500px) {
            .per-page-form {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>
</head>

<body>

    @include('layouts.admin-sidebar')

    <main class="main">

        <div class="header">
            <h1>Doctor Management</h1>
            <p>Add, search and manage referring doctors.</p>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="errors">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Add New Doctor --}}
        <section class="card">

            <h2>Add New Doctor</h2>

            <form action="{{ route('doctors.store') }}" method="POST">
                @csrf

                <div class="form-grid">

                    <div class="field">
                        <label>Doctor Code *</label>
                        <input
                            type="text"
                            name="doctor_code"
                            value="{{ old('doctor_code') }}"
                            placeholder="DOC-002"
                            required
                        >
                    </div>

                    <div class="field">
                        <label>Doctor Name *</label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Dr. Muhammad Ahmed"
                            required
                        >
                    </div>

                    <div class="field">
                        <label>Qualification</label>
                        <input
                            type="text"
                            name="qualification"
                            value="{{ old('qualification') }}"
                            placeholder="MBBS, FCPS"
                        >
                    </div>

                    <div class="field">
                        <label>Specialization</label>
                        <input
                            type="text"
                            name="specialization"
                            value="{{ old('specialization') }}"
                            placeholder="General Physician"
                        >
                    </div>

                    <div class="field">
                        <label>Clinic / Hospital</label>
                        <input
                            type="text"
                            name="clinic_name"
                            value="{{ old('clinic_name') }}"
                            placeholder="City Medical Center"
                        >
                    </div>

                    <div class="field">
                        <label>Phone</label>
                        <input
                            type="text"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="03XXXXXXXXX"
                        >
                    </div>

                    <div class="field">
                        <label>Email</label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="doctor@example.com"
                        >
                    </div>

                    <div class="field">
                        <label>Address</label>
                        <input
                            type="text"
                            name="address"
                            value="{{ old('address') }}"
                            placeholder="City, Area"
                        >
                    </div>

                    <div class="field full">
                        <label class="checkbox">
                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                {{ old('is_active', '1') ? 'checked' : '' }}
                            >
                            Active Doctor
                        </label>
                    </div>

                    <div class="field full">
                        <button type="submit">
                            Add Doctor
                        </button>
                    </div>

                </div>
            </form>

        </section>

        {{-- Doctors List --}}
        <section class="card">

            <div class="doctors-header">

                <h2>Doctors List</h2>

                {{-- Per Page Dropdown --}}
                <form
                    method="GET"
                    action="{{ route('doctors.index') }}"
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

                </form>

            </div>

            {{-- Search Form --}}
            <form
                action="{{ route('doctors.index') }}"
                method="GET"
                class="search-form"
            >

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search by doctor ID, name, phone or specialization"
                >

                <input
                    type="hidden"
                    name="per_page"
                    value="{{ $perPage }}"
                >

                <button type="submit">
                    Search
                </button>

                <a href="{{ route('doctors.index') }}" class="reset">
                    Reset
                </a>

            </form>

            {{-- Doctors Table --}}
            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>Doctor Code</th>
                            <th>Name</th>
                            <th>Qualification</th>
                            <th>Specialization</th>
                            <th>Clinic / Hospital</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($doctors as $doctor)

                            <tr>

                                <td>{{ $doctor->doctor_code }}</td>

                                <td>{{ $doctor->name }}</td>

                                <td>{{ $doctor->qualification ?? '-' }}</td>

                                <td>{{ $doctor->specialization ?? '-' }}</td>

                                <td>{{ $doctor->clinic_name ?? '-' }}</td>

                                <td>{{ $doctor->phone ?? '-' }}</td>

                                <td>
                                    <span class="status {{ $doctor->is_active ? '' : 'inactive' }}">
                                        {{ $doctor->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>

                                <td>
                                    <div style="display:flex; gap:8px; align-items:center;">

                                        <a
                                            href="{{ route('doctors.edit', $doctor->id) }}"
                                            class="edit-btn"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('doctors.destroy', $doctor->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this doctor?')"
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
                                <td colspan="8" class="empty-message">
                                    No doctors found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Custom Pagination --}}
            @if($doctors->hasPages())

                @php
                    $currentPage = $doctors->currentPage();
                    $lastPage = $doctors->lastPage();

                    $startPage = max(1, $currentPage - 1);
                    $endPage = min($lastPage, $currentPage + 1);
                @endphp

                <div class="pagination-wrapper">

                    {{-- Previous --}}
                    @if($doctors->onFirstPage())

                        <span class="page-link disabled">
                            Previous
                        </span>

                    @else

                        <a
                            href="{{ $doctors->previousPageUrl() }}"
                            class="page-link"
                        >
                            Previous
                        </a>

                    @endif

                    {{-- First Page --}}
                    @if($startPage > 1)

                        <a
                            href="{{ $doctors->url(1) }}"
                            class="page-link"
                        >
                            1
                        </a>

                        @if($startPage > 2)
                            <span class="page-dots">...</span>
                        @endif

                    @endif

                    {{-- Nearby Pages --}}
                    @for($page = $startPage; $page <= $endPage; $page++)

                        @if($page == $currentPage)

                            <span class="page-link active">
                                {{ $page }}
                            </span>

                        @else

                            <a
                                href="{{ $doctors->url($page) }}"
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
                            href="{{ $doctors->url($lastPage) }}"
                            class="page-link"
                        >
                            {{ $lastPage }}
                        </a>

                    @endif

                    {{-- Next --}}
                    @if($doctors->hasMorePages())

                        <a
                            href="{{ $doctors->nextPageUrl() }}"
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

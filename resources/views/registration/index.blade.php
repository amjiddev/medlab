<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration | MedLab</title>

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
            margin-left: 0;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .admin {
            background: white;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 14px;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 14px;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert ul {
            margin: 8px 0 0 20px;
        }

        .registration-layout {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(300px, 0.95fr);
            gap: 22px;
            align-items: start;
        }

        .left-column {
            min-width: 0;
        }

        .form-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e7edf1;
            margin-bottom: 22px;
        }

        .form-card h3 {
            color: #173f50;
            margin-bottom: 22px;
            padding-bottom: 14px;
            border-bottom: 1px solid #edf1f4;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: bold;
            color: #526873;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce5e9;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
            background: white;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #087e8b;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .test-sidebar {
            background: white;
            border: 1px solid #e7edf1;
            border-radius: 12px;
            padding: 22px;
            position: sticky;
            top: 20px;
        }

        .test-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #edf1f4;
        }

        .test-heading h3 {
            font-size: 17px;
            color: #173f50;
        }

        .selected-count {
            background: #eef3f5;
            color: #526873;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            white-space: nowrap;
        }

        .test-search {
            display: flex;
            gap: 8px;
            margin-bottom: 15px;
        }

        .test-search input {
            width: 100%;
            min-width: 0;
            padding: 12px;
            border: 1px solid #dce5e9;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
        }

        .test-search button {
            padding: 0 15px;
            border: 1px solid #087e8b;
            color: #087e8b;
            background: white;
            border-radius: 7px;
            cursor: pointer;
        }

        .test-search button:hover {
            background: #087e8b;
            color: white;
        }

        .test-list {
            max-height: 430px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 9px;
            padding-right: 4px;
        }

        .test-option {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            border: 1px solid #e1e9ed;
            padding: 13px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.2s;
        }

        .test-option:hover {
            border-color: #087e8b;
            background: #f7fcfc;
        }

        .test-option:has(input:checked) {
            border-color: #087e8b;
            background: #effafa;
        }

        .test-option input {
            width: 16px;
            height: 16px;
            margin-top: 3px;
            accent-color: #087e8b;
            cursor: pointer;
        }

        .test-details {
            flex: 1;
            min-width: 0;
        }

        .test-code {
            display: block;
            color: #087e8b;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .test-name {
            display: block;
            font-size: 13px;
            color: #263b48;
            line-height: 1.4;
        }

        .test-price {
            display: block;
            margin-top: 6px;
            color: #647781;
            font-size: 12px;
        }

        .no-tests {
            color: #788891;
            font-size: 13px;
            padding: 15px 5px;
        }

        .selected-summary {
            border-top: 1px solid #edf1f4;
            margin-top: 18px;
            padding-top: 16px;
        }

        .selected-summary h4 {
            font-size: 14px;
            color: #173f50;
            margin-bottom: 12px;
        }

        .selected-items {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 14px;
            max-height: 130px;
            overflow-y: auto;
        }

        .selected-item {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 12px;
            color: #526873;
        }

        .selected-total {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            color: #173f50;
            padding-top: 12px;
            border-top: 1px solid #edf1f4;
            font-size: 14px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 22px;
        }

        .btn {
            padding: 13px 22px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
        }

        .btn-primary {
            background: #087e8b;
            color: white;
        }

        .btn-secondary {
            background: #e9eff2;
            color: #344b57;
        }

        @media(max-width: 1050px) {
            .registration-layout {
                grid-template-columns: minmax(0, 1fr) 300px;
            }
        }

        @media(max-width: 800px) {
            body {
                flex-direction: column;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .registration-layout {
                grid-template-columns: 1fr;
            }

            .test-sidebar {
                position: static;
            }
        }

        @media(max-width: 500px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .actions {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

    <!-- Common Admin Sidebar -->
    @include('layouts.admin-sidebar')

    <!-- Main Content -->
    <main class="main">

        <header class="topbar">
            <div>
                <h1>New Registration</h1>
                <p style="color:#788891; margin-top:8px; font-size:14px;">
                    Register a new patient and create invoice
                </p>
            </div>

            <div class="admin">
                Welcome, {{ Auth::user()->name }}
            </div>
        </header>

        {{-- Success message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('registration.store') }}"
              id="registrationForm">

            @csrf

            <div class="registration-layout">

                <!-- LEFT COLUMN -->
                <div class="left-column">

                    <section class="form-card">
                        <h3>Patient Information</h3>

                        <div class="form-grid">

                            <div class="form-group">
                                <label>Patient Name *</label>
                                <input type="text" name="name"
                                    value="{{ old('name') }}"
                                    placeholder="Enter patient name" required>
                            </div>

                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" name="phone"
                                    value="{{ old('phone') }}"
                                    placeholder="Enter phone number">
                            </div>

                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" name="email"
                                    value="{{ old('email') }}"
                                    placeholder="Enter email address">
                            </div>

                            <div class="form-group">
                                <label>Gender</label>
                                <select name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Date of Birth</label>
                                <input type="date" name="date_of_birth"
                                    value="{{ old('date_of_birth') }}">
                            </div>

                            <div class="form-group">
                                <label>Age</label>
                                <input type="number" name="age" min="0"
                                    value="{{ old('age') }}"
                                    placeholder="Enter age">
                            </div>

                            <div class="form-group">
                                <label>Registration Date *</label>
                                <input type="date" name="registration_date"
                                    value="{{ old('registration_date', date('Y-m-d')) }}"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>Referring Doctor</label>
                                <select name="doctor_id">
                                    <option value="">Select Doctor</option>
                                    @foreach($doctors as $doctor)
                                        <option value="{{ $doctor->id }}"
                                            {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                            {{ $doctor->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group full-width">
                                <label>Address</label>
                                <textarea name="address" rows="3"
                                    placeholder="Enter patient address">{{ old('address') }}</textarea>
                            </div>

                        </div>
                    </section>

                    <section class="form-card">
                        <h3>Payment Information</h3>

                        <div class="form-grid">

                            <div class="form-group">
                                <label>Discount (PKR)</label>
                                <input type="number" name="discount"
                                    id="discount" min="0" step="0.01"
                                    value="{{ old('discount', 0) }}">
                            </div>

                            <div class="form-group">
                                <label>Paid Amount (PKR)</label>
                                <input type="number" name="paid_amount"
                                    min="0" step="0.01"
                                    value="{{ old('paid_amount', 0) }}">
                            </div>

                            <div class="form-group full-width">
                                <label>Notes</label>
                                <textarea name="notes" rows="3"
                                    placeholder="Additional notes">{{ old('notes') }}</textarea>
                            </div>

                        </div>
                    </section>

                </div>

                <!-- RIGHT TEST SIDEBAR -->
                <aside class="test-sidebar">

                    <div class="test-heading">
                        <h3>Test Groups</h3>
                        <span class="selected-count" id="selectedCount">
                            0 selected
                        </span>
                    </div>

                    <div class="test-search">
                        <input type="text" id="testSearch"
                            placeholder="Enter Name or Code">
                        <button type="button" id="searchButton">Search</button>
                    </div>

                    <div class="test-list" id="testList">

                        @forelse($tests as $test)
                            <label class="test-option"
                                data-search="{{ strtolower($test->name . ' ' . $test->test_code) }}">

                                <input type="checkbox"
                                    name="tests[]"
                                    value="{{ $test->id }}"
                                    class="test-checkbox"
                                    data-name="{{ $test->name }}"
                                    data-price="{{ $test->default_price }}"
                                    {{ in_array($test->id, old('tests', [])) ? 'checked' : '' }}>

                                <span class="test-details">
                                    <span class="test-code">
                                        {{ $test->test_code }}
                                    </span>

                                    <span class="test-name">
                                        {{ $test->name }}
                                    </span>

                                    <span class="test-price">
                                        Rs. {{ number_format($test->default_price, 2) }}
                                    </span>
                                </span>

                            </label>
                        @empty
                            <p class="no-tests">No active tests available.</p>
                        @endforelse

                        <p class="no-tests" id="noSearchResults"
                            style="display:none;">
                            No matching tests found.
                        </p>

                    </div>

                    <div class="selected-summary">
                        <h4>Selected Tests</h4>

                        <div class="selected-items" id="selectedItems">
                            <p class="no-tests">No tests selected yet.</p>
                        </div>

                        <div class="selected-total">
                            <span>Total</span>
                            <span id="testTotal">Rs. 0.00</span>
                        </div>
                    </div>

                </aside>

            </div>

            <div class="actions">
                <button type="reset" class="btn btn-secondary">
                    Reset Form
                </button>

                <button type="submit" class="btn btn-primary">
                    Register Patient
                </button>
            </div>

        </form>

    </main>

<script>
    const searchInput = document.getElementById('testSearch');
    const searchButton = document.getElementById('searchButton');
    const testOptions = document.querySelectorAll('.test-option');
    const testCheckboxes = document.querySelectorAll('.test-checkbox');

    function searchTests() {
        const query = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        testOptions.forEach(option => {
            const searchText = option.dataset.search || '';
            const matched = searchText.includes(query);

            option.style.display = matched ? 'flex' : 'none';

            if (matched) visibleCount++;
        });

        document.getElementById('noSearchResults').style.display =
            visibleCount === 0 && testOptions.length > 0 ? 'block' : 'none';
    }

    searchInput.addEventListener('input', searchTests);
    searchButton.addEventListener('click', searchTests);

    function updateSelectedTests() {
        const selected = document.querySelectorAll('.test-checkbox:checked');
        const selectedItems = document.getElementById('selectedItems');

        let total = 0;
        selectedItems.innerHTML = '';

        document.getElementById('selectedCount').textContent =
            selected.length + ' selected';

        if (selected.length === 0) {
            selectedItems.innerHTML =
                '<p class="no-tests">No tests selected yet.</p>';
        }

        selected.forEach(checkbox => {
            const name = checkbox.dataset.name;
            const price = parseFloat(checkbox.dataset.price) || 0;

            total += price;

            const item = document.createElement('div');
            item.className = 'selected-item';

            const itemName = document.createElement('span');
            itemName.textContent = name;

            const itemPrice = document.createElement('strong');
            itemPrice.textContent = 'Rs. ' + price.toFixed(2);

            item.appendChild(itemName);
            item.appendChild(itemPrice);
            selectedItems.appendChild(item);
        });

        document.getElementById('testTotal').textContent =
            'Rs. ' + total.toFixed(2);
    }

    testCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedTests);
    });

    document.getElementById('registrationForm').addEventListener('reset', () => {
        setTimeout(() => {
            searchInput.value = '';
            searchTests();
            updateSelectedTests();
        }, 0);
    });

    // Display previously selected tests after validation redirect.
    updateSelectedTests();
</script>

</body>
</html>

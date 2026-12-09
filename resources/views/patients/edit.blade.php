<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Patient | MedLab</title>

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
            gap: 15px;
            margin-bottom: 25px;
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

        .form-card {
            background: white;
            padding: 28px;
            border: 1px solid #e7edf1;
            border-radius: 12px;
            max-width: 950px;
        }

        .form-heading {
            font-size: 18px;
            margin-bottom: 6px;
        }

        .form-description {
            color: #84939c;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .patient-code {
            padding: 12px 14px;
            background: #e8f5f5;
            border-radius: 7px;
            color: #087e8b;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 22px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .form-group {
            min-width: 0;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #475569;
            margin-bottom: 8px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dbe4e9;
            border-radius: 7px;
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #263b48;
            outline: none;
            background: white;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #087e8b;
        }

        textarea {
            min-height: 95px;
            resize: vertical;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .invalid {
            border-color: #dc2626;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #edf1f4;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 20px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        .save-btn {
            background: #087e8b;
            color: white;
        }

        .save-btn:hover {
            background: #066671;
        }

        .cancel-btn {
            background: #64748b;
            color: white;
        }

        .cancel-btn:hover {
            background: #475569;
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
            }

            .form-card {
                padding: 20px;
            }
        }

        @media(max-width: 550px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full-width {
                grid-column: auto;
            }

            .form-actions {
                flex-direction: column;
            }

            .form-actions .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    @include('layouts.admin-sidebar')

    <main class="main">

        <header class="topbar">
            <h1>Edit Patient</h1>

            <div class="admin">
                Welcome, {{ Auth::user()->name }}
            </div>
        </header>

        <section class="form-card">

            <h3 class="form-heading">Update Patient Information</h3>

            <p class="form-description">
                Edit the patient's personal and contact information below.
            </p>

            <div class="patient-code">
                Patient ID: {{ $patient->patient_code }}
            </div>

            <form
                action="{{ route('patients.update', $patient->id) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <div class="form-grid">

                    <div class="form-group">
                        <label for="name">Patient Name *</label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $patient->name) }}"
                            class="@error('name') invalid @enderror"
                            required
                        >

                        @error('name')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>

                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone', $patient->phone) }}"
                            class="@error('phone') invalid @enderror"
                        >

                        @error('phone')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $patient->email) }}"
                            class="@error('email') invalid @enderror"
                        >

                        @error('email')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender</label>

                        <select
                            id="gender"
                            name="gender"
                            class="@error('gender') invalid @enderror"
                        >
                            <option value="">Select Gender</option>

                            <option value="male"
                                {{ old('gender', $patient->gender) == 'male' ? 'selected' : '' }}>
                                Male
                            </option>

                            <option value="female"
                                {{ old('gender', $patient->gender) == 'female' ? 'selected' : '' }}>
                                Female
                            </option>

                            <option value="other"
                                {{ old('gender', $patient->gender) == 'other' ? 'selected' : '' }}>
                                Other
                            </option>
                        </select>

                        @error('gender')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="date_of_birth">Date of Birth</label>

                        <input
                            type="date"
                            id="date_of_birth"
                            name="date_of_birth"
                            value="{{ old('date_of_birth', $patient->date_of_birth ? \Carbon\Carbon::parse($patient->date_of_birth)->format('Y-m-d') : '') }}"
                            class="@error('date_of_birth') invalid @enderror"
                        >

                        @error('date_of_birth')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="age">Age (Years)</label>

                        <input
                            type="number"
                            id="age"
                            name="age"
                            min="0"
                            max="150"
                            value="{{ old('age', $patient->age) }}"
                            class="@error('age') invalid @enderror"
                        >

                        @error('age')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label for="address">Address</label>

                        <textarea
                            id="address"
                            name="address"
                            class="@error('address') invalid @enderror"
                        >{{ old('address', $patient->address) }}</textarea>

                        @error('address')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label for="notes">Notes</label>

                        <textarea
                            id="notes"
                            name="notes"
                            class="@error('notes') invalid @enderror"
                        >{{ old('notes', $patient->notes) }}</textarea>

                        @error('notes')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="form-actions">

                    <a
                        href="{{ route('patients.index') }}"
                        class="btn cancel-btn"
                    >
                        Cancel
                    </a>

                    <button type="submit" class="btn save-btn">
                        Update Patient
                    </button>

                </div>

            </form>

        </section>

    </main>

</body>
</html>

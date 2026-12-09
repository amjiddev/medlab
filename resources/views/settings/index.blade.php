<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratory Settings | MedLab</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #263238;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #073b46;
            color: white;
            padding: 25px 15px;
            flex-shrink: 0;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 35px;
            font-size: 25px;
        }

        .sidebar a {
            display: block;
            color: #d9e8eb;
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 7px;
            border-radius: 6px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #087f8c;
            color: white;
        }

        .main {
            flex: 1;
            padding: 35px;
            min-width: 0;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 27px;
            margin-bottom: 7px;
        }

        .page-header p {
            color: #64748b;
            font-size: 14px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 28px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
            max-width: 950px;
        }

        .section-title {
            color: #087f8c;
            font-size: 17px;
            font-weight: bold;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 12px;
            margin: 25px 0 18px;
        }

        .section-title:first-child {
            margin-top: 0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            margin-bottom: 5px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            outline: none;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        input:focus,
        textarea:focus {
            border-color: #087f8c;
            box-shadow: 0 0 0 2px rgba(8,127,140,0.1);
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .help-text {
            color: #64748b;
            font-size: 12px;
            margin-top: 5px;
            line-height: 1.5;
        }

        .logo-preview {
            margin-bottom: 15px;
        }

        .logo-preview img {
            max-width: 180px;
            max-height: 110px;
            object-fit: contain;
            padding: 8px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
        }

        /* Report Header Toggle */
        .header-toggle-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .toggle-info {
            flex: 1;
        }

        .toggle-info label {
            font-size: 14px;
            color: #263238;
            margin-bottom: 5px;
        }

        .toggle-info p {
            font-size: 12px;
            color: #64748b;
            line-height: 1.5;
        }

        .toggle-control {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .toggle-status {
            font-size: 12px;
            font-weight: bold;
            color: #64748b;
            min-width: 28px;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 52px;
            height: 28px;
            margin: 0;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
            position: absolute;
        }

        .switch-slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background: #cbd5e1;
            border-radius: 30px;
            transition: 0.3s;
        }

        .switch-slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 4px;
            bottom: 4px;
            background: white;
            border-radius: 50%;
            transition: 0.3s;
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }

        .switch input:checked + .switch-slider {
            background: #087f8c;
        }

        .switch input:checked + .switch-slider:before {
            transform: translateX(24px);
        }

        .switch input:focus-visible + .switch-slider {
            outline: 3px solid rgba(8,127,140,0.25);
            outline-offset: 3px;
        }

        .save-btn {
            background: #087f8c;
            color: white;
            border: none;
            padding: 13px 25px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 25px;
        }

        .save-btn:hover {
            background: #066570;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .logout-form button {
            width: 100%;
            text-align: left;
            background: transparent;
            border: none;
            color: #d9e8eb;
            padding: 13px 15px;
            cursor: pointer;
            font-size: 14px;
        }

        .logout-form button:hover {
            background: #087f8c;
            border-radius: 6px;
        }

        @media(max-width: 800px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .main {
                padding: 20px;
            }
        }

        @media(max-width: 550px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }

            .card {
                padding: 18px;
            }

            .header-toggle-box {
                align-items: flex-start;
            }

            .toggle-control {
                gap: 6px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    @include('layouts.admin-sidebar')

    <main class="main">

        <div class="page-header">
            <h1>Laboratory Settings</h1>
            <p>Manage your laboratory information, logo and report details.</p>
        </div>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error">
                <strong>Please fix the following errors:</strong>

                <ul style="margin: 8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">

            <form
                action="{{ route('settings.update') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf
                @method('PUT')

                {{-- Laboratory Information --}}
                <div class="section-title">
                    Laboratory Information
                </div>

                <div class="form-grid">

                    <div class="form-group full-width">
                        <label>Laboratory Name *</label>

                        <input
                            type="text"
                            name="lab_name"
                            value="{{ old('lab_name', $settings['lab_name'] ?? 'MEDLAB') }}"
                            required
                        >
                    </div>

                    <div class="form-group full-width">
                        <label>Laboratory Logo</label>

                        @if(!empty($settings['lab_logo']))
                            <div class="logo-preview">

                                <img
                                    src="{{ asset('storage/' . $settings['lab_logo']) }}"
                                    alt="Current Laboratory Logo"
                                >

                                <p class="help-text">
                                    Current laboratory logo
                                </p>

                            </div>
                        @else
                            <p class="help-text" style="margin-bottom: 10px;">
                                No logo uploaded yet.
                            </p>
                        @endif

                        <input
                            type="file"
                            name="logo"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        >

                        <p class="help-text">
                            Allowed formats: JPG, JPEG, PNG and WEBP.
                            Maximum size: 2 MB.
                            Leave empty to keep the current logo.
                        </p>
                    </div>

                    <div class="form-group full-width">
                        <label>Laboratory Address</label>

                        <textarea name="lab_address">{{ old('lab_address', $settings['lab_address'] ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Phone Number</label>

                        <input
                            type="text"
                            name="lab_phone"
                            value="{{ old('lab_phone', $settings['lab_phone'] ?? '') }}"
                        >
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>

                        <input
                            type="email"
                            name="lab_email"
                            value="{{ old('lab_email', $settings['lab_email'] ?? '') }}"
                        >
                    </div>

                </div>


                {{-- Report Configuration --}}
                <div class="section-title">
                    Report Configuration
                </div>

                <div class="form-grid">

                    {{-- Report Header ON/OFF Toggle --}}
                    <div class="form-group full-width">

                        <div class="header-toggle-box">

                            <div class="toggle-info">

                                <label for="report_header_enabled">
                                    Show Laboratory Header on Reports
                                </label>

                                <p>
                                    Turn ON to display laboratory logo, name,
                                    email, phone number and address on printed
                                    and downloaded reports. Turn OFF to hide
                                    the complete laboratory header.
                                </p>

                            </div>

                            <div class="toggle-control">

                                <span class="toggle-status" id="toggleStatus">
                                    {{ old('report_header_enabled', $settings['report_header_enabled'] ?? '1') == '1' ? 'ON' : 'OFF' }}
                                </span>

                                {{-- Unchecked state --}}
                                <input
                                    type="hidden"
                                    name="report_header_enabled"
                                    value="0"
                                >

                                <label class="switch" for="report_header_enabled">

                                    <input
                                        type="checkbox"
                                        id="report_header_enabled"
                                        name="report_header_enabled"
                                        value="1"
                                        {{ old('report_header_enabled', $settings['report_header_enabled'] ?? '1') == '1' ? 'checked' : '' }}
                                    >

                                    <span class="switch-slider"></span>

                                </label>

                            </div>

                        </div>

                    </div>


                    {{-- Report Header Text --}}
                    <div class="form-group full-width">

                        <label>Report Header</label>

                        <textarea
                            name="report_header"
                            placeholder="Enter additional report heading information"
                        >{{ old('report_header', $settings['report_header'] ?? '') }}</textarea>

                        <p class="help-text">
                            Optional text displayed in laboratory reports.
                        </p>

                    </div>


                    {{-- Report Footer --}}
                    <div class="form-group full-width">

                        <label>Report Footer</label>

                        <textarea
                            name="report_footer"
                            placeholder="Enter report footer information"
                        >{{ old('report_footer', $settings['report_footer'] ?? '') }}</textarea>

                    </div>


                    {{-- Authorized Signature --}}
                    <div class="form-group full-width">

                        <label>Authorized Signature Name</label>

                        <input
                            type="text"
                            name="authorized_signature"
                            value="{{ old('authorized_signature', $settings['authorized_signature'] ?? '') }}"
                            placeholder="Enter authorized person's name"
                        >

                    </div>

                </div>


                <button type="submit" class="save-btn">
                    Save Laboratory Settings
                </button>

            </form>

        </div>

    </main>

</div>

<script>
    const headerToggle = document.getElementById('report_header_enabled');
    const toggleStatus = document.getElementById('toggleStatus');

    headerToggle.addEventListener('change', function () {
        toggleStatus.textContent = this.checked ? 'ON' : 'OFF';
    });
</script>

</body>
</html>

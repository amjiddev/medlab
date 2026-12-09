<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page Settings | MedLab</title>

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
            max-width: 1100px;
            margin-bottom: 25px;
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

        .section-description {
            color: #64748b;
            font-size: 13px;
            margin: -8px 0 18px;
            line-height: 1.6;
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

        input[type="text"],
        input[type="file"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            outline: none;
            font-size: 14px;
            font-family: Arial, sans-serif;
            background: white;
        }

        input:focus,
        textarea:focus {
            border-color: #087f8c;
            box-shadow: 0 0 0 2px rgba(8,127,140,0.1);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
            line-height: 1.5;
        }

        .help-text {
            color: #64748b;
            font-size: 12px;
            margin-top: 5px;
            line-height: 1.5;
        }

        .image-preview {
            margin-bottom: 15px;
        }

        .image-preview img {
            max-width: 250px;
            max-height: 150px;
            object-fit: cover;
            padding: 6px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
        }

        .toggle-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            padding: 13px;
            margin-top: 12px;
        }

        .toggle-box input[type="checkbox"] {
            width: 17px;
            height: 17px;
            accent-color: #087f8c;
            cursor: pointer;
        }

        .toggle-box label {
            margin: 0;
            cursor: pointer;
            font-weight: normal;
        }

        .save-btn {
            background: #087f8c;
            color: white;
            border: none;
            padding: 14px 26px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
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
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">
        <h2>MEDLAB</h2>

        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('registration.index') }}">Registration</a>
        <a href="{{ route('patients.index') }}">Patients</a>
        <a href="{{ route('tests.index') }}">Test Management</a>
        <a href="{{ route('doctors.index') }}">Doctors</a>
        <a href="{{ route('results.index') }}">Test Results</a>
        <a href="{{ route('reports.history') }}">Report History</a>
        <a href="{{ route('payments.index') }}">Payments</a>
        <a href="{{ route('activity-logs.index') }}">Activity Logs</a>
        <a href="{{ route('settings.index') }}">Laboratory Settings</a>
        <a href="{{ route('home-page-settings.index') }}" class="active">
            Home Page Settings
        </a>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </aside>

    <main class="main">

        <div class="page-header">
            <h1>Home Page Settings</h1>
            <p>Manage your public website homepage content, images and sections.</p>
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

        <form action="{{ route('home-page-settings.update') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <!-- Hero Section -->
            <div class="card">

                <div class="section-title">Hero Section</div>

                <p class="section-description">
                    This is the main banner visitors see when they open your website.
                </p>

                <div class="form-grid">

                    <div class="form-group full-width">
                        <label>Hero Heading</label>
                        <input
                            type="text"
                            name="home_hero_title"
                            value="{{ old('home_hero_title', $settings['home_hero_title'] ?? 'Reliable Laboratory Testing Services') }}"
                            placeholder="Enter homepage main heading"
                        >
                    </div>

                    <div class="form-group full-width">
                        <label>Hero Description</label>
                        <textarea
                            name="home_hero_description"
                            placeholder="Write a short introduction for your laboratory"
                        >{{ old('home_hero_description', $settings['home_hero_description'] ?? 'Accurate testing, trusted results and professional laboratory services.') }}</textarea>
                    </div>


                    <div class="form-group">
                        <label>Hero Background Image</label>

                        @if(!empty($settings['home_hero_image']))
                            <div class="image-preview">
                                <img
                                    src="{{ asset('storage/' . $settings['home_hero_image']) }}"
                                    alt="Current Hero Image"
                                >
                                <p class="help-text">Current hero image</p>
                            </div>
                        @else
                            <p class="help-text" style="margin-bottom: 10px;">
                                No hero image uploaded yet.
                            </p>
                        @endif

                        <input
                            type="file"
                            name="home_hero_image"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        >

                        <p class="help-text">
                            JPG, PNG or WEBP. Maximum 4 MB.
                        </p>
                    </div>

                    <div class="form-group full-width">
                        <div class="toggle-box">
                            <input type="hidden" name="home_hero_button_visible" value="0">
                            <input
                                type="checkbox"
                                id="home_hero_button_visible"
                                name="home_hero_button_visible"
                                value="1"
                                @checked(old('home_hero_button_visible', $settings['home_hero_button_visible'] ?? '1') == '1')
                            >
                            <label for="home_hero_button_visible">
                                Show hero button
                            </label>
                        </div>
                    </div>

                </div>

            </div>


            <!-- About Section -->
            <div class="card">

                <div class="section-title">About Laboratory Section</div>

                <div class="form-grid">

                    <div class="form-group full-width">
                        <label>About Heading</label>
                        <input
                            type="text"
                            name="home_about_title"
                            value="{{ old('home_about_title', $settings['home_about_title'] ?? 'About Our Laboratory') }}"
                        >
                    </div>

                    <div class="form-group full-width">
                        <label>About Description</label>
                        <textarea
                            name="home_about_description"
                            placeholder="Write information about your laboratory"
                        >{{ old('home_about_description', $settings['home_about_description'] ?? 'We provide professional laboratory testing services with a focus on accuracy, quality and patient care.') }}</textarea>
                    </div>

                    <div class="form-group full-width">
                        <label>About Section Image</label>

                        @if(!empty($settings['home_about_image']))
                            <div class="image-preview">
                                <img
                                    src="{{ asset('storage/' . $settings['home_about_image']) }}"
                                    alt="Current About Image"
                                >
                                <p class="help-text">Current about image</p>
                            </div>
                        @else
                            <p class="help-text" style="margin-bottom: 10px;">
                                No about image uploaded yet.
                            </p>
                        @endif

                        <input
                            type="file"
                            name="home_about_image"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        >

                        <p class="help-text">
                            JPG, PNG or WEBP. Maximum 4 MB.
                        </p>
                    </div>

                    <div class="form-group full-width">
                        <div class="toggle-box">
                            <input type="hidden" name="home_about_visible" value="0">
                            <input
                                type="checkbox"
                                id="home_about_visible"
                                name="home_about_visible"
                                value="1"
                                @checked(old('home_about_visible', $settings['home_about_visible'] ?? '1') == '1')
                            >
                            <label for="home_about_visible">
                                Show About section on homepage
                            </label>
                        </div>
                    </div>

                </div>

            </div>


            <!-- Tests Section -->
            <div class="card">

                <div class="section-title">Laboratory Tests Section</div>

                <p class="section-description">
                    Active tests are automatically loaded from Test Management.
                    You can manage their heading and visibility here.
                </p>

                <div class="form-grid">

                    <div class="form-group full-width">
                        <label>Tests Section Heading</label>
                        <input
                            type="text"
                            name="home_tests_title"
                            value="{{ old('home_tests_title', $settings['home_tests_title'] ?? 'Our Laboratory Tests') }}"
                        >
                    </div>

                    <div class="form-group full-width">
                        <label>Tests Section Description</label>
                        <textarea
                            name="home_tests_description"
                        >{{ old('home_tests_description', $settings['home_tests_description'] ?? 'Explore our available laboratory tests and diagnostic services.') }}</textarea>
                    </div>

                    <div class="form-group full-width">
                        <div class="toggle-box">
                            <input type="hidden" name="home_tests_visible" value="0">
                            <input
                                type="checkbox"
                                id="home_tests_visible"
                                name="home_tests_visible"
                                value="1"
                                @checked(old('home_tests_visible', $settings['home_tests_visible'] ?? '1') == '1')
                            >
                            <label for="home_tests_visible">
                                Show Laboratory Tests section on homepage
                            </label>
                        </div>
                    </div>

                </div>

            </div>


            <!-- Contact Section -->
            <div class="card">

                <div class="section-title">Contact Section</div>

                <p class="section-description">
                    Laboratory contact details are taken from Laboratory Settings.
                    Here you can manage the contact section heading and description.
                </p>

                <div class="form-grid">

                    <div class="form-group full-width">
                        <label>Contact Heading</label>
                        <input
                            type="text"
                            name="home_contact_title"
                            value="{{ old('home_contact_title', $settings['home_contact_title'] ?? 'Contact Our Laboratory') }}"
                        >
                    </div>

                    <div class="form-group full-width">
                        <label>Contact Description</label>
                        <textarea
                            name="home_contact_description"
                        >{{ old('home_contact_description', $settings['home_contact_description'] ?? 'For information about our services, please contact our laboratory.') }}</textarea>
                    </div>

                    <div class="form-group full-width">
                        <div class="toggle-box">
                            <input type="hidden" name="home_contact_visible" value="0">
                            <input
                                type="checkbox"
                                id="home_contact_visible"
                                name="home_contact_visible"
                                value="1"
                                @checked(old('home_contact_visible', $settings['home_contact_visible'] ?? '1') == '1')
                            >
                            <label for="home_contact_visible">
                                Show Contact section on homepage
                            </label>
                        </div>
                    </div>

                </div>

            </div>


            <!-- Footer Section -->
            <div class="card">

                <div class="section-title">Footer Settings</div>

                <div class="form-grid">

                    <div class="form-group full-width">
                        <label>Footer Description</label>
                        <textarea
                            name="home_footer_description"
                            placeholder="Write footer description"
                        >{{ old('home_footer_description', $settings['home_footer_description'] ?? 'Providing reliable and professional laboratory diagnostic services.') }}</textarea>
                    </div>

                    <div class="form-group full-width">
                        <div class="toggle-box">
                            <input type="hidden" name="home_footer_visible" value="0">
                            <input
                                type="checkbox"
                                id="home_footer_visible"
                                name="home_footer_visible"
                                value="1"
                                @checked(old('home_footer_visible', $settings['home_footer_visible'] ?? '1') == '1')
                            >
                            <label for="home_footer_visible">
                                Show footer description
                            </label>
                        </div>
                    </div>

                </div>

            </div>


            <button type="submit" class="save-btn">
                Save Homepage Settings
            </button>

        </form>

    </main>

</div>

</body>
</html>

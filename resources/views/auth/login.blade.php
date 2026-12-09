<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | MedLab</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #e9f5f8, #dcecf4);
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 12px 40px rgba(20, 70, 90, 0.12);
        }

        .logo {
            width: 65px;
            height: 65px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #087e8b;
            color: white;
            border-radius: 16px;
            font-size: 25px;
            font-weight: bold;
        }

        h1 {
            text-align: center;
            color: #173b4a;
            font-size: 26px;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #71838d;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #344b57;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d8e2e8;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #087e8b;
            box-shadow: 0 0 0 3px rgba(8, 126, 139, 0.1);
        }

        /* Password Wrapper */
        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .password-wrapper input {
            padding-right: 45px !important;
        }

        /* Eye Toggle Button */
        .password-toggle {
            position: absolute;
            top: 50%;
            right: 13px;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #71838d;
            cursor: pointer;
            width: auto;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s ease;
        }

        .password-toggle:hover {
            background: transparent;
            color: #087e8b;
        }

        .password-toggle:focus {
            outline: none;
            box-shadow: none;
        }

        .password-toggle svg {
            width: 20px;
            height: 20px;
            display: block;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #607580;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .remember input {
            cursor: pointer;
            accent-color: #087e8b;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #087e8b;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .login-button:hover {
            background: #066874;
        }

        .error {
            color: #d93025;
            font-size: 13px;
            margin-top: 7px;
        }

        .footer {
            text-align: center;
            color: #8a9ba3;
            font-size: 12px;
            margin-top: 25px;
        }

        @media(max-width: 480px) {
            .login-card {
                padding: 30px 22px;
            }
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="logo">ML</div>

        <h1>MedLab</h1>

        <p class="subtitle">
            Laboratory Management System
        </p>

        <form method="POST" action="{{ url('/login') }}">

            @csrf

            {{-- Email Address --}}
            <div class="form-group">

                <label for="email">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    required
                    autofocus
                    autocomplete="username"
                >

                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            {{-- Password --}}
            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        id="passwordToggle"
                        onclick="toggleLoginPassword()"
                        aria-label="Show password"
                        title="Show password"
                    >

                        {{-- Eye Icon --}}
                        <svg
                            id="eyeIcon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>

                    </button>

                </div>

                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            {{-- Remember Me --}}
            <label class="remember">

                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                >

                Remember me

            </label>

            {{-- Login Button --}}
            <button type="submit" class="login-button">
                Login to Dashboard
            </button>

        </form>

        <div class="footer">
            © {{ date('Y') }} MedLab. All rights reserved.
        </div>

    </div>

    <script>

        function toggleLoginPassword() {

            const passwordInput = document.getElementById('password');

            const toggleButton = document.getElementById('passwordToggle');

            if (passwordInput.type === 'password') {

                // Show Password
                passwordInput.type = 'text';

                // Eye Off Icon
                toggleButton.innerHTML = `
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M3 3l18 18"/>
                        <path d="M10.6 10.6a2 2 0 002.8 2.8"/>
                        <path d="M9.9 5.2A10.8 10.8 0 0112 5c6.5 0 10 7 10 7a15.5 15.5 0 01-3 3.8"/>
                        <path d="M6.6 6.6C3.6 8.3 2 12 2 12s3.5 7 10 7c1.4 0 2.7-.3 3.8-.8"/>
                    </svg>
                `;

                toggleButton.setAttribute('aria-label', 'Hide password');

                toggleButton.setAttribute('title', 'Hide password');

            } else {

                // Hide Password
                passwordInput.type = 'password';

                // Eye Icon
                toggleButton.innerHTML = `
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                `;

                toggleButton.setAttribute('aria-label', 'Show password');

                toggleButton.setAttribute('title', 'Show password');

            }

        }

    </script>

</body>
</html>

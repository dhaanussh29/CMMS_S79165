<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHIPYARD CMMS - Login</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #1a3c6e;
            --navy-dark: #0f2545;
            --navy-light: #2d4a77;
            --accent: #e87d2f;
            --light: #f8f9fa;
            --gray: #6c757d;
            --success: #28a745;
            --danger: #dc3545;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            margin: 0;
            height: 100vh;
            overflow: hidden;
            display: flex;
        }

        /* ===== LEFT PANEL - MARITIME BRANDING ===== */
        .brand-panel {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-dark) 100%);
            color: #ffffff;
            padding: 3rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            min-height: 100vh;
            box-sizing: border-box;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            opacity: 0.3;
            pointer-events: none;
        }

        .brand-panel > * {
            position: relative;
            z-index: 1;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.1);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .brand-badge i {
            color: var(--accent);
        }

        .brand-panel h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0 0 1rem 0;
            line-height: 1.2;
        }

        .brand-panel h1 .accent {
            color: var(--accent);
        }

        .brand-panel p {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.8);
            margin: 0 0 2rem 0;
            line-height: 1.6;
            max-width: 400px;
        }

        .brand-features {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .brand-feature {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.9);
        }

        .brand-feature i {
            color: var(--accent);
            width: 20px;
        }

        /* Decorative elements */
        .decor-circle {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .decor-circle-1 {
            width: 300px;
            height: 300px;
            top: -100px;
            left: -100px;
            border-color: rgba(232, 125, 47, 0.2);
        }
        .decor-circle-2 {
            width: 200px;
            height: 200px;
            bottom: -50px;
            right: -50px;
            border-color: rgba(232, 125, 47, 0.15);
        }

        /* ===== RIGHT PANEL - LOGIN FORM ===== */
        .form-panel {
            background: #ffffff;
            padding: 3rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 100vh;
            box-sizing: border-box;
            max-width: 440px;
            margin: 0 auto;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-header .logo {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--navy);
            font-size: 1.5rem;
            font-weight: 700;
            text-decoration: none;
            margin-bottom: 1rem;
        }

        .form-header .logo i {
            color: var(--accent);
        }

        .form-header h2 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--navy);
            margin: 0 0 0.5rem 0;
        }

        .form-header p {
            color: var(--gray);
            font-size: 0.95rem;
            margin: 0;
        }

        .welcome-back {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e9ecef;
        }

        .welcome-back h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--navy);
            margin: 0;
        }

        .welcome-back a {
            color: var(--navy-light);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .welcome-back a:hover {
            color: var(--accent);
        }

        /* ===== FORM ===== */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--navy);
            margin-bottom: 0.5rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            transition: all 0.2s ease;
            font-family: 'Inter', sans-serif;
        }

        .form-control:focus {
            border-color: var(--navy);
            box-shadow: 0 0 0 0.2rem rgba(26, 60, 110, 0.1);
            outline: none;
        }

        .form-control.is-invalid {
            border-color: var(--danger);
        }

        .input-group-password {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: var(--gray);
            cursor: pointer;
            padding: 0.25rem;
            line-height: 1;
        }

        .password-toggle:hover {
            color: var(--navy);
        }

        .password-toggle i {
            font-size: 1rem;
        }

        /* Remember me */
        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
            color: var(--gray);
        }

        .remember-me input {
            width: 1rem;
            height: 1rem;
            accent-color: var(--navy);
        }

        .remember-me label {
            margin: 0;
            cursor: pointer;
        }

        /* ===== BUTTONS ===== */
        .btn-login {
            width: 100%;
            padding: 0.875rem;
            background: var(--navy);
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .btn-login:hover:not(:disabled) {
            background: var(--navy-dark);
            transform: translateY(-1px);
        }

        .btn-login:active:not(:disabled) {
            transform: translateY(0);
        }

        .btn-login:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .btn-login.loading {
            pointer-events: none;
        }

        .btn-login .spinner {
            display: none;
            width: 1rem;
            height: 1rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        .btn-login.loading .spinner {
            display: inline-block;
        }

        .btn-login.loading .btn-text {
            visibility: hidden;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .btn-secondary-outline {
            width: 100%;
            padding: 0.75rem;
            background: transparent;
            border: 1px solid #dee2e6;
            color: var(--gray);
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-secondary-outline:hover {
            background: #f8f9fa;
            border-color: #adb5bd;
            color: var(--navy);
        }

        /* ===== ALERTS ===== */
        .alert {
            padding: 0.875rem 1rem;
            border-radius: 6px;
            border: none;
            font-size: 0.875rem;
            margin-bottom: 1.25rem;
        }

        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border-left: 4px solid var(--danger);
        }

        .alert-danger ul {
            margin: 0;
            padding-left: 1rem;
        }

        .invalid-feedback {
            color: var(--danger);
            font-size: 0.75rem;
            margin-top: 0.25rem;
            display: block;
        }

        /* ===== FOOTER ===== */
        .login-footer {
            margin-top: auto;
            padding-top: 2rem;
            border-top: 1px solid #e9ecef;
            text-align: center;
        }

        .login-footer p {
            font-size: 0.875rem;
            color: var(--gray);
            margin: 0;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 991px) {
            .brand-panel {
                display: none;
            }
            .form-panel {
                max-width: 100%;
                padding: 2rem 1.5rem;
            }
        }

        @media (max-width: 575px) {
            .form-panel {
                padding: 1.5rem 1rem;
            }
            .brand-panel {
                padding: 2rem 1rem;
            }
            .brand-panel h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

    <!-- Left Panel: Maritime Branding -->
    <aside class="brand-panel d-none d-md-flex">
        <div class="decor-circle decor-circle-1"></div>
        <div class="decor-circle decor-circle-2"></div>

        <div class="brand-badge">
            <i class="fa fa-ship"></i> Maritime Engineering
        </div>

        <h1><span class="accent">SHIPYARD</span> CMMS</h1>

        <p>Computerized Maintenance Management System for maritime fleet operations. Manage vessels, assets, maintenance plans, work orders, spare parts, and meter readings with role-based access control.</p>

        <div class="brand-features">
            <div class="brand-feature">
                <i class="fa fa-check-circle"></i>
                <span>Role-based access control</span>
            </div>
            <div class="brand-feature">
                <i class="fa fa-calendar-check"></i>
                <span>Maintenance scheduling</span>
            </div>
            <div class="brand-feature">
                <i class="fa fa-cogs"></i>
                <span>Spare parts inventory</span>
            </div>
            <div class="brand-feature">
                <i class="fa fa-gauge"></i>
                <span>Meter reading tracking</span>
            </div>
        </div>
    </aside>

    <!-- Right Panel: Login Form -->
    <div class="form-panel">
        <div class="form-header">
            <a href="/" class="logo">
                <i class="fa fa-ship"></i>
                <span>SHIPYARD CMMS</span>
            </a>
            <h2>Welcome Back</h2>
            <p>Sign in to your account to continue</p>
        </div>

        <div class="welcome-back">
            <h3>Sign In</h3>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="name@company.com"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group input-group-password">
                <label for="password" class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="••••••••"
                    required
                    autocomplete="current-password"
                >
                <button type="button" class="password-toggle" id="togglePassword" aria-label="Toggle password visibility">
                    <i class="fa fa-eye" id="toggleIcon"></i>
                </button>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="remember-me">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Remember me</label>
            </div>

            <button type="submit" class="btn-login" id="loginBtn">
                <span class="spinner" id="loginSpinner"></span>
                <span class="btn-text">Sign In</span>
            </button>

            <button type="button" class="btn-secondary-outline" onclick="location.href='{{ route('dashboard') }}'">
                <i class="fa fa-arrow-left me-2"></i>Back to Dashboard
            </button>
        </form>

        <div class="login-footer">
            <p>&copy; {{ date('Y') }} SHIPYARD CMMS. Maritime Maintenance Management.</p>
        </div>
    </div>

    <script>
        // Password show/hide toggle
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            toggleIcon.classList.toggle('fa-eye');
            toggleIcon.classList.toggle('fa-eye-slash');
        });

        // Login button loading state
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        const loginSpinner = document.getElementById('loginSpinner');
        const btnText = loginBtn.querySelector('.btn-text');

        loginForm.addEventListener('submit', function () {
            loginBtn.classList.add('loading');
            loginBtn.disabled = true;
            loginSpinner.style.display = 'inline-block';
            btnText.style.visibility = 'hidden';
        });
    </script>
</body>
</html>

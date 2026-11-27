
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin Login | Avenir International School</title>

    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --avenir-primary: #6B2E55;
            --avenir-primary-dark: #5C083F;
            --avenir-primary-light: #9E477F;
            --avenir-gold: #E2C57D;
            --avenir-gold-dark: #CCA352;
            --avenir-gold-light: #FFE08C;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Public Sans', sans-serif;
            min-height: 100vh;
            margin: 0;
            padding: 24px 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(
                135deg,
                var(--avenir-primary-dark) 0%,
                var(--avenir-primary) 55%,
                var(--avenir-primary-light) 100%
            );
            position: relative;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background:
                radial-gradient(
                    circle at 15% 20%,
                    rgba(226,197,125,.12),
                    transparent 35%
                ),
                radial-gradient(
                    circle at 85% 80%,
                    rgba(226,197,125,.10),
                    transparent 35%
                );
            pointer-events: none;
        }

        .login-card {
            width: 100%;
            max-width: 450px;
            background: #fff;
            border: 1px solid rgba(226,197,125,.35);
            border-radius: 20px;
            box-shadow: 0 25px 65px rgba(30,0,22,.25);
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        .login-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(
                90deg,
                var(--avenir-gold-dark),
                var(--avenir-gold-light),
                var(--avenir-gold-dark)
            );
        }

        .login-card .card-body {
            padding: 40px 42px;
        }

        .login-logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .login-logo img {
            width: 100%;
            max-width: 290px;
            height: auto;
            display: block;
            margin: 0 auto;
            object-fit: contain;
        }

        .login-heading {
            color: var(--avenir-primary-dark);
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 8px;
            text-align: center;
        }

        .login-subtitle {
            color: #777;
            font-size: 13px;
            line-height: 1.6;
            text-align: center;
            margin-bottom: 30px;
        }

        .form-label {
            color: #382332;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .input-group {
            border: 1px solid #e5dfe5;
            border-radius: 9px;
            overflow: hidden;
            transition: all .2s ease;
        }

        .input-group:focus-within {
            border-color: var(--avenir-primary);
            box-shadow: 0 0 0 .2rem rgba(107,46,85,.12);
        }

        .input-group-text {
            background: #fff;
            border: 0;
            color: var(--avenir-primary);
            padding-left: 15px;
            font-size:14px;
        }

        .form-control {
            height: 46px;
            border: 0;
            background: #fff;
            font-size: 14px;
            color: #292029;
        }

        .form-control:focus {
            box-shadow: none;
            border: 0;
        }

        .form-control::placeholder {
            color: #aaa;
            font-size: 13px;
        }

        .password-toggle {
            background: #fff;
            border: 0;
            padding: 0 15px;
            color: #888;
            cursor: pointer;
        }

        .password-toggle:hover {
            color: var(--avenir-primary);
        }

        .form-check-input {
            border-color: #d3c6d0;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: var(--avenir-primary);
            border-color: var(--avenir-primary);
        }

        .form-check-input:focus {
            border-color: var(--avenir-primary);
            box-shadow: 0 0 0 .2rem rgba(107,46,85,.12);
        }

        .form-check-label {
            font-size: 13px;
            color: #555;
            cursor: pointer;
        }

        .btn-login {
            background: var(--avenir-primary);
            border: 1px solid var(--avenir-primary);
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            padding: 13px;
            border-radius: 9px;
            transition: all .25s ease;
        }

        .btn-login:hover,
        .btn-login:focus {
            background: var(--avenir-primary-dark);
            border-color: var(--avenir-gold);
            color: var(--avenir-gold-light);
            box-shadow: 0 6px 18px rgba(107,46,85,.22);
        }

        .btn-login:active {
            background: var(--avenir-primary-dark) !important;
            border-color: var(--avenir-gold-dark) !important;
            color: #fff !important;
        }

        .login-footer {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #f0e9ee;
            text-align: center;
        }

        .login-footer p {
            font-size: 13px;
            color: #999;
            margin: 0;
        }

        .alert-danger {
            font-size: 13px;
            border-radius: 8px;
        }

        @media (max-width: 576px) {
            .login-card .card-body {
                padding: 30px 24px;
            }

            .login-logo img {
                max-width: 245px;
            }

            .login-heading {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<div class="card login-card">
    <div class="card-body">

        <!-- School Logo -->
        <div class="login-logo">
            <img
                src="{{ asset('assets/images/Avenir-Logo.png') }}"
                alt="Avenir International School"
            >
        </div>

        <!-- Heading -->
        <h1 class="login-heading">
            Admin Login
        </h1>

        <p class="login-subtitle">
            Welcome back! Sign in to manage your
            <br>
            school administration dashboard.
        </p>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="alert alert-danger py-2">
                <i class="bi bi-exclamation-circle me-1"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Login Form -->
        <form
            method="POST"
            action="{{ route('admin.login.submit') }}"
        >
            @csrf

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">
                    Email Address
                </label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </span>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        placeholder="Enter your email address"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                    >
                </div>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">
                    Password
                </label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >

                    <button
                        class="password-toggle"
                        type="button"
                        id="togglePassword"
                        aria-label="Show password"
                        aria-pressed="false"
                    >
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Remember Me -->
            <div class="form-check mb-4">
                <input
                    class="form-check-input"
                    type="checkbox"
                    name="remember"
                    id="remember"
                    value="1"
                    {{ old('remember') ? 'checked' : '' }}
                >

                <label
                    class="form-check-label"
                    for="remember"
                >
                    Keep me signed in
                </label>
            </div>

            <!-- Submit -->
            <button
                type="submit"
                class="btn btn-login w-100"
            >
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Sign In
            </button>

        </form>

        <!-- Footer -->
        <div class="login-footer">
            <p>
                &copy; {{ date('Y') }}
                Avenir International School.
                All rights reserved.
            </p>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const togglePassword =
            document.getElementById('togglePassword');

        const password =
            document.getElementById('password');

        const eyeIcon =
            document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function () {
            const isPassword = password.type === 'password';

            password.type = isPassword ? 'text' : 'password';

            eyeIcon.classList.toggle('bi-eye', !isPassword);
            eyeIcon.classList.toggle('bi-eye-slash', isPassword);

            togglePassword.setAttribute(
                'aria-label',
                isPassword ? 'Hide password' : 'Show password'
            );

            togglePassword.setAttribute(
                'aria-pressed',
                String(isPassword)
            );
        });
    });
</script>

</body>
</html>

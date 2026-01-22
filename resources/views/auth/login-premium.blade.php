<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Inasoft.id</title>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #0D47A1;
            --primary-light: #1565C0;
            --secondary: #00BCD4;
            --dark: #1A1A2E;
            --gray: #9CA3AF;
            --light: #F3F4F6;
            --white: #FFFFFF;
            --shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        html {
            scroll-behavior: smooth;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: scroll;
        }

        /* Animated Background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 50%, rgba(0, 188, 212, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(13, 71, 161, 0.1) 0%, transparent 50%);
            animation: gradientShift 15s ease infinite;
            z-index: -1;
        }

        @keyframes gradientShift {
            0%, 100% {
                filter: brightness(1);
            }
            50% {
                filter: brightness(1.1);
            }
        }

        .login-container {
            width: 100%;
            max-width: 440px;
            padding: 20px;
            z-index: 10;
        }

        .login-box {
            background: var(--white);
            border-radius: 20px;
            box-shadow: var(--shadow);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            animation: slideUp 0.6s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Header */
        .login-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: var(--white);
            padding: 50px 30px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .login-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(0, 188, 212, 0.1);
            border-radius: 50%;
        }

        .login-header::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .login-header-icon {
            width: 200px;
            height: 70px;
            background: rgba(0, 188, 212, 0.2);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 36px;
            position: relative;
            z-index: 1;
            backdrop-filter: blur(10px);
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .login-header h1 {
            font-size: 28px;
            margin-bottom: 8px;
            font-weight: 700;
            letter-spacing: -1px;
            position: relative;
            z-index: 1;
        }

        .login-header p {
            font-size: 14px;
            opacity: 0.95;
            letter-spacing: 0.5px;
            position: relative;
            z-index: 1;
        }

        /* Body */
        .login-body {
            padding: 40px;
        }

        /* Alerts */
        .alert {
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 500;
            border-left: 4px solid;
            animation: slideInDown 0.3s ease;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: linear-gradient(135deg, #DCFCE7 0%, #BBFBDC 100%);
            color: #166534;
            border-color: #22C55E;
        }

        .alert-error {
            background: linear-gradient(135deg, #FEE2E2 0%, #FECACA 100%);
            color: #991B1B;
            border-color: #EF4444;
        }

        .alert i {
            font-size: 18px;
            flex-shrink: 0;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--dark);
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px 12px 44px;
            border: 2px solid var(--light);
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s ease;
            background: #FAFBFC;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(13, 71, 161, 0.1);
        }

        .form-group input:focus + i {
            color: var(--primary);
        }

        .form-group input::placeholder {
            color: var(--gray);
        }

        /* Error Messages */
        .error-text {
            color: #DC2626;
            font-size: 12px;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .error-text i {
            font-size: 12px;
        }

        /* Login Button */
        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 8px 20px rgba(13, 71, 161, 0.3);
            letter-spacing: 0.5px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(13, 71, 161, 0.4);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Demo Credentials */
        .demo-credentials {
            background: linear-gradient(135deg, rgba(13, 71, 161, 0.08) 0%, rgba(0, 188, 212, 0.05) 100%);
            border: 2px solid rgba(13, 71, 161, 0.15);
            border-radius: 12px;
            padding: 18px;
            margin-top: 24px;
            font-size: 13px;
            color: var(--dark);
        }

        .demo-credentials strong {
            color: var(--primary);
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        .demo-credentials p {
            margin: 8px 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .demo-credentials p strong {
            color: var(--primary);
            font-weight: 700;
            min-width: 80px;
            margin: 0;
        }

        /* Footer */
        .login-footer {
            text-align: center;
            padding: 24px 40px;
            background: linear-gradient(to right, var(--light) 0%, var(--white) 100%);
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }

        .login-footer p {
            color: var(--gray);
            font-size: 13px;
            margin-bottom: 12px;
            font-weight: 500;
        }

        .login-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
        }

        .login-footer a:hover {
            color: var(--primary-light);
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 600px) {
            .login-container {
                padding: 16px;
            }

            .login-header {
                padding: 40px 20px 30px;
            }

            .login-header h1 {
                font-size: 24px;
            }

            .login-body {
                padding: 30px 20px;
            }

            .login-footer {
                padding: 20px;
            }
        }

        /* Loading State */
        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .btn-login.loading {
            position: relative;
        }

        .btn-login.loading i {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <!-- Header -->
            <div class="login-header">
                <div class="login-header-icon">
                    <img src="{{ asset('assets/images/logo/logo-white.png') }}" alt="Inasoft.id" style="width: 180px; height: auto;">
                </div>
                <h1>Admin Panel</h1>
                <p>Inasoft.id Management System</p>
            </div>

            <!-- Body -->
            <div class="login-body">
                <!-- Success Alert -->
                @if($message = Session::get('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ $message }}</span>
                </div>
                @endif

                <!-- Error Alert -->
                @if($message = Session::get('error'))
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ $message }}</span>
                </div>
                @endif

                <!-- Login Form -->
                <form action="{{ route('login.process') }}" method="POST">
                    @csrf

                    <!-- Username -->
                    <div class="form-group">
                        <label for="username">Username</label>
                        <div class="input-wrapper">
                            <input
                                type="text"
                                id="username"
                                name="username"
                                placeholder="Enter your username"
                                value="{{ old('username') }}"
                                required
                                autofocus
                            >
                            <i class="fas fa-user"></i>
                        </div>
                        @error('username')
                        <div class="error-text">
                            <i class="fas fa-times-circle"></i>
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter your password"
                                required
                            >
                            <i class="fas fa-lock"></i>
                        </div>
                        @error('password')
                        <div class="error-text">
                            <i class="fas fa-times-circle"></i>
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="btn-login">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </button>

                    <!-- Demo Credentials -->
                    <div class="demo-credentials">
                        <strong>
                            <i class="fas fa-lightbulb"></i> Demo Credentials
                        </strong>
                        <p>
                            <strong>Username:</strong>
                            <code style="background: rgba(0,0,0,0.05); padding: 2px 6px; border-radius: 4px;">admin</code>
                        </p>
                        <p>
                            <strong>Password:</strong>
                            <code style="background: rgba(0,0,0,0.05); padding: 2px 6px; border-radius: 4px;">admin123</code>
                        </p>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="login-footer">
                <p>Not admin? Access the main website</p>
                <a href="{{ route('home') }}" target="_blank">
                    <i class="fas fa-globe"></i> Visit Website
                </a>
            </div>
        </div>
    </div>
</body>
</html>

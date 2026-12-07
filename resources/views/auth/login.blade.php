<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ $setting->showroom_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
            background-size: 20px 20px;
        }
        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 20px;
            animation: fadeIn 0.6s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .login-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            padding: 40px;
            border: 1px solid #f0f0f0;
        }
        .brand-logo {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 30px;
        }
        .brand-logo img {
            height: 55px;
            width: 55px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .brand-logo i {
            font-size: 2.5rem;
            color: #212529;
            margin-bottom: 12px;
        }
        .brand-logo h3 {
            font-weight: 700;
            font-size: 1.25rem;
            color: #111827;
            letter-spacing: -0.5px;
            margin: 0;
        }
        .welcome-text {
            text-align: center;
            margin-bottom: 30px;
        }
        .welcome-text h4 {
            font-weight: 600;
            font-size: 1.5rem;
            color: #111827;
            margin-bottom: 5px;
        }
        .welcome-text p {
            color: #6b7280;
            font-size: 0.9rem;
        }
        .form-label {
            font-weight: 500;
            font-size: 0.85rem;
            color: #374151;
            margin-bottom: 8px;
        }
        
        /* Input Group Custom FIX */
        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }
        
        /* Left Icon (Lock/Envelope) */
        .input-icon-left {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 1.1rem;
            transition: color 0.3s;
            z-index: 10;
        }

        .form-control-custom {
            width: 100%;
            padding: 12px 45px 12px 45px; /* Dono taraf padding */
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.95rem;
            color: #111827;
            transition: all 0.3s;
        }
        .form-control-custom:focus {
            outline: none;
            background: #ffffff;
            border-color: #374151;
            box-shadow: 0 0 0 4px rgba(55, 65, 81, 0.1);
        }
        .form-control-custom:focus ~ .input-icon-left {
            color: #374151;
        }
        
        /* Right Icon (Eye) */
        .toggle-password-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            padding: 5px;
            transition: color 0.3s;
            z-index: 10;
        }
        .toggle-password-btn:hover {
            color: #374151;
        }
        .btn-submit {
            background-color: #111827;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            width: 100%;
            transition: all 0.3s;
            margin-top: 10px;
        }
        .btn-submit:hover {
            background-color: #1f2937;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(17, 24, 39, 0.2);
        }
        .register-link {
            text-align: center;
            margin-top: 25px;
            color: #6b7280;
            font-size: 0.9rem;
        }
        .register-link a {
            color: #111827;
            font-weight: 600;
            text-decoration: none;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
        .alert-custom {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-warning-custom {
            background-color: #fffbeb;
            border: 1px solid #fef3c7;
            color: #92400e;
        }
        .alert-danger-custom {
            background-color: #fef2f2;
            border: 1px solid #fee2e2;
            color: #991b1b;
        }
        .alert-success-custom {
            background-color: #f0fdf4;
            border: 1px solid #dcfce7;
            color: #166534;
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-card">
            
            {{-- Brand Logo --}}
            <div class="brand-logo">
                @if($setting->logo)
                    <img src="{{ $setting->logo_url }}" alt="Logo">
                @else
                    <i class="bi bi-bicycle"></i>
                @endif
                <h3>{{ $setting->showroom_name }}</h3>
            </div>

            {{-- Welcome Text --}}
            <div class="welcome-text">
                <h4>Sign In</h4>
                <p>Enter your credentials to access your account.</p>
            </div>

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert-custom alert-success-custom">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert-custom alert-warning-custom">
                    <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-custom alert-danger-custom">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div>
                    <label class="form-label">Email Address</label>
                    <div class="input-group-custom">
                        <input type="email" name="email" class="form-control-custom" value="{{ old('email') }}" placeholder="name@example.com" required>
                        <i class="bi bi-envelope input-icon-left"></i>
                    </div>
                </div>

                {{-- Password --}}
                <div>
                    <label class="form-label">Password</label>
                    <div class="input-group-custom">
                        <input type="password" name="password" id="loginPassword" class="form-control-custom" placeholder="Enter your password" required>
                        <i class="bi bi-lock input-icon-left"></i>
                        <button type="button" class="toggle-password-btn" onclick="togglePassword('loginPassword', 'eyeIcon')">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label text-muted small" for="remember">
                            Remember Me
                        </label>
                    </div>
                    <a href="{{ route('password.request') }}" class="text-muted small text-decoration-none">Forgot Password?</a>
                </div>

                <button type="submit" class="btn-submit">Sign In</button>
            </form>

            <div class="register-link">
                Don't have an account? <a href="{{ route('register') }}">Create one</a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }
    </script>
</body>
</html>
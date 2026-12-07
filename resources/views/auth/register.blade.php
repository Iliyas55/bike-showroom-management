<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - {{ $setting->showroom_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
            background-size: 20px 20px;
            padding: 20px 0;
        }
        .register-wrapper {
            width: 100%;
            max-width: 480px;
            padding: 20px;
            animation: fadeIn 0.6s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .register-card {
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
            margin-bottom: 25px;
        }
        .brand-logo img {
            height: 50px;
            width: 50px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .brand-logo i {
            font-size: 2.2rem;
            color: #212529;
            margin-bottom: 12px;
        }
        .brand-logo h3 {
            font-weight: 700;
            font-size: 1.2rem;
            color: #111827;
            letter-spacing: -0.5px;
            margin: 0;
        }
        .welcome-text {
            text-align: center;
            margin-bottom: 25px;
        }
        .welcome-text h4 {
            font-weight: 600;
            font-size: 1.4rem;
            color: #111827;
            margin-bottom: 5px;
        }
        .welcome-text p {
            color: #6b7280;
            font-size: 0.85rem;
        }
        .form-label {
            font-weight: 500;
            font-size: 0.85rem;
            color: #374151;
            margin-bottom: 6px;
        }
        
        /* Input Group Custom FIX */
        .input-group-custom {
            position: relative;
            margin-bottom: 15px;
        }
        
        /* Left Icon */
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
            padding: 11px 45px 11px 45px; /* Dono taraf padding */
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
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #6b7280;
            font-size: 0.85rem;
        }
        .login-link a {
            color: #111827;
            font-weight: 600;
            text-decoration: none;
        }
        .login-link a:hover {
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
        .alert-danger-custom {
            background-color: #fef2f2;
            border: 1px solid #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>

    <div class="register-wrapper">
        <div class="register-card">
            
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
                <h4>Create Account</h4>
                <p>Join us to explore premium bikes.</p>
            </div>

            {{-- Error Messages --}}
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
            <form method="POST" action="{{ route('register') }}" autocomplete="off">
                @csrf

                {{-- Full Name --}}
                <div>
                    <label class="form-label">Full Name</label>
                    <div class="input-group-custom">
                        <input type="text" name="name" class="form-control-custom" placeholder="John Doe" required>
                        <i class="bi bi-person input-icon-left"></i>
                    </div>
                </div>

                {{-- Email --}}
                <div>
                    <label class="form-label">Email Address</label>
                    <div class="input-group-custom">
                        <input type="email" name="email" class="form-control-custom" placeholder="name@example.com" required>
                        <i class="bi bi-envelope input-icon-left"></i>
                    </div>
                </div>

                {{-- Phone --}}
                <div>
                    <label class="form-label">Phone Number</label>
                    <div class="input-group-custom">
                        <input type="text" name="phone" class="form-control-custom" placeholder="+91" required>
                        <i class="bi bi-telephone input-icon-left"></i>
                    </div>
                </div>

                {{-- Password --}}
                <div>
                    <label class="form-label">Password</label>
                    <div class="input-group-custom">
                        <input type="password" name="password" id="regPassword" class="form-control-custom" placeholder="Minimum 6 characters" required autocomplete="new-password">
                        <i class="bi bi-lock input-icon-left"></i>
                        <button type="button" class="toggle-password-btn" onclick="togglePassword('regPassword', 'eyeIcon1')">
                            <i class="bi bi-eye" id="eyeIcon1"></i>
                        </button>
                    </div>
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label class="form-label">Confirm Password</label>
                    <div class="input-group-custom">
                        <input type="password" name="password_confirmation" id="regConfirmPassword" class="form-control-custom" placeholder="Confirm your password" required autocomplete="new-password">
                        <i class="bi bi-lock-fill input-icon-left"></i>
                        <button type="button" class="toggle-password-btn" onclick="togglePassword('regConfirmPassword', 'eyeIcon2')">
                            <i class="bi bi-eye" id="eyeIcon2"></i>
                        </button>
                    </div>
                </div>

                {{-- Security Question --}}
                <div>
                    <label class="form-label">Security Question <span class="text-danger">*</span></label>
                    <div class="input-group-custom">
                        <select name="security_question" class="form-control-custom" required style="padding-left: 16px;">
                            <option value="" disabled selected>Select a question</option>
                            <option value="What is your favourite animal?">What is your favourite animal?</option>
                            <option value="What is your mother's maiden name?">What is your mother's maiden name?</option>
                            <option value="What was your first bike?">What was your first bike?</option>
                            <option value="What is your favourite color?">What is your favourite color?</option>
                        </select>
                    </div>
                </div>

                {{-- Security Answer --}}
                <div>
                    <label class="form-label">Security Answer <span class="text-danger">*</span></label>
                    <div class="input-group-custom">
                        <input type="text" name="security_answer" class="form-control-custom" placeholder="Your answer (e.g. cat)" required>
                        <i class="bi bi-shield-lock input-icon-left"></i>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Create Account</button>
            </form>

            <div class="login-link">
                Already have an account? <a href="{{ route('login') }}">Sign In</a>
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
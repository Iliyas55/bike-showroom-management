<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - {{ $setting->showroom_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-4 fw-bold">Reset Password</h3>
                        <p class="text-muted text-center small mb-4">Enter your email and security answer to reset your password.</p>

                        @if($errors->any())
                            <div class="alert alert-danger">
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.reset.submit') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" id="email" class="form-control" required value="{{ old('email') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Security Question</label>
                                <input type="text" id="question-display" class="form-control bg-light" readonly placeholder="Enter email first" required>
                                <small class="text-muted" style="font-size: 0.75rem;">Your question will appear here after entering email.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Security Answer</label>
                                <input type="text" name="security_answer" class="form-control" required placeholder="Your answer">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Reset Password</button>
                        </form>
                        <div class="text-center mt-3">
                            <a href="{{ route('login') }}" class="text-muted small">Back to Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- JavaScript to Fetch Question on Email Blur --}}
    <script>
        document.getElementById('email').addEventListener('blur', function() {
            let email = this.value;
            if (email) {
                fetch(`/api/get-security-question?email=${email}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.question) {
                            document.getElementById('question-display').value = data.question;
                        } else {
                            document.getElementById('question-display').value = 'Email not found.';
                        }
                    });
            }
        });
    </script>
</body>
</html>
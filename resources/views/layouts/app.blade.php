<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $setting->showroom_name . ' - Second Hand Bike Showroom')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&display=swap" rel="stylesheet">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main {
            flex: 1;
        }
        .bike-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .bike-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        .bike-card img {
            height: 200px;
            object-fit: cover;
        }
        .footer-link {
            color: #adb5bd;
            text-decoration: none;
        }
        .footer-link:hover {
            color: #fff;
        }

        /* Custom Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        .animate-float {
            animation: float 4s ease-in-out infinite;
        }

        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .hover-lift:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2) !important;
        }
        
        .z-1 { z-index: 1; }
        .lh-sm { line-height: 1.2; }

        /* Category Card Styles */
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(13, 110, 253, 0.15) !important;
            border: 1px solid rgba(13, 110, 253, 0.3) !important;
        }
        .category-card:hover .icon-wrapper {
            background-color: #0d6efd !important;
        }
        .category-card:hover .icon-wrapper i {
            color: #fff !important;
        }
        .icon-wrapper {
            transition: all 0.3s ease;
        }

        /* Featured Bike Card Styles */
        .featured-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
        }
        .featured-card:hover .featured-img {
            transform: scale(1.08); /* Image Zoom Effect */
        }

        /* Latest Arrivals Custom Style */
        .latest-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
        }
        .latest-card:hover .latest-img {
            transform: scale(1.08);
        }
        .latest-card:hover .arrow-icon {
            transform: translateX(5px);
            transition: transform 0.3s ease;
        }

        /* =========================================
           ADVANCED MOBILE RESPONSIVE FIXES
           ========================================= */
        
        /* 1. Tablets & Small Laptops (iPad, etc.) */
        @media (max-width: 991px) {
            .navbar-collapse {
                background: rgba(18, 18, 20, 0.98);
                padding: 15px;
                border-radius: 10px;
                margin-top: 10px;
                border: 1px solid #343a40;
            }
        }

        /* 2. Medium Phones (iPhone Pro Max, Android Big Screens) */
        @media (max-width: 768px) {
            section {
                min-height: auto !important;
                padding-top: 2rem !important;
                padding-bottom: 2rem !important;
            }
            
            .display-3, .display-4, .display-5 {
                font-size: 2rem !important; 
            }
            h1 { font-size: 1.8rem !important; }
            h2 { font-size: 1.5rem !important; }
            .lead {
                font-size: 1rem !important;
            }
            
            /* Buttons - Full Width */
            .d-flex.flex-wrap.gap-3 {
                flex-direction: column;
                width: 100%;
            }
            .d-flex.flex-wrap.gap-3 .btn {
                width: 100%;
                margin-bottom: 10px;
            }

            /* Bike Cards */
            .featured-card img, .bike-card img, .latest-card img {
                height: 160px !important;
            }
            .card-body {
                padding: 0.8rem !important;
            }
            .card-title {
                font-size: 0.95rem !important;
            }
            .text-primary.fw-bold {
                font-size: 1rem !important; 
            }

            /* Footer */
            footer .row {
                text-align: center;
            }
            footer .col-md-4 {
                margin-bottom: 2rem;
            }
            footer .d-flex.gap-3 {
                justify-content: center;
            }

            /* Sell Your Bike Section Fix */
            .sell-bike-section .row {
                text-align: center;
            }
            .sell-bike-section .d-flex.align-items-center {
                justify-content: center;
            }
        }

        /* 3. Small Phones (iPhone SE, Galaxy S series) */
        @media (max-width: 480px) {
            .display-3, .display-4, .display-5 {
                font-size: 1.6rem !important;
            }
            h1 { font-size: 1.5rem !important; }
            
            /* Navbar Logo */
            .navbar-brand span {
                font-size: 1rem !important; 
            }
            .navbar-brand img {
                height: 30px !important;
                width: 30px !important;
            }

            /* Category Cards Text */
            .category-card h6 {
                font-size: 0.75rem !important;
            }

            /* Hide Extra Large Graphics on Small Screens */
            .d-none.d-sm-block {
                display: none !important;
            }
            
            /* Buttons padding */
            .btn-lg {
                padding: 0.5rem 1rem !important;
                font-size: 0.9rem !important;
            }
        }

        /* 4. Fix for Sell Bike Feature Pills */
        @media (max-width: 576px) {
            .sell-bike-section .col-6 {
                width: 100% !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-light">

    {{-- ========== NAVBAR ========== --}}
    @include('layouts.partials.navbar')

    {{-- ========== FLASH MESSAGES ========== --}}
    @if(session('success') || session('error') || ($errors->any() && !request()->routeIs('login') && !request()->routeIs('register')))
        <div class="container mt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any() && !request()->routeIs('login') && !request()->routeIs('register'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> Please fix the following errors:
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    @endif

    {{-- ========== MAIN CONTENT ========== --}}
    <main style="margin-top: 0 !important;">
        @yield('content')
    </main>

    {{-- ========== FOOTER ========== --}}
    @include('layouts.partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Flash messages ko 3 second baad automatically hide karne ke liye
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    alert.classList.remove('show');
                    alert.classList.add('fade');
                    
                    setTimeout(function() {
                        alert.remove();
                    }, 500);
                });
            }, 3000); // 3000 milliseconds = 3 seconds
        });
    </script>

    <script>
        // Welcome bar ko 5 second baad hide karne ke liye
        document.addEventListener('DOMContentLoaded', function() {
            const welcomeBar = document.getElementById('welcomeBar');
            if (welcomeBar) {
                setTimeout(function() {
                    welcomeBar.style.opacity = '0';
                    // Fade out hone ke baad (0.5 sec) isko poori tarah hata dein
                    setTimeout(function() {
                        welcomeBar.remove();
                    }, 500);
                }, 5000); // 5000 milliseconds = 5 seconds
            }
        });
    </script>

    <script>
        // Password Eye Toggle Function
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
    @stack('scripts')
</body>
</html>
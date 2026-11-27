<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - {{ $setting->showroom_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { 
            height: 100vh; 
            overflow: hidden; /* Poore page ka scroll band kar dega */
            margin: 0;
        }
        .wrapper { 
            display: flex; 
            height: 100vh; 
            width: 100%;
        }
        .sidebar { 
            width: 250px; 
            height: 100vh; /* Screen ki poori height lega */
            background: #212529; 
            color: white; 
            flex-shrink: 0; 
            display: flex;
            flex-direction: column; /* Content ko upar-niche arrange karega */
            transition: all 0.3s ease;
            z-index: 1050;
        }
        .sidebar nav {
            flex-grow: 1; /* Menu wale hisse ko bachi hui jagah dega */
            overflow-y: auto; /* Agar menu mein bahut items ho toh sirf menu scroll hoga */
        }
        .sidebar a { 
            color: #adb5bd; 
            text-decoration: none; 
            padding: 12px 20px; 
            display: block; 
            border-bottom: 1px solid #343a40; 
        }
        .sidebar a:hover, .sidebar a.active { 
            background: #0d6efd; 
            color: white; 
        }
        .sidebar a i { 
            margin-right: 10px; 
        }
        .content { 
            flex: 1; 
            background: #f8f9fa; 
            padding: 20px; 
            overflow-y: auto; 
            width: 100%;
        }
        
        /* Mobile Sidebar Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0,0,0,0.5);
            z-index: 1040;
        }

        /* Mobile Responsive Fixes */
        @media (max-width: 991px) {
            .sidebar {
                position: fixed;
                left: -250px; /* Default me hidden */
            }
            .sidebar.active {
                left: 0; /* Toggle karne par dikhega */
            }
            .sidebar-overlay.active {
                display: block;
            }
            .content {
                padding: 15px;
            }
            /* Topbar mein title aur welcome text chhota karein */
            .topbar-title {
                font-size: 1.2rem !important;
            }
            .topbar-subtitle {
                display: none !important;
            }
            .topbar-icon {
                display: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    {{-- Mobile Overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <div class="wrapper">
        {{-- SIDEBAR --}}
        <div class="sidebar" id="sidebar">
            <div class="p-3 text-center border-bottom border-secondary">
                <h5 class="mb-1 fw-bold" style="font-family: 'Playfair Display', serif; font-size: 1.1rem; color: #fff;">
                    <i class="bi bi-speedometer2"></i> {{ $setting->showroom_name }}
                </h5>
                <div class="text-white-50 text-uppercase" style="font-size: 0.65rem; letter-spacing: 2px; font-weight: 600;">
                    Admin Panel
                </div>
            </div>
            
            <nav class="flex-grow-1 mt-2">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>
                
                <a href="{{ route('admin.bikes.index') }}" class="{{ request()->routeIs('admin.bikes.*') ? 'active' : '' }}">
                    <i class="bi bi-bicycle"></i> Manage Bikes
                </a>

                <a href="{{ route('admin.brands.index') }}" class="{{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> Brands
                </a>
                
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-list-stars"></i> Categories
                </a>
                
                {{-- Enquiries Link --}}
                @php
                    $pendingIds = \App\Models\Enquiry::where('status', 'pending')->pluck('id')->toArray();
                    $unreadIds = \App\Models\EnquiryMessage::whereNotNull('user_id') 
                        ->where('is_read', 0)
                        ->pluck('enquiry_id')
                        ->unique()
                        ->toArray();
                    $uniqueEnquiryIds = array_unique(array_merge($pendingIds, $unreadIds));
                    $totalBadgeCount = count($uniqueEnquiryIds);
                @endphp

                <a href="{{ route('admin.enquiries.index') }}" class="{{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}">
                    <i class="bi bi-envelope"></i> Enquiries
                    @if($totalBadgeCount > 0)
                        <span class="badge bg-danger rounded-pill float-end mt-1">{{ $totalBadgeCount }}</span>
                    @endif
                </a>

                {{-- Sell Requests Link --}}
                @php
                    $pendingSellRequestsCount = \App\Models\SellRequest::where('status', 'pending')->count();
                @endphp

                <a href="{{ route('admin.sell-requests.index') }}" class="{{ request()->routeIs('admin.sell-requests.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-coin"></i> Sell Requests
                    @if($pendingSellRequestsCount > 0)
                        <span class="badge bg-danger rounded-pill float-end mt-1">{{ $pendingSellRequestsCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Users
                </a>

                <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i> Settings
                </a>
            </nav>

            <div class="p-3 border-top border-secondary mt-auto">
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light w-100 mb-2" target="_blank">
                    <i class="bi bi-box-arrow-up-right"></i> View Website
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger w-100">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        {{-- MAIN CONTENT --}}
        <div class="content">
            {{-- TOPBAR (Modern & Stylish) --}}
            <div class="d-flex justify-content-between align-items-center mb-4 p-3 rounded-4 shadow-sm" 
                 style="background: linear-gradient(135deg, #ffffff 0%, #f4f7f6 100%); border-left: 5px solid #0d6efd;">
                
                <div class="d-flex align-items-center gap-3">
                    {{-- Mobile Menu Toggle Button --}}
                    <button class="btn btn-light d-lg-none shadow-sm border" onclick="toggleSidebar()">
                        <i class="bi bi-list fs-5"></i>
                    </button>

                    {{-- Chhota sa icon --}}
                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center topbar-icon" style="width: 45px; height: 45px;">
                        <i class="bi bi-grid-1x2-fill text-primary fs-5"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold text-dark topbar-title" style="font-family: 'Playfair Display', serif;">@yield('page_title', 'Dashboard')</h4>
                        <small class="text-muted topbar-subtitle">Welcome to your control center</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 bg-white px-3 py-2 rounded-pill shadow-sm border">
                    <div>
                        <span class="me-3 text-muted fs-6 text-truncate" style="max-width: 150px;"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
                    </div>
                </div>
            </div>
            
            {{-- FLASH MESSAGES --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    {{-- Sidebar Toggle Script --}}
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.getElementById('sidebarOverlay').classList.toggle('active');
        }
    </script>

    @stack('scripts')
    <script>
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
            }, 3000);
        });
    </script>
</body>
</html>
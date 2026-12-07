<div class="sticky-top shadow-sm m-0 p-0" style="z-index: 1030;">
    <nav class="navbar navbar-expand-lg navbar-dark p-0 m-0" style="background: rgba(18, 18, 20, 0.95); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(13, 110, 253, 0.3);">
        <div class="container py-3">
            <!-- Brand Logo -->
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
                @if($setting->logo)
                    <img src="{{ $setting->logo_url }}" alt="Logo" style="height: 40px; width: 40px; object-fit: cover; border-radius: 50%; border: 2px solid #0d6efd; box-shadow: 0 0 10px rgba(13, 110, 253, 0.5);">
                @else
                    <i class="bi bi-bicycle text-primary fs-4" style="filter: drop-shadow(0 0 5px rgba(13,110,253,0.5));"></i>
                @endif
                <span style="font-family: 'Cinzel', serif; font-size: 1.1rem; letter-spacing: 2.5px; background: linear-gradient(45deg, #ffffff, #a0c4ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-shadow: 0px 2px 4px rgba(0,0,0,0.5);">
                    {{ $setting->showroom_name }}
                </span>
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <!-- Left Side Links -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-1 flex-row flex-nowrap">
                    <li class="nav-item">
                        <a class="nav-link px-2 py-1 rounded-pill nav-hover {{ request()->routeIs('home') ? 'active-nav' : 'text-light' }}" href="{{ route('home') }}" style="font-size: 1.080rem; white-space: nowrap;">
                            <i class="bi bi-house-door me-1"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-2 py-1 rounded-pill nav-hover {{ request()->routeIs('bikes.*') ? 'active-nav' : 'text-light' }}" href="{{ route('bikes.index') }}" style="font-size: 1.080rem; white-space: nowrap;">
                            <i class="bi bi-list-ul me-1"></i> All Bikes
                        </a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link px-2 py-1 rounded-pill nav-hover {{ request()->routeIs('wishlist.*') ? 'active-nav' : 'text-light' }}" href="{{ route('wishlist.index') }}" style="font-size: 1.080rem; white-space: nowrap;">
                                <i class="bi bi-heart-fill me-1 text-danger"></i> Wishlist
                            </a>
                        </li>
                        
                        <!-- My Enquiries with Badge -->
                        <li class="nav-item">
                            <a class="nav-link px-2 py-1 rounded-pill position-relative nav-hover {{ request()->routeIs('enquiries.*') ? 'active-nav' : 'text-light' }}" href="{{ route('enquiries.index') }}" style="font-size: 1.080rem; white-space: nowrap;">
                                <i class="bi bi-envelope me-1"></i> My Enquiries
                                @if(isset($globalUserUnreadCount) && $globalUserUnreadCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light" style="font-size: 0.65rem; box-shadow: 0 0 8px rgba(220, 53, 69, 0.8);">
                                        {{ $globalUserUnreadCount }}
                                        <span class="visually-hidden">unread replies</span>
                                    </span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-2 py-1 rounded-pill position-relative nav-hover {{ request()->routeIs('sell-requests.*') ? 'active-nav' : 'text-light' }}" href="{{ route('sell-requests.index') }}" style="font-size: 1.080rem; white-space: nowrap;">
                                <i class="bi bi-cash-coin me-1"></i> Sell Requests
                                @if(isset($globalSellUpdatesCount) && $globalSellUpdatesCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light" style="font-size: 0.65rem; box-shadow: 0 0 8px rgba(220, 53, 69, 0.8);">
                                        {{ $globalSellUpdatesCount }}
                                    </span>
                                @endif
                            </a>
                        </li>
                    @endauth
                </ul>

                <!-- Right Side Auth / User Menu -->
                <ul class="navbar-nav align-items-center gap-2 flex-row flex-nowrap">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link px-2 py-1 text-light fw-semibold nav-hover" href="{{ route('login') }}" style="font-size: 0.95rem; white-space: nowrap;">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm rounded-pill px-3 py-1 fw-bold shadow-sm btn-glow" href="{{ route('register') }}" style="font-size: 0.9rem; white-space: nowrap;">
                                <i class="bi bi-person-plus me-1"></i> Register
                            </a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-dark border border-secondary nav-hover" href="#" role="button" data-bs-toggle="dropdown" style="border-color: rgba(255,255,255,0.2) !important; font-size: 0.9rem; white-space: nowrap;">
                                <div class="position-relative">
                                    <i class="bi bi-person-circle fs-6 text-primary"></i>
                                    <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-dark rounded-circle" style="width: 8px; height: 8px;"></span>
                                </div>
                                <span class="fw-semibold text-light text-truncate" style="max-width: 130px;">{{ auth()->user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2" style="border-radius: 15px; background: rgba(33, 37, 41, 0.98); backdrop-filter: blur(10px);">
                                @if(auth()->user()->isAdmin())
                                    <li>
                                        <a class="dropdown-item fw-bold text-warning py-2" href="{{ route('admin.dashboard') }}">
                                            <i class="bi bi-speedometer2 me-2"></i> Admin Dashboard
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider bg-secondary"></li>
                                @endif
                                <li>
                                    <a class="dropdown-item text-light py-2" href="{{ route('profile.index') }}">
                                        <i class="bi bi-person me-2"></i> My Profile
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider bg-secondary"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger fw-bold py-2">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>
</div>

<style>
    /* Custom Navbar Styles */
    .nav-hover {
        transition: all 0.3s ease;
        position: relative;
    }
    .nav-hover:hover {
        color: #fff !important;
        background: rgba(255, 255, 255, 0.1);
        transform: translateY(-2px);
    }
    .active-nav {
        background: #0d6efd !important;
        color: #fff !important;
        box-shadow: 0 4px 15px rgba(13, 110, 253, 0.4);
    }
    .btn-glow {
        transition: all 0.3s ease;
    }
    .btn-glow:hover {
        box-shadow: 0 0 15px rgba(13, 110, 253, 0.6);
        transform: translateY(-2px);
    }
    /* Dropdown hover effect */
    .dropdown-menu .dropdown-item {
        transition: all 0.2s ease;
        border-radius: 8px;
        margin: 2px 8px;
    }
    .dropdown-menu .dropdown-item:hover {
        background: rgba(13, 110, 253, 0.2);
        transform: translateX(5px);
    }
    
    /* Desktop par force one line */
    @media (min-width: 992px) {
        .navbar-nav {
            flex-direction: row !important;
            flex-wrap: nowrap !important;
        }
    }
</style>
@extends('layouts.app')

@section('title', 'Home - ' . $setting->showroom_name)

@section('content')

        {{-- ========== HERO SECTION ========== --}}
    <section class="position-relative overflow-hidden text-white" style="min-height: 90vh; display: flex; align-items: center;">
        
        @auth
            {{-- Background Image --}}
            <div class="position-absolute top-0 start-0 w-100 h-100" 
                 style="background-image: url('{{ asset('images/Mujawar Automobiles Motorcycle Showroom.png') }}'); 
                        background-size: cover; 
                        background-position: center;
                        background-repeat: no-repeat;
                        z-index: -2;">
            </div>
            
            <div class="position-absolute top-0 start-0 w-100 h-100" 
                 style="background: linear-gradient(90deg, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.0) 100%); z-index: -1;">
            </div>
        @else
            <div class="position-absolute top-0 start-0 w-100 h-100" 
                 style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); z-index: -2;">
            </div>
            <div class="position-absolute rounded-circle" style="width: 300px; height: 300px; background: rgba(255,255,255,0.1); top: -100px; left: -100px; filter: blur(40px); z-index: -1;"></div>
            <div class="position-absolute rounded-circle" style="width: 400px; height: 400px; background: rgba(255,255,255,0.1); bottom: -150px; right: -100px; filter: blur(50px); z-index: -1;"></div>
        @endauth

        <div class="container position-relative z-1 py-5">
            <div class="row align-items-center">
                
                <div class="col-lg-7 mb-5 mb-lg-0">
                                        @auth
                        <div class="animate-fade-in-up">
                            <span class="badge bg-primary bg-opacity-75 mb-2 px-3 py-2 rounded-pill fw-bold shadow-sm" style="backdrop-filter: blur(5px); font-size: 0.85rem; letter-spacing: 1px;">
                                <i class="bi bi-stars me-1"></i> Welcome Back!
                            </span>
                            
                            <h1 class="display-6 fw-bold mb-2" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.8);">
                                Hello, <span class="text-warning">{{ explode(' ', auth()->user()->name)[0] }}</span>! 👋
                            </h1>
                            
                            <p class="lead mb-3 text-white" style="font-size: 1rem; font-weight: 500; text-shadow: 1px 1px 6px rgba(0,0,0,0.9); max-width: 550px;">
                                Welcome to <span class="fw-bold text-warning">{{ $setting->showroom_name }}</span>. 
                                Thanks for visiting us today!
                            </p>
                            
                                                        <div class="d-flex flex-wrap gap-3 mt-3 mb-4">
                                <a href="{{ route('bikes.index') }}" class="btn btn-md px-4 py-2 rounded-pill fw-bold shadow-lg hover-lift" style="background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border: 2px solid #ffc107; color: #fff;">
                                    <i class="bi bi-search me-2 text-warning"></i> Explore Bikes
                                </a>
                                <a href="{{ route('wishlist.index') }}" class="btn btn-md px-4 py-2 rounded-pill fw-bold hover-lift" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.3); color: #fff;">
                                    <i class="bi bi-heart me-2"></i> My Wishlist
                                </a>
                            </div>

                            {{-- Modern Quote --}}
                            <div class="mt-4 pt-3 border-top border-white border-opacity-25">
                                <p class="text-white fst-italic mb-0" style="font-size: 0.95rem; text-shadow: 1px 1px 3px rgba(0,0,0,0.8);">
                                    <i class="bi bi-quote fs-4 text-warning align-middle me-1"></i>
                                    “Your Dream Ride, Within Your Budget. Great Bikes, Great Value!”
                                </p>
                            </div>
                        </div>
                    @else
                        {{-- Guest Watermark Style --}}
                        <div class="animate-fade-in-up position-relative">
                            <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill fw-bold shadow-sm">
                                <i class="bi bi-star-fill"></i> Trusted Since 2015
                            </span>
                            
                            {{-- Watermark Showroom Name --}}
                            <h1 class="display-3 fw-bold mb-3 lh-sm" 
                                style="font-family: 'Cinzel', serif; 
                                       background: linear-gradient(180deg, #ffffff 0%, #a0c4ff 100%); 
                                       -webkit-background-clip: text; 
                                       -webkit-text-fill-color: transparent; 
                                       text-shadow: 0 10px 20px rgba(0,0,0,0.3);
                                       letter-spacing: 2px;">
                                {{ $setting->showroom_name }}
                            </h1>
                            
                            <p class="lead mb-4 text-white-52" style="max-width: 550px; font-size: 1.1rem;">
                                Explore our exclusive collection of premium second-hand bikes. Quality checked, complete documentation, and the best market prices guaranteed.
                            </p>
                            
                            <div class="d-flex flex-wrap gap-3">
                                <a href="{{ route('bikes.index') }}" class="btn btn-light btn-lg px-4 fw-bold shadow-sm rounded-pill hover-lift">
                                    <i class="bi bi-bicycle"></i> Browse Bikes
                                </a>
                                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4 fw-bold rounded-pill hover-lift">
                                    Create Account
                                </a>
                            </div>
                            
                            {{-- Trust Indicators --}}
                            <div class="d-flex gap-4 mt-5 pt-3 border-top border-white-50">
                                <div>
                                    <h4 class="fw-bold mb-0">500+</h4>
                                    <small class="text-white-50">Happy Customers</small>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0">500+</h4>
                                    <small class="text-white-50">Bikes Sold</small>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0">4.8★</h4>
                                    <small class="text-white-50">User Rating</small>
                                </div>
                            </div>
                        </div>
                    @endauth
                </div>

                @guest
                <div class="col-lg-5 text-center d-none d-lg-block">
                    <div class="position-relative animate-float">
                        <i class="bi bi-bicycle text-white" style="font-size: 16rem; opacity: 0.9; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.2));"></i>
                    </div>
                </div>
                @endguest
                
            </div>
        </div>
    </section>

        {{-- ========== CATEGORIES SECTION ========== --}}
    <section class="py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">Shop by Category</h3>
            </div>
            
            <div class="row g-3 justify-content-center">
                @foreach($categories as $category)
                    <div class="col-6 col-md-3 col-lg-2">
                        <a href="{{ route('bikes.index', ['category' => $category->id]) }}" class="text-decoration-none">
                            <div class="card h-100 border-0 shadow-sm text-center category-card" style="border-radius: 12px; transition: all 0.3s ease;">
                                <div class="card-body p-3">
                                    <div class="icon-wrapper mb-2 d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10" style="width: 50px; height: 50px;">
                                        <i class="bi bi-bicycle text-primary" style="font-size: 1.5rem;"></i>
                                    </div>
                                    <h6 class="card-title fw-bold mb-1 text-dark">{{ $category->name }}</h6>
                                    <small class="text-muted" style="font-size: 0.75rem;">{{ $category->bikes_count }} Bikes</small>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

            {{-- ========== FEATURED BIKES ========== --}}
    @if($featuredBikes->count() > 0)
        <section class="py-5 bg-white">
            <div class="container">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
                    <div>
                        <h3 class="fw-bold mb-1 text-dark">Featured Bikes</h3>
                        <p class="text-muted mb-0">Handpicked premium bikes just for you</p>
                    </div>
                    <a href="{{ route('bikes.index') }}" class="btn btn-outline-dark rounded-pill btn-sm px-4 mt-3 mt-md-0 fw-bold">View All Bikes</a>
                </div>
                
                <div class="row g-4">
                    @foreach($featuredBikes as $bike)
                        <div class="col-6 col-md-4 col-lg-3"> 
                            <div class="card h-100 border-0 shadow-sm featured-card" style="border-radius: 16px; overflow: hidden; transition: all 0.3s ease;">
                                
                                <div class="position-relative overflow-hidden" style="height: 180px;">
                                    <img src="{{ $bike->primary_image_url }}" class="w-100 h-100 featured-img" alt="{{ $bike->name }}" style="object-fit: cover; transition: transform 0.5s ease;">
                                    
                                    <div class="position-absolute top-0 start-0 m-3">
                                        <span class="badge bg-warning text-dark shadow-sm px-3 py-1 rounded-pill fw-bold" style="font-size: 0.7rem;">
                                            <i class="bi bi-star-fill"></i> Featured
                                        </span>
                                    </div>
                                </div>

                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <small class="text-primary fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">{{ $bike->brand->name }}</small>
                                        <small class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-speedometer2"></i> {{ number_format($bike->km_driven) }} km</small>
                                    </div>
                                    
                                    <h6 class="card-title fw-bold mb-2 text-dark text-truncate">{{ $bike->name }}</h6>
                                    
                                    <div class="d-flex align-items-center gap-2 mb-3 text-muted" style="font-size: 0.8rem;">
                                        <span><i class="bi bi-calendar"></i> {{ $bike->year }}</span>
                                        <span>•</span>
                                        <span class="text-warning fw-bold" style="font-size: 0.7rem;">{{ $bike->stars }}</span>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                                        <h6 class="text-dark fw-bold mb-0">₹{{ number_format($bike->price, 0) }}</h6>
                                        <a href="{{ route('bikes.show', $bike->id) }}" class="btn btn-sm btn-primary rounded-pill px-3 py-1" style="font-size: 0.8rem;">
                                            View <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif


    {{-- ========== BRANDS SECTION ========== --}}
    <section class="py-5">
        <div class="container">
            <h2 class="fw-bold mb-4">Shop by Brand</h2>
            <div class="row g-3">
                @foreach($brands as $brand)
                    <div class="col-6 col-md-3 col-lg-2">
                        <a href="{{ route('bikes.index', ['brand' => $brand->id]) }}" class="text-decoration-none">
                            <div class="card text-center h-100 shadow-sm bike-card">
                                <div class="card-body">
                                    <h6 class="card-title mb-1">{{ $brand->name }}</h6>
                                    <small class="text-muted">{{ $brand->bikes_count }} bikes</small>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

            {{-- ========== LATEST BIKES ========== --}}
    <section class="py-5" style="background-color: #f8f9fa;">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-1">Latest Arrivals</h3>
                    <p class="text-muted mb-0">Fresh stock just added to our showroom</p>
                </div>
                <a href="{{ route('bikes.index', ['sort' => 'latest']) }}" class="btn btn-outline-dark rounded-pill btn-sm px-4 fw-bold">View All</a>
            </div>

            <div class="row g-4">
                @foreach($latestBikes as $bike)
                    <div class="col-6 col-md-4 col-lg-3"> 
                        <a href="{{ route('bikes.show', $bike->id) }}" class="text-decoration-none">
                            <div class="card border-0 shadow-sm latest-card h-100" style="border-radius: 16px; overflow: hidden; transition: all 0.3s ease; background: #fff;">
                                
                                {{-- Image Area --}}
                                <div class="position-relative overflow-hidden bg-light" style="height: 200px;">
                                    <img src="{{ $bike->primary_image_url }}" class="w-100 h-100 latest-img" alt="{{ $bike->name }}" style="object-fit: cover; transition: transform 0.5s ease;">
                                    
                                    {{-- Condition Badge (Minimal) --}}
                                    <div class="position-absolute bottom-0 start-0 m-2">
                                        <span class="badge bg-white text-dark shadow-sm px-2 py-1 rounded" style="font-size: 0.7rem;">
                                            {{ $bike->condition }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Details Area --}}
                                <div class="card-body p-3 d-flex flex-column">
                                    <h6 class="fw-bold text-dark mb-1 text-truncate">{{ $bike->name }}</h6>
                                    <small class="text-muted mb-3">{{ $bike->brand->name }}</small>
                                    
                                    {{-- Specs in small pills --}}
                                    <div class="d-flex gap-2 mb-3" style="font-size: 0.7rem;">
                                        <span class="bg-light text-dark px-2 py-1 rounded"><i class="bi bi-calendar"></i> {{ $bike->year }}</span>
                                        <span class="bg-light text-dark px-2 py-1 rounded"><i class="bi bi-speedometer2"></i> {{ number_format($bike->km_driven) }} km</span>
                                    </div>
                                    
                                    <div class="mt-auto d-flex justify-content-between align-items-center pt-3 border-top">
                                        <h6 class="text-primary fw-bold mb-0">₹{{ number_format($bike->price, 0) }}</h6>
                                        <i class="bi bi-arrow-right-circle-fill text-primary fs-5 arrow-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

        {{-- ========== SELL YOUR BIKE SECTION (Compact & Modern) ========== --}}
    <section class="py-4 position-relative overflow-hidden" style="background: linear-gradient(180deg, #f8f9fa 0%, #e9ecef 100%);">
        
        <div class="container position-relative z-1 py-3">
            <div class="row align-items-center">
                
                {{-- Left: Text & Features --}}
                <div class="col-lg-6 mb-4 mb-lg-0 pe-lg-4">
                    <span class="badge bg-primary bg-opacity-10 text-primary mb-2 px-2 py-1 rounded-pill fw-bold" style="font-size: 0.75rem;">
                        <i class="bi bi-star-fill me-1"></i> Premium Service
                    </span>
                    <h2 class="fw-bold text-dark mb-2" style="font-family: 'Cinzel', serif; font-size: 2.2rem; line-height: 1.2;">
                        Sell Your Bike at the <span class="text-primary">BEST PRICE</span> in Minutes
                    </h2>
                    <p class="text-muted mb-3" style="font-size: 0.95rem;">
                        Get the best market price for your used bike. We ensure a smooth, hassle-free process with no middlemen and direct deals.
                    </p>
                    
                    {{-- Compact Features --}}
                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2 bg-white p-2 rounded-3 shadow-sm border border-light">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <span class="fw-semibold text-dark" style="font-size: 0.85rem;">Instant Valuation</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2 bg-white p-2 rounded-3 shadow-sm border border-light">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <span class="fw-semibold text-dark" style="font-size: 0.85rem;">Free Inspection</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2 bg-white p-2 rounded-3 shadow-sm border border-light">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <span class="fw-semibold text-dark" style="font-size: 0.85rem;">Trusted Process</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2 bg-white p-2 rounded-3 shadow-sm border border-light">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <span class="fw-semibold text-dark" style="font-size: 0.85rem;">Instant Payment</span>
                            </div>
                        </div>
                    </div>
                    
                    @auth
                        <a href="{{ route('sell-requests.index') }}" class="btn btn-primary px-4 py-2 rounded-pill fw-bold shadow-sm hover-lift" style="font-size: 0.95rem;">
                            <i class="bi bi-tag-fill me-2"></i> Sell Your Bike Now
                        </a>
                    @else
                        <a href="{{ route('login') }}?msg=sell" class="btn btn-primary px-4 py-2 rounded-pill fw-bold shadow-sm hover-lift" style="font-size: 0.95rem;">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Login to Sell Your Bike
                        </a>
                    @endauth
                </div>

                {{-- Right: How it Works (Steps) --}}
                <div class="col-lg-6 text-center position-relative d-none d-lg-block">
                    
                    <div class="position-relative z-1 bg-white p-4 rounded-4 shadow-lg border border-light" style="max-width: 420px; margin: 0 auto;">
                        
                        <h5 class="fw-bold text-dark mb-4 text-start border-bottom pb-3">
                            <i class="bi bi-stars text-warning me-2"></i> How It Works?
                        </h5>

                        {{-- Step 1 --}}
                        <div class="d-flex align-items-start gap-3 mb-4 position-relative">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm" style="width: 35px; height: 35px; font-weight: bold; z-index: 2;">
                                1
                            </div>
                            {{-- Line --}}
                            <div class="position-absolute" style="width: 2px; height: 100%; background: #e9ecef; left: 17px; top: 35px; z-index: 1;"></div>
                            
                            <div class="text-start">
                                <h6 class="mb-1 fw-bold" style="font-size: 0.95rem;">Submit Details</h6>
                                <p class="text-muted mb-0" style="font-size: 0.8rem;">Fill the form with your bike details and upload photos.</p>
                            </div>
                        </div>

                        {{-- Step 2 --}}
                        <div class="d-flex align-items-start gap-3 mb-4 position-relative">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm" style="width: 35px; height: 35px; font-weight: bold; z-index: 2;">
                                2
                            </div>
                            <div class="position-absolute" style="width: 2px; height: 100%; background: #e9ecef; left: 17px; top: 35px; z-index: 1;"></div>
                            
                            <div class="text-start">
                                <h6 class="mb-1 fw-bold" style="font-size: 0.95rem;">Get Valuation</h6>
                                <p class="text-muted mb-0" style="font-size: 0.8rem;">Our experts will review the details and offer the best price.</p>
                            </div>
                        </div>

                        {{-- Step 3 --}}
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm" style="width: 35px; height: 35px; font-weight: bold; z-index: 2;">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div class="text-start">
                                <h6 class="mb-1 fw-bold" style="font-size: 0.95rem;">Get Paid Instantly</h6>
                                <p class="text-muted mb-0" style="font-size: 0.8rem;">Accept the offer and receive money directly in your account.</p>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- RTO Documentation Trust Bar --}}
    <div class="bg-primary bg-opacity-10 py-3 border-top border-bottom border-primary border-opacity-25">
        <div class="container text-center">
            <h5 class="mb-0 fw-bold text-primary">
                <i class="bi bi-patch-check-fill me-2"></i> All RTO related documentations are completely handled by us!
            </h5>
            <p class="mb-0 text-muted small mt-1">100% Legal, Verified & Transferable documents. No hidden hassles.</p>
        </div>
    </div>

@endsection
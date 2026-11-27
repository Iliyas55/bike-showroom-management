@extends('layouts.app')

@section('title', 'All Bikes - ' . $setting->showroom_name)

@section('content')

    <div class="container py-4">
        <h2 class="fw-bold mb-4">
            <i class="bi bi-bicycle"></i> Available Bikes
        </h2>

        <div class="row">
            {{-- ========== SIDEBAR FILTERS ========== --}}
            <div class="col-lg-3 mb-4">
                <div class="card shadow-sm sticky-top" style="top: 80px;">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="bi bi-funnel"></i> Filters</h6>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('bikes.index') }}" id="filterForm">
                            {{-- Search (hidden field, search form top se handle hoga) --}}
                            @if(request('search'))
                                <input type="hidden" name="search" value="{{ request('search') }}">
                            @endif

                            {{-- Brand --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Brand</label>
                                <select name="brand" class="form-select form-select-sm">
                                    <option value="">All Brands</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Category --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Category</label>
                                <select name="category" class="form-select form-select-sm">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Price range --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Price Range (₹)</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input type="number" name="min_price" class="form-control form-control-sm"
                                            placeholder="Min" value="{{ request('min_price') }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" name="max_price" class="form-control form-control-sm"
                                            placeholder="Max" value="{{ request('max_price') }}">
                                    </div>
                                </div>
                            </div>

                            {{-- Year --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Year</label>
                                <select name="year" class="form-select form-select-sm">
                                    <option value="">All Years</option>
                                    @foreach($years as $year)
                                        <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Condition --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Condition</label>
                                <select name="condition" class="form-select form-select-sm">
                                    <option value="">All Conditions</option>
                                    <option value="Excellent" {{ request('condition') == 'Excellent' ? 'selected' : '' }}>Excellent</option>
                                    <option value="Good" {{ request('condition') == 'Good' ? 'selected' : '' }}>Good</option>
                                    <option value="Fair" {{ request('condition') == 'Fair' ? 'selected' : '' }}>Fair</option>
                                </select>
                            </div>

                            {{-- Sort --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Sort By</label>
                                <select name="sort" class="form-select form-select-sm">
                                    <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>Latest First</option>
                                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary btn-sm w-100 mb-2">
                                <i class="bi bi-funnel-fill"></i> Apply Filters
                            </button>
                            <a href="{{ route('bikes.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                                <i class="bi bi-x-circle"></i> Clear Filters
                            </a>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ========== BIKES LISTING ========== --}}
            <div class="col-lg-9">
                {{-- Search bar + results count --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <form method="GET" action="{{ route('bikes.index') }}" class="d-flex flex-grow-1" style="max-width: 400px;">
                        {{-- Preserve filters during search --}}
                        @foreach(['brand', 'category', 'min_price', 'max_price', 'year', 'condition', 'sort'] as $field)
                            @if(request($field))
                                <input type="hidden" name="{{ $field }}" value="{{ request($field) }}">
                            @endif
                        @endforeach
                        <input type="text" name="search" class="form-control form-control-sm me-2"
                            placeholder="Search by name or brand..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>

                    <small class="text-muted">
                        {{ $bikes->total() }} bikes found
                    </small>
                </div>

                {{-- Active filters chips --}}
                @if(request()->anyFilled(['search', 'brand', 'category', 'min_price', 'max_price', 'year', 'condition']))
                    <div class="mb-3">
                        <small class="text-muted">Active filters:</small>
                        @if(request('search'))
                            <span class="badge bg-secondary">Search: {{ request('search') }}</span>
                        @endif
                        @if(request('brand'))
                            <span class="badge bg-secondary">{{ $brands->firstWhere('id', request('brand'))->name ?? '' }}</span>
                        @endif
                        @if(request('category'))
                            <span class="badge bg-secondary">{{ $categories->firstWhere('id', request('category'))->name ?? '' }}</span>
                        @endif
                        @if(request('year'))
                            <span class="badge bg-secondary">Year: {{ request('year') }}</span>
                        @endif
                        @if(request('condition'))
                            <span class="badge bg-secondary">{{ request('condition') }}</span>
                        @endif
                    </div>
                @endif

                {{-- Bikes grid --}}
                @if($bikes->count() > 0)
                    <div class="row g-3">
                        @foreach($bikes as $bike)
                            <div class="col-6 col-md-4">
                                <div class="card h-100 shadow-sm bike-card">
                                    <img src="{{ $bike->primary_image_url }}" class="card-img-top" alt="{{ $bike->name }}">
                                    <div class="card-body d-flex flex-column">
                                        <small class="text-muted">{{ $bike->brand->name }}</small>
                                        <h6 class="card-title mb-1">{{ $bike->name }}</h6>
                                        <p class="small text-muted mb-2">
                                            {{ $bike->year }} &middot; {{ number_format($bike->km_driven) }} km
                                        </p>
                                        <span class="badge bg-light text-dark mb-2 border">
                                            {{ $bike->stars }} ({{ $bike->condition }})
                                        </span>
                                        <h5 class="text-primary mt-auto">₹{{ number_format($bike->price, 0) }}</h5>
                                        <a href="{{ route('bikes.show', $bike->id) }}" class="btn btn-sm btn-outline-primary w-100 mt-2">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-4 d-flex justify-content-center">
                        {{ $bikes->links() }}
                    </div>
                @else
                    <div class="alert alert-warning text-center py-5">
                        <i class="bi bi-exclamation-circle" style="font-size: 3rem;"></i>
                        <h5 class="mt-3">No bikes found</h5>
                        <p class="mb-0">Try changing your filters or search terms.</p>
                        <a href="{{ route('bikes.index') }}" class="btn btn-primary mt-3">Clear All Filters</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection
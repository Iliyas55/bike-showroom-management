@extends('layouts.app')

@section('title', $bike->name . ' - ' . $setting->showroom_name)

@section('content')

    <div class="container py-4">

        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('bikes.index') }}">Bikes</a></li>
                <li class="breadcrumb-item active">{{ $bike->name }}</li>
            </ol>
        </nav>

        <div class="row">
            {{-- ========== LEFT: IMAGES ========== --}}
            <div class="col-lg-7 mb-4">
                @if($bike->images->count() > 0)
                    <div id="bikeCarousel" class="carousel slide shadow-sm rounded overflow-hidden" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            @foreach($bike->images as $index => $image)
                                <button type="button" data-bs-target="#bikeCarousel" data-bs-slide-to="{{ $index }}"
                                    class="{{ $index == 0 ? 'active' : '' }}"></button>
                            @endforeach
                        </div>
                        <div class="carousel-inner">
                            @foreach($bike->images as $index => $image)
                                <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                    <img src="{{ $image->image_url }}" class="d-block w-100" alt="{{ $bike->name }}"
                                        style="height: 450px; object-fit: cover;">
                                </div>
                            @endforeach
                        </div>
                        @if($bike->images->count() > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#bikeCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon bg-dark rounded"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#bikeCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon bg-dark rounded"></span>
                            </button>
                        @endif
                    </div>
                @else
                    <img src="https://via.placeholder.com/800x450?text=No+Image" class="img-fluid rounded shadow-sm" alt="{{ $bike->name }}">
                @endif
            </div>

            {{-- ========== RIGHT: DETAILS ========== --}}
            <div class="col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-body">
                        {{-- Brand + name --}}
                        <small class="text-muted text-uppercase">{{ $bike->brand->name }}</small>
                        <h2 class="fw-bold mb-2">{{ $bike->name }}</h2>

                        {{-- Status badges --}}
                        <div class="mb-3">
                            @if($bike->isAvailable())
                                <span class="badge bg-success">Available</span>
                            @else
                                <span class="badge bg-danger">Sold</span>
                            @endif
                            <span class="badge bg-light text-dark border">{{ $bike->stars }} ({{ $bike->condition }})</span>
                            @if($bike->is_featured)
                                <span class="badge bg-warning text-dark"><i class="bi bi-star-fill"></i> Featured</span>
                            @endif
                        </div>

                        {{-- Price --}}
                        <h3 class="text-primary fw-bold mb-3">₹{{ number_format($bike->price, 0) }}</h3>

                        {{-- Specs table --}}
                        <table class="table table-sm table-borderless mb-3">
                            <tbody>
                                <tr>
                                    <td class="text-muted"><i class="bi bi-calendar"></i> Year</td>
                                    <td class="fw-semibold">{{ $bike->year }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted"><i class="bi bi-file-earmark-text"></i> Reg. Year</td>
                                    <td class="fw-semibold">{{ $bike->registration_year }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted"><i class="bi bi-speedometer"></i> KM Driven</td>
                                    <td class="fw-semibold">{{ number_format($bike->km_driven) }} km</td>
                                </tr>
                                <tr>
                                    <td class="text-muted"><i class="bi bi-fuel-pump"></i> Fuel</td>
                                    <td class="fw-semibold">{{ $bike->fuel_type }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted"><i class="bi bi-gear"></i> Engine</td>
                                    <td class="fw-semibold">{{ $bike->engine_cc }} cc</td>
                                </tr>
                                <tr>
                                    <td class="text-muted"><i class="bi bi-tag"></i> Model</td>
                                    <td class="fw-semibold">{{ $bike->model }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted"><i class="bi bi-grid"></i> Category</td>
                                    <td class="fw-semibold">{{ $bike->category->name }}</td>
                                </tr>
                            </tbody>
                        </table>

                        <hr>

                        {{-- Action buttons --}}
                        <div class="d-grid gap-2">
                            @if($bike->isAvailable())
                                {{-- Send Enquiry Button --}}
                                @auth
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#enquiryModal">
                                        <i class="bi bi-envelope"></i> Send Enquiry
                                    </button>
                                @else
                                    <a href="{{ route('login') }}?msg=enquiry" class="btn btn-primary">
                                    <i class="bi bi-box-arrow-in-right"></i> Login to Send Enquiry
                                </a>
                                @endauth

                                {{-- Add to Wishlist Button --}}
                                @auth
                                    @php
                                        $inWishlist = auth()->user()->wishlists()->where('bike_id', $bike->id)->exists();
                                    @endphp
                                    <form method="POST" action="{{ route('wishlist.toggle', $bike->id) }}">
                                        @csrf
                                        @if($inWishlist)
                                            <button type="submit" class="btn btn-danger w-100">
                                                <i class="bi bi-heart-fill"></i> Remove from Wishlist
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-outline-danger w-100">
                                                <i class="bi bi-heart"></i> Add to Wishlist
                                            </button>
                                        @endif
                                    </form>
                                @else
                                    <a href="{{ route('login') }}?msg=wishlist" class="btn btn-outline-danger">
                                        <i class="bi bi-box-arrow-in-right"></i> Login to Add to Wishlist
                                    </a>
                                @endauth

                                {{-- Contact Showroom --}}
                                <a href="#" class="btn btn-outline-success">
                                    <i class="bi bi-telephone"></i> Contact Showroom
                                </a>
                            @else
                                <div class="alert alert-warning mb-0">
                                    <i class="bi bi-exclamation-circle"></i> This bike has been sold.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========== DESCRIPTION ========== --}}
        <div class="card shadow-sm mt-4">
            <div class="card-body">
                <h5 class="fw-bold"><i class="bi bi-file-text"></i> Description</h5>
                <p class="mb-0">{{ $bike->description }}</p>
            </div>
        </div>

        {{-- ========== RELATED BIKES ========== --}}
        @if($relatedBikes->count() > 0)
            <div class="mt-5">
                <h4 class="fw-bold mb-3">Related Bikes</h4>
                <div class="row g-3">
                    @foreach($relatedBikes as $related)
                        <div class="col-6 col-md-3">
                            <div class="card h-100 shadow-sm bike-card">
                                <img src="{{ $related->primary_image_url }}" class="card-img-top" alt="{{ $related->name }}">
                                <div class="card-body">
                                    <small class="text-muted">{{ $related->brand->name }}</small>
                                    <h6 class="card-title">{{ $related->name }}</h6>
                                    <h6 class="text-primary">₹{{ number_format($related->price, 0) }}</h6>
                                    <a href="{{ route('bikes.show', $related->id) }}" class="btn btn-sm btn-outline-primary w-100 mt-2">
                                        View
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- ========== ENQUIRY MODAL ========== --}}
    @if($bike->isAvailable())
        <div class="modal fade" id="enquiryModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="{{ route('enquiries.store') }}">
                        @csrf
                        <input type="hidden" name="bike_id" value="{{ $bike->id }}">

                        <div class="modal-header">
                            <h5 class="modal-title">Send Enquiry for {{ $bike->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" required
                                    value="{{ auth()->check() ? auth()->user()->name : old('name') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" class="form-control" required
                                    pattern="[0-9]{10}" 
                                    maxlength="10"
                                    title="Please enter a valid 10-digit mobile number"
                                    placeholder="9876543210"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"
                                    value="{{ auth()->check() ? auth()->user()->phone : old('phone') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" required
                                    value="{{ auth()->check() ? auth()->user()->email : old('email') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Message <span class="text-danger">*</span></label>
                                <textarea name="message" class="form-control" rows="3" required
                                    placeholder="Interested in this bike? Send us your enquiry.">{{ old('message') }}</textarea>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Send Enquiry
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

@endsection
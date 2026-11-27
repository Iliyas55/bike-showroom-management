@extends('layouts.admin')

@section('title', 'Sell Request Details')
@section('page_title', 'Sell Request Details')

@section('content')
<div class="container py-2">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('admin.sell-requests.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
        <div>
            @if($request->status == 'pending')
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fs-6">Pending Request</span>
            @elseif($request->status == 'approved')
                <span class="badge bg-success px-3 py-2 rounded-pill fs-6">Approved</span>
            @else
                <span class="badge bg-danger px-3 py-2 rounded-pill fs-6">Rejected</span>
            @endif
        </div>
    </div>

    <div class="row">
        {{-- Left Side: Photos Gallery --}}
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-images me-2"></i>Bike Photos</h6>
                </div>
                <div class="card-body bg-light">
                    @if($request->images->count() > 0)
                        <div id="imageCarousel" class="carousel slide shadow-sm rounded overflow-hidden" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                @foreach($request->images as $index => $img)
                                    <button type="button" data-bs-target="#imageCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}"></button>
                                @endforeach
                            </div>
                            <div class="carousel-inner">
                                @foreach($request->images as $index => $img)
                                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                        <img src="{{ asset('storage/' . $img->image_path) }}" class="d-block w-100" alt="Bike Photo" style="height: 400px; object-fit: contain; background: #000;">
                                    </div>
                                @endforeach
                            </div>
                            @if($request->images->count() > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#imageCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon bg-dark rounded"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#imageCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon bg-dark rounded"></span>
                                </button>
                            @endif
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-image fs-1"></i>
                            <p>No photos uploaded by customer.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right Side: Full Details --}}
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-bicycle me-2"></i>Bike Information</h6>
                </div>
                <div class="card-body">
                    <h3 class="fw-bold mb-1">{{ $request->brand }} {{ $request->model }}</h3>
                    <h4 class="text-primary fw-bold mb-4">Expected: ₹{{ number_format($request->expected_price) }}</h4>
                    
                    <table class="table table-bordered">
                        <tr>
                            <th class="bg-light" width="40%">Year</th>
                            <td>{{ $request->year }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">KM Driven</th>
                            <td>{{ number_format($request->km_driven) }} km</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Condition</th>
                            <td>{{ $request->condition }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Submitted On</th>
                            <td>{{ $request->created_at->format('d M, Y h:i A') }}</td>
                        </tr>
                    </table>

                    @if($request->description)
                        <div class="mt-3">
                            <h6 class="fw-bold text-muted">Customer Description:</h6>
                            <p class="bg-light p-3 rounded">{{ $request->description }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-person me-2"></i>Customer Details</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-person-fill text-primary fs-4"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">{{ $request->user->name }}</h5>
                            <small class="text-muted">Customer</small>
                        </div>
                    </div>
                    <p class="mb-2"><i class="bi bi-telephone text-muted me-2"></i> {{ $request->user->phone }}</p>
                    <p class="mb-0"><i class="bi bi-envelope text-muted me-2"></i> {{ $request->user->email }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
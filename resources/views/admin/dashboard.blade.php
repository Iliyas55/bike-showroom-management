@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')

    {{-- STATS CARDS --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-uppercase">Total Bikes</h6>
                    <h2 class="mb-0">{{ $totalBikes }}</h2>
                    <i class="bi bi-bicycle position-absolute bottom-0 end-0 p-3 opacity-25" style="font-size: 3rem;"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-uppercase">Available</h6>
                    <h2 class="mb-0">{{ $availableBikes }}</h2>
                    <i class="bi bi-check-circle position-absolute bottom-0 end-0 p-3 opacity-25" style="font-size: 3rem;"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-uppercase">Sold Bikes</h6>
                    <h2 class="mb-0">{{ $soldBikes }}</h2>
                    <i class="bi bi-tag position-absolute bottom-0 end-0 p-3 opacity-25" style="font-size: 3rem;"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-uppercase">Total Enquiries</h6>
                    <h2 class="mb-0">{{ $totalEnquiries }}</h2>
                    <i class="bi bi-envelope position-absolute bottom-0 end-0 p-3 opacity-25" style="font-size: 3rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- RECENT ENQUIRIES --}}
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Recent Enquiries</h6>
                    <a href="{{ route('admin.enquiries.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Bike</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentEnquiries as $enquiry)
                                <tr>
                                    <td>{{ $enquiry->name }}</td>
                                    <td>{{ $enquiry->bike->name ?? 'N/A' }}</td>
                                    <td><span class="badge {{ $enquiry->status_badge }}">{{ ucfirst($enquiry->status) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">No enquiries yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- RECENT BIKES --}}
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Recently Added Bikes</h6>
                    <a href="{{ route('admin.bikes.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Bike</th>
                                <th>Brand</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentBikes as $bike)
                                <tr>
                                    <td>{{ $bike->name }}</td>
                                    <td>{{ $bike->brand->name ?? 'N/A' }}</td>
                                    <td>
                                        @if($bike->status == 'available')
                                            <span class="badge bg-success">Available</span>
                                        @else
                                            <span class="badge bg-danger">Sold</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">No bikes yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
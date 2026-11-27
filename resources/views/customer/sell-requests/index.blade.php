@extends('layouts.app')
@section('title', 'My Sell Requests')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4"><i class="bi bi-cash-coin text-primary"></i> Sell Your Bike</h2>

    <div class="row">
        {{-- Form Section --}}
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Submit Bike Details</h6>
                </div>
                <div class="card-body">
                    {{-- enctype="multipart/form-data" zaroori hai image upload ke liye --}}
                    <form action="{{ route('sell-requests.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Brand <span class="text-danger">*</span></label>
                            <input type="text" name="brand" class="form-control" placeholder="e.g. Honda" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Model Name <span class="text-danger">*</span></label>
                            <input type="text" name="model" class="form-control" placeholder="e.g. Activa 6G" required>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6">
                                <label class="form-label small fw-bold">Year <span class="text-danger">*</span></label>
                                <input type="number" name="year" class="form-control" placeholder="2019" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">KM Driven <span class="text-danger">*</span></label>
                                <input type="number" name="km_driven" class="form-control" placeholder="15000" required>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Expected Price (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="expected_price" class="form-control" placeholder="50000" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Condition <span class="text-danger">*</span></label>
                            <select name="condition" class="form-select" required>
                                <option value="Excellent">Excellent</option>
                                <option value="Good">Good</option>
                                <option value="Average">Average</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Upload Photos (Max 3)</label>
                            <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
                            <small class="text-muted" style="font-size: 0.75rem;">Select multiple photos (Max 2MB each).</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Description (Optional)</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Any extra details..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Submit Request</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- List Section --}}
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">My Sell Requests</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Bike Details</th>
                                    <th>Photos</th>
                                    <th>Expected Price</th>
                                    <th>Status</th>
                                    <th>Admin Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $req)
                                    <tr>
                                        <td>{{ $req->created_at->format('d M, Y') }}</td>
                                        <td>
                                            <div class="fw-bold">{{ $req->brand }} {{ $req->model }}</div>
                                            <small class="text-muted">{{ $req->year }} • {{ number_format($req->km_driven) }} km • {{ $req->condition }}</small>
                                        </td>
                                        <td>
                                            {{-- User Side Photos Thumbnails & Modal --}}
                                            @if($req->images->count() > 0)
                                                <div class="d-flex gap-1">
                                                    @foreach($req->images as $index => $img)
                                                        <img src="{{ asset('storage/' . $img->image_path) }}" 
                                                             alt="Bike Photo" 
                                                             class="rounded border shadow-sm" 
                                                             style="height: 35px; width: 35px; object-fit: cover; cursor: pointer;"
                                                             data-bs-toggle="modal" 
                                                             data-bs-target="#userPhotoModal{{ $req->id }}-{{ $index }}">
                                                    @endforeach
                                                </div>

                                                {{-- Modals for each image --}}
                                                @foreach($req->images as $index => $img)
                                                    <div class="modal fade" id="userPhotoModal{{ $req->id }}-{{ $index }}" tabindex="-1">
                                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                                            <div class="modal-content border-0 shadow-lg" style="background: rgba(0,0,0,0.9);">
                                                                <div class="modal-header border-0 pb-0">
                                                                    <h6 class="modal-title text-white">Bike Photo - {{ $req->brand }} {{ $req->model }}</h6>
                                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body text-center p-3">
                                                                    <img src="{{ asset('storage/' . $img->image_path) }}" 
                                                                         alt="Bike Photo" 
                                                                         class="img-fluid rounded" 
                                                                         style="max-height: 75vh; object-fit: contain;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <span class="text-muted small">No Photos</span>
                                            @endif
                                        </td>
                                        <td class="fw-bold text-primary">₹{{ number_format($req->expected_price) }}</td>
                                        <td>
                                            @if($req->status == 'pending')
                                                <span class="badge bg-warning text-dark rounded-pill px-2 py-1">Pending</span>
                                            @elseif($req->status == 'approved')
                                                <span class="badge bg-success rounded-pill px-2 py-1">Approved</span>
                                            @else
                                                <span class="badge bg-danger rounded-pill px-2 py-1">Rejected</span>
                                            @endif
                                        </td>
                                        <td><small>{{ $req->admin_remarks ?? '—' }}</small></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center py-4 text-muted">No sell requests yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
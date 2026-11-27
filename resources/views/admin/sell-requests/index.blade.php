@extends('layouts.admin')

@section('title', 'Manage Sell Requests')
@section('page_title', 'Manage Sell Requests')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold">All Customer Sell Requests</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-borderless mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>Customer</th>
                            <th>Bike Details</th>
                            <th>Photos</th>
                            <th>Expected Price</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $req)
                            <tr style="cursor: pointer; transition: background-color 0.2s;" 
                                onclick="window.location='{{ route('admin.sell-requests.show', $req->id) }}';"
                                onmouseover="this.style.backgroundColor='#f8f9fa';"
                                onmouseout="this.style.backgroundColor='';">
                                
                                <td class="ps-4">{{ $req->created_at->format('d M, Y') }}<br><small class="text-muted">{{ $req->created_at->format('h:i A') }}</small></td>
                                <td>
                                    <div class="fw-bold">{{ $req->user->name }}</div>
                                    <div class="small text-muted"><i class="bi bi-telephone"></i> {{ $req->user->phone }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $req->brand }} {{ $req->model }}</div>
                                    <small class="text-muted">{{ $req->year }} • {{ number_format($req->km_driven) }} km • {{ $req->condition }}</small>
                                    @if($req->description)
                                        <br><small class="text-muted fst-italic">"{{ Str::limit($req->description, 30) }}"</small>
                                    @endif
                                </td>
                                <td>
                                    @if($req->images->count() > 0)
                                        <div class="d-flex gap-1">
                                            @foreach($req->images as $index => $img)
                                                <img src="{{ asset('storage/' . $img->image_path) }}" 
                                                     alt="Bike Photo" 
                                                     class="rounded border shadow-sm" 
                                                     style="height: 45px; width: 45px; object-fit: cover; cursor: pointer;"
                                                     onclick="event.stopPropagation();"
                                                     data-bs-toggle="modal" 
                                                     data-bs-target="#photoModal{{ $req->id }}-{{ $index }}">
                                            @endforeach
                                        </div>

                                        {{-- Modals for each image --}}
                                        @foreach($req->images as $index => $img)
                                            <div class="modal fade" id="photoModal{{ $req->id }}-{{ $index }}" tabindex="-1" onclick="event.stopPropagation();">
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
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Pending</span>
                                    @elseif($req->status == 'approved')
                                        <span class="badge bg-success px-3 py-2 rounded-pill">Approved</span>
                                    @else
                                        <span class="badge bg-danger px-3 py-2 rounded-pill">Rejected</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-primary" 
                                            onclick="event.stopPropagation();" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#updateSellModal{{ $req->id }}">
                                        <i class="bi bi-pencil-square"></i> Update
                                    </button>

                                    {{-- Update Modal --}}
                                    <div class="modal fade" id="updateSellModal{{ $req->id }}" tabindex="-1" onclick="event.stopPropagation();">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form action="{{ route('admin.sell-requests.update', $req->id) }}" method="POST" class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title fw-bold">Update Sell Request</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold small text-muted text-uppercase">Status</label>
                                                        <select name="status" class="form-select form-select-lg bg-light border-0" required>
                                                            <option value="pending" {{ $req->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                            <option value="approved" {{ $req->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                                            <option value="rejected" {{ $req->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold small text-muted text-uppercase">Admin Remarks (Optional)</label>
                                                        <textarea name="admin_remarks" class="form-control bg-light border-0" rows="3" placeholder="e.g. Price is too high, can offer 40k">{{ $req->admin_remarks }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0 pt-0">
                                                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center py-5 text-muted">No sell requests found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($requests->hasPages())
            <div class="card-footer bg-white d-flex justify-content-center py-2">
                {{ $requests->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
@extends('layouts.admin')

@section('title', 'Manage Enquiries')
@section('page_title', 'Manage Enquiries')

@section('content')

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold">All Customer Enquiries</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-borderless mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>Customer Info</th>
                            <th>Bike</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($enquiries as $enquiry)
                            <tr>
                                <td class="ps-4">{{ $enquiry->created_at->format('d M, Y') }}<br><small class="text-muted">{{ $enquiry->created_at->format('h:i A') }}</small></td>
                                <td>
                                    <div class="fw-bold">{{ $enquiry->name }}</div>
                                    <div class="small text-muted"><i class="bi bi-telephone me-1"></i> {{ $enquiry->phone }}</div>
                                    <div class="small text-muted"><i class="bi bi-envelope me-1"></i> {{ $enquiry->email }}</div>
                                </td>
                                <td>
                                    @if($enquiry->bike)
                                        <span class="fw-semibold">{{ $enquiry->bike->name }}</span>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary">Deleted</span>
                                    @endif
                                </td>
                                <td><small class="text-muted">{{ Str::limit($enquiry->message, 40) }}</small></td>
                                <td>
                                    <span class="badge {{ $enquiry->status_badge }} px-3 py-2 rounded-pill">{{ ucfirst($enquiry->status) }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        {{-- Chat Button --}}
                                        <a href="{{ route('admin.enquiries.show', $enquiry->id) }}" class="btn btn-sm btn-light border position-relative action-btn" data-bs-toggle="tooltip" title="Open Chat">
                                            <i class="bi bi-chat-dots-fill text-info"></i>
                                            @if($enquiry->unread_count > 0)
                                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light" style="font-size: 0.6rem; padding: 4px 6px;">
                                                    {{ $enquiry->unread_count }}
                                                </span>
                                            @endif
                                        </a>

                                        {{-- Update Button --}}
                                        <button class="btn btn-sm btn-light border action-btn" data-bs-toggle="modal" data-bs-target="#updateEnquiryModal{{ $enquiry->id }}" data-bs-toggle="tooltip" title="Update Status">
                                            <i class="bi bi-pencil-square text-primary"></i>
                                        </button>
                                    </div>

                                    {{-- Update Modal --}}
                                    <div class="modal fade" id="updateEnquiryModal{{ $enquiry->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form action="{{ route('admin.enquiries.update', $enquiry->id) }}" method="POST" class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title fw-bold">Update Status</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold small text-muted text-uppercase">Customer Message</label>
                                                        <textarea class="form-control bg-light border-0" rows="2" readonly>{{ $enquiry->message }}</textarea>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold small text-muted text-uppercase">Status</label>
                                                        <select name="status" class="form-select form-select-lg bg-light border-0" required style="font-size: 0.95rem;">
                                                            <option value="pending" {{ $enquiry->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                            <option value="contacted" {{ $enquiry->status == 'contacted' ? 'selected' : '' }}>Contacted</option>
                                                            <option value="completed" {{ $enquiry->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                                            <option value="cancelled" {{ $enquiry->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold small text-muted text-uppercase">Admin Remarks (Optional)</label>
                                                        <textarea name="admin_remarks" class="form-control bg-light border-0" rows="2" placeholder="e.g. Called customer, they will visit tomorrow">{{ $enquiry->admin_remarks }}</textarea>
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
                            <tr><td colspan="6" class="text-center py-5 text-muted">No enquiries found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($enquiries->hasPages())
            <div class="card-footer bg-white d-flex justify-content-center py-2">
                {{ $enquiries->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    <style>
        /* Modern Action Buttons */
        .action-btn {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: all 0.2s ease;
            background: #fff;
        }
        .action-btn:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }
        .table-borderless tbody tr {
            border-bottom: 1px solid #f0f0f0;
        }
        .table-borderless tbody tr:hover {
            background-color: #f8f9fa;
        }
    </style>
    
    {{-- Tooltip Initialization --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });
    </script>

@endsection
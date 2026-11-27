@extends('layouts.app')

@section('title', 'My Enquiries - ' . $setting->showroom_name)

@section('content')
    <div class="container py-4">
        <h2 class="fw-bold mb-4"><i class="bi bi-envelope-fill text-primary"></i> My Enquiries</h2>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Bike</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($enquiries as $enquiry)
                                <tr>
                                    <td>{{ $enquiry->created_at->format('d M, Y') }}</td>
                                    <td>
                                        @if($enquiry->bike)
                                            <a href="{{ route('bikes.show', $enquiry->bike_id) }}" class="text-decoration-none fw-bold">
                                                {{ $enquiry->bike->name }}
                                            </a>
                                        @else
                                            <span class="text-muted">Bike Deleted</span>
                                        @endif
                                    </td>
                                    <td><small>{{ Str::limit($enquiry->message, 50) }}</small></td>
                                    <td>
                                        <span class="badge {{ $enquiry->status_badge }}">{{ ucfirst($enquiry->status) }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('enquiries.show', $enquiry->id) }}" class="btn btn-sm btn-primary position-relative">
                                            <i class="bi bi-chat-dots"></i> View Chat
                                            @if($enquiry->unread_count > 0)
                                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light">
                                                    {{ $enquiry->unread_count }}
                                                </span>
                                            @endif
                                        </a>
                                        
                                        <form action="{{ route('enquiries.destroy', $enquiry->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this enquiry? This action cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger ms-1">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">You haven't sent any enquiries yet.</td>
                                </tr>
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
    </div>
@endsection
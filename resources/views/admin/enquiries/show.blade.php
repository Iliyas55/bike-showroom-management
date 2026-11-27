@extends('layouts.admin')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Chat with {{ $enquiry->name }}</h4>
        <a href="{{ route('admin.enquiries.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <!-- Chat Box Background & Height -->
        <div class="card-body" style="height: 350px; overflow-y: auto; background: #f4f7f6;">
            
            <!-- Initial Enquiry Message -->
            <div class="d-flex justify-content-start mb-3">
                <div class="bg-white p-3 rounded-4 shadow-sm border" style="max-width: 75%;">
                    <small class="text-muted d-block fw-bold mb-1" style="font-size: 11px;">Customer (Initial Enquiry)</small>
                    <span style="font-size: 14px;">{{ $enquiry->message }}</span>
                </div>
            </div>

            <!-- Naye Messages Thread -->
            @foreach($enquiry->messages as $msg)
                @if($msg->user_id)
                    <!-- Customer Message (Left) -->
                    <div class="d-flex justify-content-start mb-3">
                        <div class="bg-white p-3 rounded-4 shadow-sm border" style="max-width: 75%;">
                            <small class="text-muted d-block fw-bold mb-1" style="font-size: 11px;">{{ $enquiry->name }}</small>
                            <span style="font-size: 14px;">{{ $msg->message }}</span>
                        </div>
                    </div>
                @else
                    <!-- Admin Message (Right) -->
                    <div class="d-flex justify-content-end mb-3">
                        <div class="bg-primary text-white p-3 rounded-4 shadow-sm" style="max-width: 75%;">
                            <small class="text-white-50 d-block fw-bold mb-1" style="font-size: 11px;">You (Admin)</small>
                            <span style="font-size: 14px;">{{ $msg->message }}</span>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <!-- Reply Form -->
        <div class="card-footer bg-white py-3 border-top-0">
            <form action="{{ route('admin.enquiries.reply', $enquiry->id) }}" method="POST" class="d-flex gap-2">
                @csrf
                <input type="text" name="message" class="form-control rounded-pill bg-light border-0 px-4" placeholder="Type your reply here..." required autocomplete="off">
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Send <i class="bi bi-send ms-1"></i></button>
            </form>
        </div>
    </div>
</div>
@endsection
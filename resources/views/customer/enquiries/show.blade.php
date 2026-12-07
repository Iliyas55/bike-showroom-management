@extends('layouts.app')

@section('title', 'Chat with Admin')

@section('content')
{{-- Full Width Container --}}
<div class="container-fluid py-3">
    
    {{-- Full Height Chat Card --}}
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden position-relative" style="height: calc(100vh - 80px);">
        
        {{-- Stylish Header --}}
        <div class="py-3 px-4 d-flex align-items-center gap-3" style="background: linear-gradient(135deg, #1e1e2f 0%, #2a2a40 100%);">
            <a href="{{ route('enquiries.index') }}" class="text-white text-decoration-none">
                <i class="bi bi-arrow-left fs-4"></i>
            </a>
            <div class="position-relative">
                <div class="bg-primary bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; border: 2px solid #0d6efd;">
                    <i class="bi bi-bicycle text-white fs-5"></i>
                </div>
                <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-dark rounded-circle" style="width: 10px; height: 10px;"></span>
            </div>
            <div>
                <h5 class="mb-0 fw-bold text-white">{{ $enquiry->bike->name ?? 'Bike Enquiry' }}</h5>
                <small class="text-white-50" style="font-size: 0.75rem;"><i class="bi bi-shield-check me-1"></i> Official Showroom Support</small>
            </div>
        </div>

        {{-- Chat Body --}}
        <div id="chatBody" class="card-body p-4 flex-grow-1" style="overflow-y: auto; background-color: #f0f2f5; background-image: url('https://www.transparenttextures.com/patterns/cubes.png');">
            
            {{-- Initial Enquiry --}}
            <div class="d-flex justify-content-end mb-4">
                <div class="bg-primary text-white p-3 rounded-4 shadow-sm position-relative" style="max-width: 75%; border-bottom-right-radius: 4px !important;">
                    <small class="text-white-50 d-block fw-bold mb-1" style="font-size: 12px; text-transform: uppercase;">Your Initial Enquiry</small>
                    <p class="mb-1" style="font-size: 16.5px; line-height: 1.5; white-space: pre-wrap;">{{ $enquiry->message }}</p>
                    <div class="text-end mt-1">
                        <small class="text-white-50" style="font-size: 11px;">
                            @if($enquiry->created_at->isToday())
                                Today, {{ $enquiry->created_at->timezone('Asia/Kolkata')->format('h:i A') }}
                            @else
                                {{ $enquiry->created_at->timezone('Asia/Kolkata')->format('d M, h:i A') }}
                            @endif
                            <i class="bi bi-check2-all ms-1 text-info"></i>
                        </small>
                    </div>
                </div>
            </div>

            {{-- Messages --}}
            @foreach($enquiry->messages as $msg)
                @if($msg->user_id == auth()->id())
                    {{-- User Message --}}
                    <div class="d-flex justify-content-end mb-4">
                        <div class="bg-primary text-white p-3 rounded-4 shadow-sm position-relative" style="max-width: 75%; border-bottom-right-radius: 4px !important;">
                            <p class="mb-1" style="font-size: 16.5px; line-height: 1.5; white-space: pre-wrap;">{{ $msg->message }}</p>
                            <div class="text-end mt-1">
                                <small class="text-white-50" style="font-size: 11px;">
                                    @if($msg->created_at->isToday())
                                        Today, {{ $msg->created_at->timezone('Asia/Kolkata')->format('h:i A') }}
                                    @else
                                        {{ $msg->created_at->timezone('Asia/Kolkata')->format('d M, h:i A') }}
                                    @endif
                                    <i class="bi bi-check2-all ms-1 text-info"></i>
                                </small>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- Admin Message --}}
                    <div class="d-flex justify-content-start mb-4">
                        <div class="bg-white p-3 rounded-4 shadow-sm position-relative" style="max-width: 75%; border-bottom-left-radius: 4px !important; border: 1px solid #e9ecef;">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="bi bi-person-circle text-primary fs-6"></i>
                                <small class="text-primary fw-bold" style="font-size: 12px; text-transform: uppercase;">Admin</small>
                            </div>
                            <p class="mb-1 text-dark" style="font-size: 16.5px; line-height: 1.5; white-space: pre-wrap;">{{ $msg->message }}</p>
                            <div class="text-end mt-1">
                                <small class="text-muted" style="font-size: 11px;">
                                    @if($msg->created_at->isToday())
                                        Today, {{ $msg->created_at->timezone('Asia/Kolkata')->format('h:i A') }}
                                    @else
                                        {{ $msg->created_at->timezone('Asia/Kolkata')->format('d M, h:i A') }}
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
            {{-- Bottom Anchor --}}
            <div id="bottomAnchor"></div>
        </div>
        
        {{-- Scroll to Bottom Floating Button --}}
        <button id="scrollToBottomBtn" class="btn btn-primary rounded-circle shadow-lg position-absolute" 
                style="bottom: 90px; right: 30px; width: 45px; height: 45px; display: none; z-index: 100;">
            <i class="bi bi-arrow-down fs-5"></i>
        </button>

        {{-- Reply Form --}}
        <div class="card-footer bg-white py-3 border-top border-light">
            <form action="{{ route('enquiries.reply', $enquiry->id) }}" method="POST" class="d-flex gap-2 align-items-center">
                @csrf
                <input type="text" name="message" class="form-control rounded-pill border-0 bg-light px-4 py-3" placeholder="Type a message..." required autocomplete="off" style="box-shadow: none; font-size: 16px;">
                <button type="submit" class="btn btn-primary rounded-circle shadow-lg d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink: 0;">
                    <i class="bi bi-send-fill fs-5"></i>
                </button>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chatBody = document.getElementById('chatBody');
        const scrollBtn = document.getElementById('scrollToBottomBtn');
        const bottomAnchor = document.getElementById('bottomAnchor');

        // Function: Scroll to bottom smoothly
        function scrollToBottom(smooth = true) {
            if (smooth) {
                bottomAnchor.scrollIntoView({ behavior: 'smooth', block: 'end' });
            } else {
                chatBody.scrollTop = chatBody.scrollHeight;
            }
        }

        // Initial Load: Scroll to bottom instantly
        scrollToBottom(false);

        // Scroll event: Button show/hide logic
        chatBody.addEventListener('scroll', function() {
            const scrollPosition = chatBody.scrollTop + chatBody.clientHeight;
            const scrollHeight = chatBody.scrollHeight;

            if (scrollHeight - scrollPosition > 150) {
                scrollBtn.style.display = 'block';
            } else {
                scrollBtn.style.display = 'none';
            }
        });

        // Click event: Smooth scroll to bottom
        scrollBtn.addEventListener('click', function() {
            scrollToBottom(true);
        });
    });
</script>
@endpush
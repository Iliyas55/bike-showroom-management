@extends('layouts.admin')
@section('content')
<div class="container-fluid py-3">
    
    {{-- Full Height Chat Card --}}
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden position-relative" style="height: calc(100vh - 2px);">
        
        {{-- Stylish Admin Header --}}
        <div class="py-3 px-4 d-flex align-items-center justify-content-between" style="background: #212529; border-bottom: 1px solid #343a40;">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('admin.enquiries.index') }}" class="text-white text-decoration-none">
                    <i class="bi bi-arrow-left fs-4"></i>
                </a>
                <div class="position-relative">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="bi bi-bicycle text-white fs-5"></i>
                    </div>
                    <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-dark rounded-circle" style="width: 10px; height: 10px;"></span>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold text-white">
                        Chat with {{ $enquiry->name }} 
                        <span class="text-warning fs-6 ms-2">({{ $enquiry->bike->name ?? 'Bike' }})</span>
                    </h5>
                    <small class="text-white-50" style="font-size: 0.75rem;"><i class="bi bi-telephone me-1"></i> {{ $enquiry->phone }}</small>
                </div>
            </div>
            
            <div>
                <span class="badge bg-primary bg-opacity-25 text-primary px-3 py-2 rounded-pill border border-primary">
                    <i class="bi bi-shield-lock me-1"></i> Admin View
                </span>
            </div>
        </div>

        {{-- Chat Body --}}
        <div id="chatBody" class="card-body p-4 flex-grow-1" style="overflow-y: auto; background-color: #f4f7f6; background-image: url('https://www.transparenttextures.com/patterns/cubes.png');">
            
            {{-- Initial Enquiry Message --}}
            <div class="d-flex justify-content-start mb-4">
                <div class="bg-white p-3 rounded-4 shadow-sm position-relative" style="max-width: 75%; border-bottom-left-radius: 4px !important; border: 1px solid #e9ecef;">
                    <small class="text-primary fw-bold d-block mb-1" style="font-size: 12px; text-transform: uppercase;">Customer (Initial Enquiry)</small>
                    <p class="mb-1 text-dark" style="font-size: 16.5px; line-height: 1.5; white-space: pre-wrap;">{{ $enquiry->message }}</p>
                    
                    <div class="text-end mt-1">
                        <small class="text-muted" style="font-size: 11px;">
                            @if($enquiry->created_at->isToday())
                                Today, {{ $enquiry->created_at->timezone('Asia/Kolkata')->format('h:i A') }}
                            @else
                                {{ $enquiry->created_at->timezone('Asia/Kolkata')->format('d M, h:i A') }}
                            @endif
                        </small>
                    </div>
                </div>
            </div>

            {{-- Messages Thread --}}
            @foreach($enquiry->messages as $msg)
                @if($msg->user_id)
                    {{-- Customer Message (Left) --}}
                    <div class="d-flex justify-content-start mb-4">
                        <div class="bg-white p-3 rounded-4 shadow-sm position-relative" style="max-width: 75%; border-bottom-left-radius: 4px !important; border: 1px solid #e9ecef;">
                            <small class="text-muted fw-bold d-block mb-1" style="font-size: 12px;">{{ $enquiry->name }}</small>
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
                @else
                    {{-- Admin Message (Right) --}}
                    <div class="d-flex justify-content-end mb-4">
                        <div class="bg-primary text-white p-3 rounded-4 shadow-sm position-relative" style="max-width: 75%; border-bottom-right-radius: 4px !important;">
                            <small class="text-white-50 fw-bold d-block mb-1" style="font-size: 12px; text-transform: uppercase;">You (Admin)</small>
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
                @endif
            @endforeach
            {{-- Bottom Anchor --}}
            <div id="bottomAnchor"></div>
        </div>

        {{-- Scroll to Bottom Floating Button --}}
        <button id="scrollToBottomBtn" class="btn btn-dark rounded-circle shadow-lg position-absolute" 
                style="bottom: 90px; right: 30px; width: 45px; height: 45px; display: none; z-index: 100;">
            <i class="bi bi-arrow-down fs-5"></i>
        </button>

        {{-- Reply Form --}}
        <div class="card-footer bg-white py-3 border-top border-light">
            <form action="{{ route('admin.enquiries.reply', $enquiry->id) }}" method="POST" class="d-flex gap-2 align-items-end">
                @csrf
                <textarea id="messageInput" name="message" class="form-control rounded-4 border-0 bg-light px-4 py-3" placeholder="Type a message..." required autocomplete="off" rows="1" style="box-shadow: none; font-size: 16px; resize: none; max-height: 120px; overflow-y: auto;"></textarea>
                
                <button type="submit" class="btn btn-primary rounded-circle shadow-lg d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink: 0; margin-bottom: 2px;">
                    <i class="bi bi-send-fill fs-5"></i>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chatBody = document.getElementById('chatBody');
        const scrollBtn = document.getElementById('scrollToBottomBtn');
        const bottomAnchor = document.getElementById('bottomAnchor');
        const messageInput = document.getElementById('messageInput');

        // 1. Scroll Function
        function scrollToBottom(smooth = true) {
            if (chatBody) {
                if (smooth) {
                    bottomAnchor.scrollIntoView({ behavior: 'smooth', block: 'end' });
                } else {
                    chatBody.scrollTop = chatBody.scrollHeight;
                }
            }
        }

        // Initial Scroll
        scrollToBottom(false);

        // 2. Scroll Button Logic
        if(chatBody) {
            chatBody.addEventListener('scroll', function() {
                const scrollPosition = chatBody.scrollTop + chatBody.clientHeight;
                const scrollHeight = chatBody.scrollHeight;

                if (scrollHeight - scrollPosition > 150) {
                    scrollBtn.style.display = 'block';
                } else {
                    scrollBtn.style.display = 'none';
                }
            });
        }

        if(scrollBtn) {
            scrollBtn.addEventListener('click', () => scrollToBottom(true));
        }

        // 3. Textarea Auto-grow & Enter key (Shift+Enter for new line)
        if(messageInput) {
            messageInput.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });

            messageInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    this.closest('form').submit(); // Normal form submit
                }
            });
        }
    });
</script>
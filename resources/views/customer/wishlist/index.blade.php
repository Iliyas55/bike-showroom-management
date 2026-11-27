@extends('layouts.app')

@section('title', 'My Wishlist - ' . $setting->showroom_name)

@section('content')
    <div class="container py-4">
        <h2 class="fw-bold mb-4"><i class="bi bi-heart-fill text-danger"></i> My Wishlist</h2>

        <div class="row g-4">
            @forelse($wishlists as $item)
                @if($item->bike)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card h-100 shadow-sm bike-card">
                            <img src="{{ $item->bike->primary_image_url }}" class="card-img-top" alt="{{ $item->bike->name }}">
                            <div class="card-body d-flex flex-column">
                                <small class="text-muted">{{ $item->bike->brand->name }}</small>
                                <h6 class="card-title">{{ $item->bike->name }}</h6>
                                <h6 class="text-primary mt-auto">₹{{ number_format($item->bike->price, 0) }}</h6>
                                
                                <div class="d-flex gap-2 mt-2">
                                    <a href="{{ route('bikes.show', $item->bike->id) }}" class="btn btn-sm btn-outline-primary flex-grow-1">View</a>
                                    
                                    <form method="POST" action="{{ route('wishlist.toggle', $item->bike->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" title="Remove"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-heartbreak text-muted" style="font-size: 4rem;"></i>
                    <h4 class="mt-3">Your wishlist is empty</h4>
                    <p class="text-muted">Save your favourite bikes here to view them later.</p>
                    <a href="{{ route('bikes.index') }}" class="btn btn-primary mt-2">Browse Bikes</a>
                </div>
            @endforelse
        </div>
    </div>
@endsection
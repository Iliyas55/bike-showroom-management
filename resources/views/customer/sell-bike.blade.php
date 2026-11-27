@extends('layouts.app')

@section('title', 'Sell Your Bike - ' . $setting->showroom_name)

@section('content')
    <div class="container py-5 text-center">
        <h2 class="fw-bold">Sell Your Bike</h2>
        <p class="text-muted">Welcome! Our team will contact you shortly to get your bike details.</p>
        <div class="alert alert-info d-inline-block px-4 rounded-pill">
            <i class="bi bi-info-circle me-2"></i> The selling form is coming soon.
        </div>
    </div>
@endsection
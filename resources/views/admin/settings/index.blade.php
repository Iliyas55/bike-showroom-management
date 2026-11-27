@extends('layouts.admin')

@section('title', 'Website Settings')
@section('page_title', 'Website Settings')

@section('content')

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold">Update Showroom Details</h6>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    {{-- Basic Info --}}
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Showroom Name <span class="text-danger">*</span></label>
                        <input type="text" name="showroom_name" class="form-control" value="{{ old('showroom_name', $setting->showroom_name) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Primary Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $setting->email) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Contact Number <span class="text-danger">*</span></label>
                        <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number', $setting->contact_number) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Alternate Contact</label>
                        <input type="text" name="alternate_contact" class="form-control" value="{{ old('alternate_contact', $setting->alternate_contact) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">WhatsApp Number</label>
                        <input type="text" name="whatsapp_number" class="form-control" value="{{ old('whatsapp_number', $setting->whatsapp_number) }}">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold">Address <span class="text-danger">*</span></label>
                        <input type="text" name="address" class="form-control" value="{{ old('address', $setting->address) }}" required>
                    </div>

                    {{-- Links & Social --}}
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Business Hours</label>
                        <input type="text" name="business_hours" class="form-control" value="{{ old('business_hours', $setting->business_hours) }}" placeholder="e.g. Mon-Sat: 10AM - 8PM">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Instagram Link</label>
                        <input type="url" name="instagram_link" class="form-control" value="{{ old('instagram_link', $setting->instagram_link) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Facebook Link</label>
                        <input type="url" name="facebook_link" class="form-control" value="{{ old('facebook_link', $setting->facebook_link) }}">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold">Google Maps Link</label>
                        <input type="url" name="google_maps_link" class="form-control" value="{{ old('google_maps_link', $setting->google_maps_link) }}">
                    </div>

                    {{-- About & Logo --}}
                    <div class="col-md-12">
                        <label class="form-label fw-bold">About Us (Showroom Description) <span class="text-danger">*</span></label>
                        <textarea name="about_us" class="form-control" rows="3" required>{{ old('about_us', $setting->about_us) }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold">Showroom Logo</label>
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ $setting->logo_url }}" alt="Logo" style="height: 60px; width: 60px; object-fit: cover;" class="rounded border">
                            <input type="file" name="logo" class="form-control" accept="image/*">
                        </div>
                        <small class="text-muted">Max 2MB. Leave empty to keep the current logo.</small>
                    </div>
                </div>

                <hr class="my-4">
                
                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save"></i> Save Settings</button>
                </div>
            </form>
        </div>
    </div>

@endsection
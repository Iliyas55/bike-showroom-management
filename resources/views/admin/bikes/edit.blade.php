@extends('layouts.admin')

@section('title', 'Edit Bike')
@section('page_title', 'Edit Bike: ' . $bike->name)

@section('content')

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold">Bike Details</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.bikes.update', $bike->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row g-3">
                    {{-- Basic Info --}}
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Brand <span class="text-danger">*</span></label>
                        <select name="brand_id" class="form-select" required>
                            <option value="">Select Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id', $bike->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                        @error('brand_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $bike->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Bike Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $bike->name) }}" required>
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Model <span class="text-danger">*</span></label>
                        <input type="text" name="model" class="form-control" value="{{ old('model', $bike->model) }}" required>
                        @error('model') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Specs --}}
                    <div class="col-md-3">
                        <label class="form-label fw-bold">mfg. Year <span class="text-danger">*</span></label>
                        <input type="number" name="year" class="form-control" value="{{ old('year', $bike->year) }}" required>
                        @error('year') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Reg. Year <span class="text-danger">*</span></label>
                        <input type="number" name="registration_year" class="form-control" value="{{ old('registration_year', $bike->registration_year) }}" required>
                        @error('registration_year') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">KM Driven <span class="text-danger">*</span></label>
                        <input type="number" name="km_driven" class="form-control" value="{{ old('km_driven', $bike->km_driven) }}" required>
                        @error('km_driven') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Engine CC <span class="text-muted fw-normal" style="font-size: 0.85em;">(Optional)</span></label>
                        <input type="number" name="engine_cc" class="form-control" value="{{ old('engine_cc', $bike->engine_cc ?? '') }}">
                        @error('engine_cc') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Fuel Type <span class="text-danger">*</span></label>
                        <select name="fuel_type" class="form-select" required>
                            <option value="Petrol" {{ old('fuel_type', $bike->fuel_type) == 'Petrol' ? 'selected' : '' }}>Petrol</option>
                            <option value="Electric" {{ old('fuel_type', $bike->fuel_type) == 'Electric' ? 'selected' : '' }}>Electric</option>
                            <option value="CNG" {{ old('fuel_type', $bike->fuel_type) == 'CNG' ? 'selected' : '' }}>CNG</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Condition <span class="text-danger">*</span></label>
                        <select name="condition" class="form-select" required>
                            <option value="Excellent" {{ old('condition', $bike->condition) == 'Excellent' ? 'selected' : '' }}>Excellent</option>
                            <option value="Good" {{ old('condition', $bike->condition) == 'Good' ? 'selected' : '' }}>Good</option>
                            <option value="Fair" {{ old('condition', $bike->condition) == 'Fair' ? 'selected' : '' }}>Fair</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Price (₹) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control" value="{{ old('price', $bike->price) }}" required>
                        @error('price') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="available" {{ old('status', $bike->status) == 'available' ? 'selected' : '' }}>Available</option>
                            <option value="sold" {{ old('status', $bike->status) == 'sold' ? 'selected' : '' }}>Sold</option>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold">Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="3" required>{{ old('description', $bike->description) }}</textarea>
                        @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- Existing Images --}}
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Current Images</label>
                        <div class="d-flex flex-wrap gap-3 mb-2">
                            @forelse($bike->images as $image)
                                <div class="position-relative border rounded p-1">
                                    <img src="{{ $image->image_url }}" alt="Bike Image" style="height: 80px; width: 100px; object-fit: cover;" class="rounded">
                                    
                                    {{-- Delete Button using HTML form attribute --}}
                                    <button type="submit" form="delete-image-{{ $image->id }}" class="btn btn-danger btn-sm p-0 px-1 rounded-circle position-absolute top-0 end-0 m-1" style="font-size: 12px;" onclick="return confirm('Delete this image?');" title="Delete Image">&times;</button>
                                </div>
                            @empty
                                <span class="text-muted">No images uploaded yet.</span>
                            @endforelse
                        </div>
                    </div>

                    {{-- Upload New Images --}}
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Upload New Images (Optional)</label>
                        <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
                        <small class="text-muted">Select multiple images to add them to this bike. Max 2MB each.</small>
                        @error('images.*') <br><small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-12 mt-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $bike->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="is_featured">Mark as Featured Bike (Shows on Home Page)</label>
                        </div>
                    </div>
                </div>

                <hr class="my-4">
                
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.bikes.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update Bike</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Hidden forms for deleting images (outside the main form) --}}
    @foreach($bike->images as $image)
        <form id="delete-image-{{ $image->id }}" action="{{ route('admin.bikes.image.delete', $image->id) }}" method="POST" class="d-none">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
@endsection
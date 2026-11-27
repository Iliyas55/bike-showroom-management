@extends('layouts.admin')

@section('title', 'Manage Brands')
@section('page_title', 'Manage Brands')

@section('content')

    <div class="row g-4">
        {{-- Add Brand Form --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Add New Brand</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.brands.store') }}" method="POST">
                        @csrf
                        
                        {{-- Pre-defined Brands Dropdown --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Select Brand <span class="text-danger">*</span></label>
                            <select id="brandSelect" name="brand_select" class="form-select" required>
                                <option value="">-- Choose a brand --</option>
                                <option value="Honda">Honda</option>
                                <option value="Bajaj">Bajaj</option>
                                <option value="Royal Enfield">Royal Enfield</option>
                                <option value="TVS">TVS</option>
                                <option value="Hero">Hero</option>
                                <option value="Yamaha">Yamaha</option>
                                <option value="Suzuki">Suzuki</option>
                                <option value="KTM">KTM</option>
                                <option value="Ather">Ather</option>
                                <option value="Ola Electric">Ola Electric</option>
                                <option value="custom">+ Add Custom Brand...</option>
                            </select>
                        </div>

                        <div class="mb-3 d-none" id="customBrandDiv">
                            <label class="form-label fw-bold">Custom Brand Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="brandNameInput" class="form-control" placeholder="Type new brand name...">
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-lg"></i> Add Brand</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Brands List --}}
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">All Brands</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover table-bordered mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Brand Name</th>
                                <th>Total Bikes</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($brands as $brand)
                                <tr>
                                    <td class="fw-bold brand-name-cell" data-name="{{ strtolower($brand->name) }}">{{ $brand->name }}</td>
                                    <td><span class="badge bg-secondary">{{ $brand->bikes_count }} Bikes</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#editBrandModal{{ $brand->id }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        
                                        <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this brand?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>

                                {{-- Edit Modal (Standard) --}}
                                <div class="modal fade" id="editBrandModal{{ $brand->id }}" tabindex="-1" aria-labelledby="editBrandLabel{{ $brand->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('admin.brands.update', $brand->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editBrandLabel{{ $brand->id }}">Edit Brand</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="brandName{{ $brand->id }}" class="form-label">Brand Name</label>
                                                        <input type="text" name="name" class="form-control" id="brandName{{ $brand->id }}" value="{{ $brand->name }}" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <tr><td colspan="3" class="text-center py-4 text-muted">No brands found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white d-flex justify-content-center py-2">
                    {{ $brands->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const brandSelect = document.getElementById('brandSelect');
        const customBrandDiv = document.getElementById('customBrandDiv');
        const brandNameInput = document.getElementById('brandNameInput');
        const form = brandSelect.closest('form');

        const existingBrands = Array.from(document.querySelectorAll('.brand-name-cell')).map(el => el.dataset.name);

        brandSelect.addEventListener('change', function() {
            const selectedValue = this.value.toLowerCase();

            if (this.value === 'custom') {
                customBrandDiv.classList.remove('d-none');
                brandNameInput.setAttribute('required', 'required');
                brandNameInput.focus();
            } else {
                customBrandDiv.classList.add('d-none');
                brandNameInput.removeAttribute('required');
                brandNameInput.value = ''; 
                
                // Validation Check
                if (this.value !== '' && existingBrands.includes(selectedValue)) {
                    alert('This brand already exists in the list!');
                    this.value = '';
                }
            }
        });

        form.addEventListener('submit', function(e) {
            const finalValue = brandSelect.value === 'custom' ? brandNameInput.value.toLowerCase() : brandSelect.value.toLowerCase();
            
            if (finalValue !== '' && existingBrands.includes(finalValue)) {
                e.preventDefault(); // Form submit hone se roko
                alert('This brand already exists in the list! Please choose a different name.');
            }
        });
    });
</script>
@endpush
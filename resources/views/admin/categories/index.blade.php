@extends('layouts.admin')

@section('title', 'Manage Categories')
@section('page_title', 'Manage Categories')

@section('content')

    <div class="row g-4">
        {{-- Add Category Form --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Add New Category</h6>
                </div>
                <div class="card-body">
                                        <form action="{{ route('admin.categories.store') }}" method="POST">
                        @csrf
                        
                        <input type="hidden" name="name" id="finalCategoryName" value="{{ old('name') }}">

                        {{-- Pre-defined Categories Dropdown --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Select Category <span class="text-danger">*</span></label>
                            <select id="categorySelect" class="form-select" required>
                                <option value="">-- Choose a category --</option>
                                <option value="Sports">Sports</option>
                                <option value="Commuter">Commuter</option>
                                <option value="Cruiser">Cruiser</option>
                                <option value="Scooter">Scooter</option>
                                <option value="Electric">Electric</option>
                                <option value="Adventure">Adventure</option>
                                <option value="Cafe Racer">Cafe Racer</option>
                                <option value="custom">+ Add Custom Category...</option>
                            </select>
                        </div>

                        <div class="mb-3 d-none" id="customCategoryDiv">
                            <label class="form-label fw-bold">Custom Category Name <span class="text-danger">*</span></label>
                            <input type="text" id="categoryNameInput" class="form-control" placeholder="Type new category name...">
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-lg"></i> Add Category</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">All Categories</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover table-bordered mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Category Name</th>
                                <th>Total Bikes</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                                <tr>
                                    <td class="fw-bold category-name-cell" data-name="{{ strtolower($category->name) }}">{{ $category->name }}</td>
                                    <td><span class="badge bg-secondary">{{ $category->bikes_count }} Bikes</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $category->id }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        
                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this category?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>

                                {{-- Edit Modal (Standard) --}}
                                <div class="modal fade" id="editCategoryModal{{ $category->id }}" tabindex="-1" aria-labelledby="editCategoryLabel{{ $category->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editCategoryLabel{{ $category->id }}">Edit Category</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="categoryName{{ $category->id }}" class="form-label">Category Name</label>
                                                        <input type="text" name="name" class="form-control" id="categoryName{{ $category->id }}" value="{{ $category->name }}" required>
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
                                <tr><td colspan="3" class="text-center py-4 text-muted">No categories found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white d-flex justify-content-center py-2">
                    {{ $categories->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const categorySelect = document.getElementById('categorySelect');
        const customCategoryDiv = document.getElementById('customCategoryDiv');
        const categoryNameInput = document.getElementById('categoryNameInput');
        const finalCategoryName = document.getElementById('finalCategoryName');
        const form = categorySelect.closest('form');

        const existingCategories = Array.from(document.querySelectorAll('.category-name-cell')).map(el => el.dataset.name);

        categorySelect.addEventListener('change', function() {
            const selectedValue = this.value.toLowerCase();

            if (this.value === 'custom') {
                customCategoryDiv.classList.remove('d-none');
                categoryNameInput.setAttribute('required', 'required');
                categoryNameInput.focus();
                finalCategoryName.value = '';
            } else {
                customCategoryDiv.classList.add('d-none');
                categoryNameInput.removeAttribute('required');
                categoryNameInput.value = ''; 
                finalCategoryName.value = this.value; 

                // Validation Check
                if (this.value !== '' && existingCategories.includes(selectedValue)) {
                    alert('This category already exists in the list!');
                    this.value = ''; 
                    finalCategoryName.value = '';
                }
            }
        });

        categoryNameInput.addEventListener('input', function() {
            if(categorySelect.value === 'custom') {
                finalCategoryName.value = this.value;
            }
        });

        // Form Submit validation
        form.addEventListener('submit', function(e) {
            const finalValue = categorySelect.value === 'custom' ? categoryNameInput.value.toLowerCase() : categorySelect.value.toLowerCase();
            
            if (finalValue !== '' && existingCategories.includes(finalValue)) {
                e.preventDefault();
                alert('This category already exists in the list! Please choose a different name.');
            }
        });
    });
</script>
@endpush
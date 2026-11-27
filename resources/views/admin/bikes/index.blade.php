@extends('layouts.admin')

@section('title', 'Manage Bikes')
@section('page_title', 'Manage Bikes')

@section('content')

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h6 class="mb-0 fw-bold">All Bikes</h6>
            <a href="{{ route('admin.bikes.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Add New Bike
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Bike Name</th>
                            <th>Brand</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bikes as $bike)
                            <tr>
                                <td>#{{ $bike->id }}</td>
                                <td>
                                    <img src="{{ $bike->primary_image_url }}" alt="{{ $bike->name }}" 
                                         style="width: 60px; height: 40px; object-fit: cover;" class="rounded border">
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $bike->name }}</div>
                                    <small class="text-muted">{{ $bike->model }} ({{ $bike->year }})</small>
                                </td>
                                <td>{{ $bike->brand->name }}</td>
                                <td>₹{{ number_format($bike->price, 0) }}</td>
                                <td>
                                    @if($bike->status == 'available')
                                        <span class="badge bg-success">Available</span>
                                    @else
                                        <span class="badge bg-danger">Sold</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.bikes.edit', $bike->id) }}" class="btn btn-sm btn-info text-white">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    
                                    <form action="{{ route('admin.bikes.destroy', $bike->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this bike?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No bikes found. Click "Add New Bike" to create one.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white d-flex justify-content-center align-items-center py-2">
            {{ $bikes->links('pagination::bootstrap-5') }}
        </div>
    </div>

@endsection
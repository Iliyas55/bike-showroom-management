@extends('layouts.admin')

@section('title', 'Manage Users')
@section('page_title', 'Manage Users')

@section('content')

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold">Registered Customers</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date Joined</th>
                            <th>Name</th>
                            <th>Contact Info</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $user->created_at->format('d M, Y') }}</td>
                                <td class="fw-bold">{{ $user->name }}</td>
                                <td>
                                    <div class="small"><i class="bi bi-envelope"></i> {{ $user->email }}</div>
                                    <div class="small"><i class="bi bi-telephone"></i> {{ $user->phone ?? 'N/A' }}</div>
                                </td>
                                <td>
                                    @if($user->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Deactivated</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        @if($user->is_active)
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Deactivate this user? They will not be able to login.');">
                                                <i class="bi bi-person-x"></i> Deactivate
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-person-check"></i> Activate
                                            </button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">No customers found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($users->hasPages())
            <div class="card-footer bg-white d-flex justify-content-center py-2">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

@endsection
@extends('layouts.admin')

@section('title', 'Manage Users')
@section('page_title', 'Manage Users')

@section('content')

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold">
                Registered Customers 
                {{-- Active Users Count Badge --}}
                <span class="badge bg-primary rounded-pill ms-2" id="activeUsersBadge">{{ $activeUsersCount }} Active</span>
            </h6>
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
                                <td id="status-{{ $user->id }}">
                                    @if($user->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Deactivated</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST" class="d-inline ajax-toggle-form">
                                        @csrf
                                        @method('PATCH')
                                        @if($user->is_active)
                                            <button type="submit" class="btn btn-sm btn-outline-danger toggle-btn">
                                                <i class="bi bi-person-x"></i> Deactivate
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-outline-success toggle-btn">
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

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('.ajax-toggle-form').on('submit', function(e) {
            e.preventDefault();
            
            var form = $(this);
            var url = form.attr('action');
            var btn = form.find('.toggle-btn');
            var originalBtnHtml = btn.html();
            
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

            $.ajax({
                url: url,
                type: 'POST',
                data: form.serialize(),
                success: function(response) {
                    $.ajax({
                        url: "{{ route('admin.users.active-count') }}",
                        type: 'GET',
                        success: function(data) {
                            $('#activeUsersBadge').text(data.count + ' Active');
                            
                            if (btn.hasClass('btn-outline-danger')) {
                                btn.removeClass('btn-outline-danger').addClass('btn-outline-success').html('<i class="bi bi-person-check"></i> Activate');
                                form.closest('tr').find('td:nth-child(4)').html('<span class="badge bg-danger">Deactivated</span>');
                            } else {
                                btn.removeClass('btn-outline-success').addClass('btn-outline-danger').html('<i class="bi bi-person-x"></i> Deactivate');
                                form.closest('tr').find('td:nth-child(4)').html('<span class="badge bg-success">Active</span>');
                            }
                            btn.prop('disabled', false);
                        }
                    });
                },
                error: function(xhr) {
                    alert('Something went wrong. Please refresh the page.');
                    btn.prop('disabled', false).html(originalBtnHtml);
                }
            });
        });
    });
</script>
@endpush
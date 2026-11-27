@extends('layouts.app')

@section('title', 'My Profile - ' . $setting->showroom_name)

@section('content')
    <div class="container py-4">
        <h2 class="fw-bold mb-4"><i class="bi bi-person-circle text-primary"></i> My Profile</h2>

        <div class="row g-4">
            {{-- Profile Details Form --}}
            <div class="col-md-7">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold">Personal Details</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="update_profile" value="1">

                            <div class="mb-3">
                                <label class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Email Address</label>
                                <input type="email" class="form-control bg-light" value="{{ $user->email }}" readonly disabled>
                                <small class="text-muted">Email cannot be changed for security reasons.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Phone Number</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                                @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Address</label>
                                <textarea name="address" class="form-control" rows="3">{{ old('address', $user->address) }}</textarea>
                                @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update Profile</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Password Change Form --}}
            <div class="col-md-5">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold">Change Password</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="update_password" value="1">

                                                        <div class="mb-3">
                                <label class="form-label fw-bold">Current Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" name="current_password" id="currPass" class="form-control" required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('currPass', 'currPassIcon')">
                                        <i class="bi bi-eye" id="currPassIcon"></i>
                                    </button>
                                </div>
                                @error('current_password') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">New Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" name="new_password" id="newPass" class="form-control" required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('newPass', 'newPassIcon')">
                                        <i class="bi bi-eye" id="newPassIcon"></i>
                                    </button>
                                </div>
                                @error('new_password') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Confirm New Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" name="new_password_confirmation" id="newPassConfirm" class="form-control" required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('newPassConfirm', 'newPassConfirmIcon')">
                                        <i class="bi bi-eye" id="newPassConfirmIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-warning w-100"><i class="bi bi-shield-lock"></i> Update Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
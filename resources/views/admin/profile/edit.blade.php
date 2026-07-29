@extends('admin.layout')
@section('title', 'Edit Profile')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Edit Profile" parent="My Profile" :parent-route="route('admin.profile.index')" />
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-xxl-4 col-xl-5">
            <div class="card custom-card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Profile Photo</h5>
                </div>
                <div class="card-body text-center">
                    <span class="avatar avatar-xxl avatar-rounded mb-3">
                        <img id="image-preview" src="{{ $user->profile_photo }}" alt="Profile">
                    </span>
                    <input type="file" id="image-input" name="image" class="form-control" form="profile-form" accept="image/*">
                    <p class="text-muted fs-12 mt-2 mb-0">Upload JPG/PNG up to 2MB.</p>
                    @error('image')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="col-xxl-8 col-xl-7">
            <div class="card custom-card">
                <div class="card-header justify-content-between align-items-center">
                    <h3 class="card-title">Edit Profile Information</h3>
                </div>
                <div class="card-body">
                    <form id="profile-form" method="POST" enctype="multipart/form-data" action="{{ route('admin.profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row gy-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mobile <span class="text-danger">*</span></label>
                                <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile', $user->mobile) }}" required>
                                @error('mobile')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Role</label>
                                <input type="text" class="form-control" value="{{ $user->roles->first()->name ?? 'N/A' }}" disabled>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="2">{{ old('address', $user->address) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">State</label>
                                <select name="state_id" id="state" class="form-control select2 @error('state_id') is-invalid @enderror">
                                    <option value="">Select State</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->id }}" {{ old('state_id', $user->state_id ?? 28) == $state->id ? 'selected' : '' }}>
                                            {{ $state->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('state_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">District</label>
                                <select name="district_id" id="district" data-selected="{{ old('district_id', $user->district_id) }}" class="form-control select2 @error('district_id') is-invalid @enderror">
                                    <option value="">Select District</option>
                                </select>
                                @error('district_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">City</label>
                                <select name="city_id" id="city" data-selected="{{ old('city_id', $user->city_id) }}" class="form-control select2 @error('city_id') is-invalid @enderror">
                                    <option value="">Select City</option>
                                </select>
                                @error('city_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pincode</label>
                                <select name="pincode_id" id="pincode" data-selected="{{ old('pincode_id', $user->pincode_id) }}" class="form-control select2 @error('pincode_id') is-invalid @enderror">
                                    <option value="">Select Pincode</option>
                                </select>
                                @error('pincode_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <a href="{{ route('admin.profile.index') }}" class="btn btn-secondary btn-wave">Cancel</a>
                            <button type="submit" class="btn btn-primary btn-wave">
                                <i class="ri-save-line me-1"></i> Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card custom-card">
                <div class="card-header justify-content-between align-items-center">
                    <h3 class="card-title">Change Password</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.profile.password') }}">
                        @csrf
                        @method('PUT')

                        <div class="row gy-3">
                            <div class="col-md-4">
                                <label class="form-label">Current Password <span class="text-danger">*</span></label>
                                <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">New Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-warning btn-wave">
                                <i class="ri-key-line me-1"></i> Change Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        $('#image-input').on('change', function (event) {
            const file = event.target.files && event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#image-preview').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        });

        getDistricts();
    });
</script>
@endsection

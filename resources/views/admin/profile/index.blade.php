@extends('admin.layout')
@section('title', 'My Profile')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Profile" />
@endsection

@php
    $roleName = $user->roles->first()->name ?? ($user->user_type ?? 'N/A');
    $locationParts = array_filter([
        $user->city->name ?? null,
        $user->district->name ?? null,
        $user->state->name ?? null,
    ]);
    $location = $locationParts ? implode(', ', $locationParts) : null;
    $editActive = $errors->any() || session('success') || request()->boolean('edit');
@endphp

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-xxl-12">
            <div class="card custom-card profile-card overflow-hidden bg-transparent shadow-none">
                <div class="profile-background">
                    {{-- Template uses a faint background image; CSS :before provides the primary wash --}}
                </div>
                <div class="main-profile-cover">
                    <div class="p-xl-5 pb-xl-0 p-4 position-relative">
                        <div>
                            <div class="d-flex gap-3 align-items-center flex-wrap mb-4">
                                <div class="main-avatar">
                                    <img src="{{ $user->profile_photo }}" alt="{{ $user->name }}" class="img-fluid rounded-circle p-1 shadow-sm bg-light">
                                </div>
                                <div>
                                    <h4 class="fw-semibold mb-1">{{ $user->name }}</h4>
                                    <p class="mb-3 fs-15">
                                        <i class="ri-briefcase-fill lh-1 align-middle me-2 d-inline-block"></i>{{ $roleName }}
                                    </p>
                                    <div class="d-flex gap-3 align-items-center flex-wrap">
                                        @if($location)
                                            <p class="mb-0 fs-14 op-8">
                                                <i class="ri-map-pin-line lh-1 align-middle me-2 d-inline-block"></i>{{ $location }}
                                            </p>
                                            <span class="op-3">|</span>
                                        @endif
                                        <p class="mb-0 fs-14 op-8">
                                            <i class="ri-mail-line lh-1 align-middle me-2 d-inline-block"></i>{{ $user->email }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <ul class="nav nav-pills nav-style-1 pt-2 mb-3 profile-nav gap-2" id="myTab" role="tablist">
                                    <li class="nav-item me-sm-3" role="presentation">
                                        <button class="nav-link w-100 text-start {{ $editActive ? '' : 'active' }}" id="posts-tab" data-bs-toggle="tab" data-bs-target="#posts-tab-pane" type="button" role="tab" aria-controls="posts-tab-pane" aria-selected="{{ $editActive ? 'false' : 'true' }}">About</button>
                                    </li>
                                    <li class="nav-item me-sm-3" role="presentation">
                                        <button class="nav-link w-100 text-start {{ $editActive ? 'active' : '' }}" id="edit-profile-tab" data-bs-toggle="tab" data-bs-target="#edit-profile-tab-pane" type="button" role="tab" aria-controls="edit-profile-tab-pane" aria-selected="{{ $editActive ? 'true' : 'false' }}">Edit Profile</button>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0 position-relative mx-3 main-card-body mt-4 custom-profile">
                    <div class="profile-content">
                        <div class="tab-content" id="profile-tabs">
                            {{-- About --}}
                            <div class="tab-pane fade p-0 border-0 {{ $editActive ? '' : 'active show' }}" id="posts-tab-pane" role="tabpanel" aria-labelledby="posts-tab" tabindex="0">
                                <div class="row">
                                    <div class="col-xl-3">
                                        <div class="card custom-card overflow-hidden">
                                            <div class="card-header">
                                                <div class="card-title">Complete Your Profile</div>
                                            </div>
                                            <div class="card-body">
                                                <div class="progress progress-sm progress-custom mt-3 mb-2 p-2 profile-progress progress-animate" role="progressbar" aria-valuenow="{{ $profileCompletion }}" aria-valuemin="0" aria-valuemax="100">
                                                    <div class="progress-bar" style="width: {{ $profileCompletion }}%">
                                                        <div class="progress-bar-value">{{ $profileCompletion }}%</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card custom-card">
                                            <div class="card-header pb-0">
                                                <div class="card-title">Personal Info</div>
                                            </div>
                                            <div class="card-body">
                                                <div class="text-muted">
                                                    <div class="mb-2 d-flex align-items-center gap-1 flex-wrap">
                                                        <span class="avatar avatar-sm avatar-rounded text-default">
                                                            <i class="ri-mail-line text-primary align-middle fs-15"></i>
                                                        </span>
                                                        <span class="fw-medium text-default">Email :</span>
                                                        {{ $user->email ?: '—' }}
                                                    </div>
                                                    <div class="mb-2 d-flex align-items-center gap-1 flex-wrap">
                                                        <span class="avatar avatar-sm avatar-rounded text-default">
                                                            <i class="ri-phone-line text-secondary align-middle fs-15"></i>
                                                        </span>
                                                        <span class="fw-medium text-default">Phone :</span>
                                                        {{ $user->mobile ?: '—' }}
                                                    </div>
                                                    @if($user->gender)
                                                        <div class="mb-2 d-flex align-items-center gap-1 flex-wrap">
                                                            <span class="avatar avatar-sm avatar-rounded text-default">
                                                                <i class="ri-user-line text-info align-middle fs-15"></i>
                                                            </span>
                                                            <span class="fw-medium text-default">Gender :</span>
                                                            {{ $user->gender }}
                                                        </div>
                                                    @endif
                                                    @if($user->dob)
                                                        <div class="mb-2 d-flex align-items-center gap-1 flex-wrap">
                                                            <span class="avatar avatar-sm avatar-rounded text-default">
                                                                <i class="ri-cake-2-line text-success align-middle fs-15"></i>
                                                            </span>
                                                            <span class="fw-medium text-default">DOB :</span>
                                                            {{ \Illuminate\Support\Carbon::parse($user->dob)->format('d M, Y') }}
                                                        </div>
                                                    @endif
                                                    <div class="mb-0 d-flex align-items-center gap-1 flex-wrap">
                                                        <span class="avatar avatar-sm avatar-rounded text-default">
                                                            <i class="ri-building-line text-warning align-middle fs-15"></i>
                                                        </span>
                                                        <span class="fw-medium text-default">Location :</span>
                                                        {{ $location ?: '—' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        @if($user->roles->isNotEmpty())
                                            <div class="card custom-card">
                                                <div class="card-header pb-0">
                                                    <div class="card-title">Roles</div>
                                                </div>
                                                <div class="card-body">
                                                    <div>
                                                        @foreach($user->roles as $role)
                                                            <span class="badge bg-light text-default m-1 border">{{ $role->name }}</span>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-xl-9">
                                        <div class="card custom-card border">
                                            <div class="card-body p-0">
                                                <ul class="list-group list-group-flush rounded">
                                                    <li class="list-group-item p-4">
                                                        <span class="fw-medium fs-15 d-block mb-3">About Me :</span>
                                                        <p class="mb-2">
                                                            {{ $user->name }} is registered as <strong>{{ $roleName }}</strong>
                                                            @if($location)
                                                                based in {{ $location }}
                                                            @endif
                                                            with Adithya Security Services.
                                                        </p>
                                                        @if($user->address)
                                                            <p class="mb-0">{{ $user->address }}</p>
                                                        @endif

                                                        <div class="d-flex flex-wrap">
                                                            <div class="d-flex gap-2 mt-3 me-5">
                                                                <span class="avatar avatar-md bg-light text-primary">
                                                                    <i class="ri-briefcase-line fs-18"></i>
                                                                </span>
                                                                <span>
                                                                    <p class="mb-0 fw-semibold">Designation :</p>
                                                                    <span class="fs-12 text-muted">{{ $roleName }}</span>
                                                                </span>
                                                            </div>
                                                            <div class="d-flex gap-2 mt-3 me-5">
                                                                <span class="avatar avatar-md bg-light text-secondary">
                                                                    <i class="ri-calendar-check-line fs-18"></i>
                                                                </span>
                                                                <span>
                                                                    <p class="mb-0 fw-semibold">Joined :</p>
                                                                    <span class="fs-12 text-muted">{{ optional($user->created_at)->format('d M, Y') ?? '—' }}</span>
                                                                </span>
                                                            </div>
                                                            @if($user->user_name)
                                                                <div class="d-flex gap-2 mt-3">
                                                                    <span class="avatar avatar-md bg-light text-info">
                                                                        <i class="ri-at-line fs-18"></i>
                                                                    </span>
                                                                    <span>
                                                                        <p class="mb-0 fw-semibold">Username :</p>
                                                                        <span class="fs-12 text-muted">{{ $user->user_name }}</span>
                                                                    </span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="card custom-card border">
                                            <div class="card-header">
                                                <div class="card-title">Account Details</div>
                                            </div>
                                            <div class="card-body">
                                                <div class="row gy-3">
                                                    <div class="col-sm-4 fw-medium text-muted">Full Name</div>
                                                    <div class="col-sm-8">{{ $user->name }}</div>

                                                    <div class="col-sm-4 fw-medium text-muted">Email</div>
                                                    <div class="col-sm-8">{{ $user->email }}</div>

                                                    <div class="col-sm-4 fw-medium text-muted">Mobile</div>
                                                    <div class="col-sm-8">{{ $user->mobile ?: '—' }}</div>

                                                    <div class="col-sm-4 fw-medium text-muted">Role</div>
                                                    <div class="col-sm-8">{{ $roleName }}</div>

                                                    @if($user->address)
                                                        <div class="col-sm-4 fw-medium text-muted">Address</div>
                                                        <div class="col-sm-8">{{ $user->address }}</div>
                                                    @endif

                                                    @if($location)
                                                        <div class="col-sm-4 fw-medium text-muted">Location</div>
                                                        <div class="col-sm-8">{{ $location }}</div>
                                                    @endif

                                                    @if($user->pincode)
                                                        <div class="col-sm-4 fw-medium text-muted">Pincode</div>
                                                        <div class="col-sm-8">{{ $user->pincode->code }}</div>
                                                    @endif

                                                    <div class="col-sm-4 fw-medium text-muted">Joined</div>
                                                    <div class="col-sm-8">{{ optional($user->created_at)->format('d M, Y') ?? '—' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Edit Profile --}}
                            <div class="tab-pane fade p-0 border-0 {{ $editActive ? 'active show' : '' }}" id="edit-profile-tab-pane" role="tabpanel" aria-labelledby="edit-profile-tab" tabindex="0">
                                <form id="profile-form" method="POST" enctype="multipart/form-data" action="{{ route('admin.profile.update') }}">
                                    @csrf
                                    @method('PUT')

                                    <ul class="list-group list-group-flush border rounded-3 mb-3">
                                        <li class="list-group-item p-3">
                                            <span class="fw-medium fs-15 d-block mb-3">Personal Info :</span>
                                            <div class="row gy-3 align-items-center">
                                                <div class="col-xl-3">
                                                    <div class="lh-1"><span class="fw-medium">Profile Photo :</span></div>
                                                </div>
                                                <div class="col-xl-9">
                                                    <div class="d-flex align-items-center gap-3 flex-wrap">
                                                        <span class="avatar avatar-xl avatar-rounded">
                                                            <img id="image-preview" src="{{ $user->profile_photo }}" alt="Profile">
                                                        </span>
                                                        <input type="file" id="image-input" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*" style="max-width: 20rem;">
                                                    </div>
                                                    @error('image')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-xl-3">
                                                    <div class="lh-1"><span class="fw-medium">Full Name :</span></div>
                                                </div>
                                                <div class="col-xl-9">
                                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                                    @error('name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-xl-3">
                                                    <div class="lh-1"><span class="fw-medium">Email :</span></div>
                                                </div>
                                                <div class="col-xl-9">
                                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                                    @error('email')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-xl-3">
                                                    <div class="lh-1"><span class="fw-medium">Mobile :</span></div>
                                                </div>
                                                <div class="col-xl-9">
                                                    <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile', $user->mobile) }}" required>
                                                    @error('mobile')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-xl-3">
                                                    <div class="lh-1"><span class="fw-medium">Designation :</span></div>
                                                </div>
                                                <div class="col-xl-9">
                                                    <input type="text" class="form-control" value="{{ $roleName }}" disabled>
                                                </div>
                                            </div>
                                        </li>

                                        <li class="list-group-item p-3">
                                            <span class="fw-medium fs-15 d-block mb-3">Location Info :</span>
                                            <div class="row gy-3 align-items-center">
                                                <div class="col-xl-3">
                                                    <div class="lh-1"><span class="fw-medium">Address :</span></div>
                                                </div>
                                                <div class="col-xl-9">
                                                    <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="2">{{ old('address', $user->address) }}</textarea>
                                                    @error('address')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-xl-3">
                                                    <div class="lh-1"><span class="fw-medium">State :</span></div>
                                                </div>
                                                <div class="col-xl-9">
                                                    <select name="state_id" id="state" class="form-control select2 @error('state_id') is-invalid @enderror">
                                                        <option value="">Select State</option>
                                                        @foreach ($states as $state)
                                                            <option value="{{ $state->id }}" {{ (string) old('state_id', $user->state_id) === (string) $state->id ? 'selected' : '' }}>
                                                                {{ $state->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('state_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-xl-3">
                                                    <div class="lh-1"><span class="fw-medium">District :</span></div>
                                                </div>
                                                <div class="col-xl-9">
                                                    <select name="district_id" id="district" data-selected="{{ old('district_id', $user->district_id) }}" class="form-control select2 @error('district_id') is-invalid @enderror">
                                                        <option value="">Select District</option>
                                                    </select>
                                                    @error('district_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-xl-3">
                                                    <div class="lh-1"><span class="fw-medium">City :</span></div>
                                                </div>
                                                <div class="col-xl-9">
                                                    <select name="city_id" id="city" data-selected="{{ old('city_id', $user->city_id) }}" class="form-control select2 @error('city_id') is-invalid @enderror">
                                                        <option value="">Select City</option>
                                                    </select>
                                                    @error('city_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-xl-3">
                                                    <div class="lh-1"><span class="fw-medium">Pincode :</span></div>
                                                </div>
                                                <div class="col-xl-9">
                                                    <select name="pincode_id" id="pincode" data-selected="{{ old('pincode_id', $user->pincode_id) }}" class="form-control select2 @error('pincode_id') is-invalid @enderror">
                                                        <option value="">Select Pincode</option>
                                                    </select>
                                                    @error('pincode_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </li>
                                    </ul>

                                    <div class="text-end mb-4">
                                        <button type="submit" class="btn btn-primary btn-wave">
                                            <i class="ri-save-line me-1"></i> Update Profile
                                        </button>
                                    </div>
                                </form>

                                <div class="card custom-card">
                                    <div class="card-header">
                                        <div class="card-title">Change Password</div>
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

        if (typeof getDistricts === 'function') {
            getDistricts();
        }
    });
</script>
@endsection

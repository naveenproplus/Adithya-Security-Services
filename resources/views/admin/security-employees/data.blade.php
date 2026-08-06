@extends('admin.layout')
@section('title', $item ? 'Edit Employee' : 'Add Security Employee')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="{{ $item ? 'Edit Employee' : 'Add Security Employee' }}" :links="[['label' => 'Security Employees', 'url' => route('admin.security-employees.index')]]" />
@endsection

@section('content')
<div class="container-fluid">
<div class="card custom-card">
    <div class="card-header">
        <h3 class="card-title">{{ $item ? 'Edit Security Employee' : 'Add Security Employee' }}</h3>
    </div>
    <div class="card-body">
        <form action="{{ $item ? route('admin.security-employees.update', $item->id) : route('admin.security-employees.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @if($item) @method('PUT') @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="row">
                <div class="col-12 mb-3">
                    <h6 class="border-bottom pb-2">Personal Details</h6>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $item?->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Mobile</label>
                    <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror"
                           value="{{ old('mobile', $item?->mobile) }}">
                    @error('mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2">{{ old('address', $item?->address) }}</textarea>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">ID Proof Type</label>
                    <select name="id_proof_type" class="form-control">
                        <option value="">-- Select --</option>
                        @foreach(['Aadhaar', 'PAN Card', 'Voter ID', 'Driving License', 'Passport'] as $type)
                            <option value="{{ $type }}" {{ old('id_proof_type', $item?->id_proof_type) === $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">ID Proof File</label>
                    <input type="file" name="id_proof_file" class="form-control" accept=".jpeg,.jpg,.png,.pdf">
                    @if($item?->id_proof_file)
                        <small class="text-muted">Current: <a href="{{ Storage::url($item->id_proof_file) }}" target="_blank">View</a></small>
                    @endif
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Photo</label>
                    <input type="file" name="photo" class="form-control" accept=".jpeg,.jpg,.png">
                    @if($item?->photo)
                        <small class="text-muted">Current: <a href="{{ Storage::url($item->photo) }}" target="_blank">View</a></small>
                    @endif
                </div>

                <div class="col-12 mb-3 mt-2">
                    <h6 class="border-bottom pb-2">Work & Salary Details</h6>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Assigned Agent <span class="text-danger">*</span></label>
                    <select name="agent_id" class="form-control select2 @error('agent_id') is-invalid @enderror" required>
                        <option value="">-- Select Agent --</option>
                        @foreach($agents as $agent)
                            <option value="{{ $agent->id }}" {{ old('agent_id', $item?->agent_id) == $agent->id ? 'selected' : '' }}>
                                {{ $agent->name }} ({{ $agent->mobile }})
                            </option>
                        @endforeach
                    </select>
                    @error('agent_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if($item)
                        <small class="text-muted">Changing the agent will close the current assignment and create a new one from today.</small>
                    @endif
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Work Location <span class="text-danger">*</span></label>
                    <input type="text" name="work_location" class="form-control @error('work_location') is-invalid @enderror"
                           value="{{ old('work_location', $item?->work_location) }}" required placeholder="e.g. ABC Pvt Ltd, Coimbatore">
                    @error('work_location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Daily Salary (₹) <span class="text-danger">*</span></label>
                    <input type="number" name="daily_salary" step="0.01" min="0"
                           class="form-control @error('daily_salary') is-invalid @enderror"
                           value="{{ old('daily_salary', $item?->daily_salary) }}" required>
                    @error('daily_salary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if($item)
                        <small class="text-muted">Changes apply from today forward — not retroactive.</small>
                    @endif
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Extra Hour Rate (₹/hr) <span class="text-danger">*</span></label>
                    <input type="number" name="extra_hour_rate" step="0.01" min="0"
                           class="form-control @error('extra_hour_rate') is-invalid @enderror"
                           value="{{ old('extra_hour_rate', $item?->extra_hour_rate) }}" required>
                    @error('extra_hour_rate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="is_active" class="form-control" required>
                        <option value="1" {{ old('is_active', $item?->is_active ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active', $item?->is_active ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="text-end mt-2">
                <a href="{{ route('admin.security-employees.index') }}" class="btn btn-light me-2">Cancel</a>
                <button type="submit" class="btn btn-primary btn-wave">
                    <i class="ri-save-line me-1"></i> {{ $item ? 'Update Employee' : 'Create Employee' }}
                </button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection

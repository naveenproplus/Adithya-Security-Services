@extends('admin.layout')
@section('title', $item ? 'Edit Company' : 'Add Company')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="{{ $item ? 'Edit Company' : 'Add Company' }}" :links="[['label' => 'Companies', 'url' => route('admin.companies.index')]]" />
@endsection

@section('content')
<div class="container-fluid">
<div class="card custom-card">
    <div class="card-header">
        <h3 class="card-title">{{ $item ? 'Edit Company' : 'Add Company' }}</h3>
    </div>
    <div class="card-body">
        <form action="{{ $item ? route('admin.companies.update', $item->id) : route('admin.companies.store') }}" method="POST">
            @csrf
            @if($item) @method('PUT') @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Company Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $item?->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Mobile</label>
                    <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror"
                           value="{{ old('mobile', $item?->mobile) }}">
                    @error('mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $item?->email) }}">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="is_active" class="form-control @error('is_active') is-invalid @enderror" required>
                        <option value="1" {{ old('is_active', $item?->is_active ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active', $item?->is_active ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3">{{ old('address', $item?->address) }}</textarea>
                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="text-end mt-2">
                <a href="{{ route('admin.companies.index') }}" class="btn btn-light me-2">Cancel</a>
                <button type="submit" class="btn btn-primary btn-wave">
                    <i class="ri-save-line me-1"></i> {{ $item ? 'Update' : 'Save' }}
                </button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection

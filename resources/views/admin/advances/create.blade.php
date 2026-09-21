@extends('admin.layout')
@section('title', 'Add Advance')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Add Advance" :links="[['label' => 'Advances', 'url' => route('admin.advances.index')]]" />
@endsection

@section('content')
<div class="container-fluid">
<div class="card custom-card">
    <div class="card-header"><h3 class="card-title">Add Advance</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.advances.store') }}" method="POST">
            @csrf
            @if($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Employee <span class="text-danger">*</span></label>
                    <select name="employee_id" class="form-control select2" required>
                        <option value="">-- Select Employee --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ old('employee_id', $preEmployee?->id) == $emp->id ? 'selected' : '' }}>{{ $emp->name }} — {{ $emp->company?->name ?? '—' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Amount (₹) <span class="text-danger">*</span></label>
                    <input type="number" name="amount" step="0.01" min="0.01" class="form-control" value="{{ old('amount') }}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" name="date" class="form-control" value="{{ old('date', now()->toDateString()) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Salary Period <span class="text-danger">*</span></label>
                    <select name="salary_period" class="form-control" required>
                        @foreach($recentPeriods as $p)
                            <option value="{{ $p['key'] }}">{{ $p['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Notes</label>
                    <input type="text" name="notes" class="form-control" value="{{ old('notes') }}" placeholder="Optional note">
                </div>
            </div>
            <div class="text-end mt-2">
                <a href="{{ route('admin.advances.index') }}" class="btn btn-light me-2">Cancel</a>
                <button type="submit" class="btn btn-primary btn-wave"><i class="ri-save-line me-1"></i> Save Advance</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection

@extends('admin.layout')
@section('title', 'Edit Advance')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Edit Advance" :links="[['label' => 'Advances', 'url' => route('admin.advances.index')]]" />
@endsection

@section('content')
<div class="container-fluid">
<div class="card custom-card">
    <div class="card-header"><h3 class="card-title">Edit Advance</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.advances.update', $advance->id) }}" method="POST">
            @csrf @method('PUT')
            @if($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Employee</label>
                    <select name="employee_id" class="form-control select2" required>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ $advance->employee_id == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Amount (₹)</label>
                    <input type="number" name="amount" step="0.01" class="form-control" value="{{ $advance->amount }}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" value="{{ $advance->date->toDateString() }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Salary Period</label>
                    <select name="salary_period" class="form-control" required>
                        @foreach($recentPeriods as $p)
                            <option value="{{ $p['key'] }}" {{ $advance->salary_period === $p['key'] ? 'selected' : '' }}>{{ $p['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Notes</label>
                    <input type="text" name="notes" class="form-control" value="{{ $advance->notes }}">
                </div>
            </div>
            <div class="text-end">
                <a href="{{ route('admin.advances.index') }}" class="btn btn-light me-2">Cancel</a>
                <button type="submit" class="btn btn-primary btn-wave"><i class="ri-save-line me-1"></i> Update</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection

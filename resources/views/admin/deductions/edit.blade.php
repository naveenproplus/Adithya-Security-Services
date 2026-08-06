@extends('admin.layout')
@section('title', 'Edit Deduction')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Edit Deduction" :links="[['label' => 'Deductions', 'url' => route('admin.deductions.index')]]" />
@endsection

@section('content')
<div class="container-fluid">
<div class="card custom-card">
    <div class="card-header"><h3 class="card-title">Edit Deduction</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.deductions.update', $deduction->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Employee</label>
                    <select name="employee_id" class="form-control select2" required>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ $deduction->employee_id == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Amount (₹)</label>
                    <input type="number" name="amount" step="0.01" class="form-control" value="{{ $deduction->amount }}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Salary Period</label>
                    <select name="salary_period" class="form-control" required>
                        @foreach($recentPeriods as $p)
                            <option value="{{ $p['key'] }}" {{ $deduction->salary_period === $p['key'] ? 'selected' : '' }}>{{ $p['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Reason</label>
                    <input type="text" name="reason" class="form-control" value="{{ $deduction->reason }}" required>
                </div>
            </div>
            <div class="text-end">
                <a href="{{ route('admin.deductions.index') }}" class="btn btn-light me-2">Cancel</a>
                <button type="submit" class="btn btn-primary btn-wave"><i class="ri-save-line me-1"></i> Update</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection

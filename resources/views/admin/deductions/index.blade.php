@extends('admin.layout')
@section('title', 'Deductions')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Deductions" />
@endsection

@section('content')
<div class="container-fluid">
<div class="card custom-card">
    <div class="card-header justify-content-between align-items-center">
        <h3 class="card-title">Salary Deductions</h3>
        @can('Create Deductions')
        <a href="{{ route('admin.deductions.create') }}" class="btn btn-primary btn-wave">
            <i class="ri-add-line me-1"></i> Add Deduction
        </a>
        @endcan
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="list_table" class="table table-bordered w-100">
                <thead>
                    <tr>
                        <th class="text-center">S.No</th>
                        <th>Employee</th>
                        <th>Period</th>
                        <th>Reason</th>
                        <th class="text-end">Amount</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    window.initAdminDataTable('#list_table', {
        @can('Export Deductions') buttons: ['copy', 'csv', 'excel', 'pdf', 'print'], @endcan
        ajax: { url: '{{ route("admin.deductions.index") }}', type: 'GET' },
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center'},
            {data: 'employee_name'},
            {data: 'salary_period'},
            {data: 'reason'},
            {data: 'formatted_amount', className: 'text-end'},
            {data: 'actions', orderable: false, className: 'text-center'},
        ],
    });
});
</script>
@endpush

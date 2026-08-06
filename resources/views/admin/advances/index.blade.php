@extends('admin.layout')
@section('title', 'Advances')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Advances" />
@endsection

@section('content')
<div class="container-fluid">
<div class="card custom-card">
    <div class="card-header justify-content-between align-items-center">
        <h3 class="card-title">Advances</h3>
        @can('Create Advances')
        <a href="{{ route('admin.advances.create') }}" class="btn btn-primary btn-wave">
            <i class="ri-add-line me-1"></i> Add Advance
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
                        <th>Date</th>
                        <th>Period</th>
                        <th class="text-end">Amount</th>
                        <th>Recorded By</th>
                        <th>Notes</th>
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
        @can('Export Advances') buttons: ['copy', 'csv', 'excel', 'pdf', 'print'], @endcan
        ajax: { url: '{{ route("admin.advances.index") }}', type: 'GET' },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center'},
            {data: 'employee_name'},
            {data: 'date'},
            {data: 'salary_period'},
            {data: 'formatted_amount', className: 'text-end'},
            {data: 'recorded_by_name'},
            {data: 'notes'},
            {data: 'actions', orderable: false, className: 'text-center'},
        ],
    });
});
</script>
@endpush

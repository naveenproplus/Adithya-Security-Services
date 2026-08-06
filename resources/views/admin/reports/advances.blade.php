@extends('admin.layout')
@section('title', 'Advances Report')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Advances Report" :links="[['label' => 'Reports', 'url' => route('admin.reports.index')]]" />
@endsection

@section('content')
<div class="container-fluid">
<div class="card custom-card">
    <div class="card-header"><h3 class="card-title">Advances Report</h3></div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-3"><label class="form-label">From Date</label><input type="date" id="date_from" class="form-control" value="{{ now()->startOfMonth()->toDateString() }}"></div>
            <div class="col-md-3"><label class="form-label">To Date</label><input type="date" id="date_to" class="form-control" value="{{ now()->toDateString() }}"></div>
            <div class="col-md-2 d-flex align-items-end"><button onclick="advTable.ajax.reload()" class="btn btn-primary btn-wave w-100"><i class="ri-filter-line"></i></button></div>
        </div>
        <div class="table-responsive">
            <table id="adv_table" class="table table-bordered w-100">
                <thead><tr><th>S.No</th><th>Employee</th><th>Date</th><th>Period</th><th class="text-end">Amount</th><th>Notes</th></tr></thead>
            </table>
        </div>
    </div>
</div>
</div>
@endsection

@push('scripts')
<script>
let advTable;
$(function () {
    advTable = window.initAdminDataTable('#adv_table', {
        @can('Export Reports') buttons: ['copy', 'csv', 'excel', 'pdf', 'print'], @endcan
        ajax: {
            url: '{{ route("admin.reports.advances") }}',
            type: 'GET',
            data: d => Object.assign(d, { date_from: $('#date_from').val(), date_to: $('#date_to').val() })
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'employee_name'},
            {data: 'date'},
            {data: 'salary_period'},
            {data: 'formatted_amount', className: 'text-end'},
            {data: 'notes'},
        ],
    });
});
</script>
@endpush

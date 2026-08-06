@extends('admin.layout')
@section('title', 'Attendance Report')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Attendance Report" :links="[['label' => 'Reports', 'url' => route('admin.reports.index')]]" />
@endsection

@section('content')
<div class="container-fluid">
<div class="card custom-card">
    <div class="card-header"><h3 class="card-title">Attendance Report</h3></div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-2"><label class="form-label">From Date</label><input type="date" id="date_from" class="form-control" value="{{ now()->startOfMonth()->toDateString() }}"></div>
            <div class="col-md-2"><label class="form-label">To Date</label><input type="date" id="date_to" class="form-control" value="{{ now()->toDateString() }}"></div>
            <div class="col-md-3">
                <label class="form-label">Agent</label>
                <select id="filter_agent_id" class="form-control select2">
                    <option value="">All Agents</option>
                    @foreach($agents as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><label class="form-label">Status</label><select id="filter_status" class="form-control"><option value="">All</option><option value="present">Present</option><option value="absent">Absent</option></select></div>
            <div class="col-md-2"><label class="form-label">Shift</label><select id="filter_shift" class="form-control"><option value="">All</option><option value="day">Day</option><option value="night">Night</option><option value="both">Both</option></select></div>
            <div class="col-md-1 d-flex align-items-end"><button onclick="reportTable.ajax.reload()" class="btn btn-primary btn-wave w-100"><i class="ri-filter-line"></i></button></div>
        </div>
        <div class="table-responsive">
            <table id="report_table" class="table table-bordered w-100">
                <thead><tr><th>S.No</th><th>Date</th><th>Employee</th><th>Work Location</th><th>Agent</th><th>Status</th><th>Shift</th></tr></thead>
            </table>
        </div>
    </div>
</div>
</div>
@endsection

@push('scripts')
<script>
let reportTable;
$(function () {
    reportTable = window.initAdminDataTable('#report_table', {
        @can('Export Reports') buttons: ['copy', 'csv', 'excel', 'pdf', 'print'], @endcan
        ajax: {
            url: '{{ route("admin.reports.attendance") }}',
            type: 'GET',
            data: d => Object.assign(d, {
                date_from: $('#date_from').val(),
                date_to: $('#date_to').val(),
                agent_id: $('#filter_agent_id').val(),
                status: $('#filter_status').val(),
                shift: $('#filter_shift').val(),
            })
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'date'},
            {data: 'employee_name'},
            {data: 'work_location'},
            {data: 'agent_name'},
            {data: 'status_badge'},
            {data: 'shift_label'},
        ],
    });
});
</script>
@endpush

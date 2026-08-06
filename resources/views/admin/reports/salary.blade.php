@extends('admin.layout')
@section('title', 'Salary Report')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Salary Report" :links="[['label' => 'Reports', 'url' => route('admin.reports.index')]]" />
@endsection

@section('content')
<div class="container-fluid">
<div class="card custom-card">
    <div class="card-header"><h3 class="card-title">Monthly Salary Summary Report</h3></div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Period</label>
                <select id="filter_period" class="form-control">
                    @foreach($recentPeriods as $p)<option value="{{ $p['key'] }}">{{ $p['label'] }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button onclick="salaryTable.ajax.reload()" class="btn btn-primary btn-wave w-100"><i class="ri-filter-line"></i> Filter</button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="salary_table" class="table table-bordered w-100">
                <thead>
                    <tr>
                        <th>S.No</th><th>Employee</th><th>Agent</th>
                        <th class="text-center">Present</th><th class="text-center">Absent</th><th class="text-center">Extra Hrs</th>
                        <th class="text-end">Gross</th><th class="text-end">Advances</th><th class="text-end">Deductions</th><th class="text-end">Net Payable</th>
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
let salaryTable;
$(function () {
    salaryTable = window.initAdminDataTable('#salary_table', {
        @can('Export Reports') buttons: ['copy', 'csv', 'excel', 'pdf', 'print'], @endcan
        ajax: {
            url: '{{ route("admin.reports.salary") }}',
            type: 'GET',
            data: d => Object.assign(d, { period: $('#filter_period').val() })
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'employee_name'},
            {data: 'agent_name'},
            {data: 'present_days', className: 'text-center'},
            {data: 'absent_days', className: 'text-center'},
            {data: 'total_extra_hours', className: 'text-center'},
            {data: 'gross_formatted', className: 'text-end'},
            {data: 'total_advances', className: 'text-end'},
            {data: 'total_deductions', className: 'text-end'},
            {data: 'net_formatted', className: 'text-end'},
        ],
    });
});
</script>
@endpush

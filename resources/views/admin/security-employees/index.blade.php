@extends('admin.layout')
@section('title', 'Security Employees')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Security Employees" />
@endsection

@section('content')
<div class="container-fluid">
<div class="card custom-card">
    <div class="card-header justify-content-between align-items-center">
        <h3 class="card-title">Security Employees</h3>
        @can('Create Security Employees')
        <a href="{{ route('admin.security-employees.create') }}" class="btn btn-primary btn-wave">
            <i class="ri-add-line me-1"></i> Add Employee
        </a>
        @endcan
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="list_table" class="table table-bordered w-100">
                <thead>
                    <tr>
                        <th class="text-center">S.No</th>
                        <th>Name</th>
                        <th>Mobile</th>
                        <th>Work Location</th>
                        <th>Agent</th>
                        <th class="text-center">Daily Salary</th>
                        <th class="text-center">Status</th>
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
    @can('View Security Employees')
        $(function () {
            const datatableOptions = {
                @can('Export Security Employees')
                    buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
                @endcan
                ajax: {
                    url: '{{ route("admin.security-employees.index") }}',
                    type: 'GET'
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center'},
                    {data: 'name'},
                    {data: 'mobile'},
                    {data: 'work_location'},
                    {data: 'agent_name'},
                    {data: 'formatted_salary', className: 'text-center'},
                    {data: 'status', className: 'text-center'},
                    {data: 'actions', orderable: false, className: 'text-center'},
                ],
            };
            window.initAdminDataTable('#list_table', datatableOptions);
        });
    @endcan
</script>
@endpush

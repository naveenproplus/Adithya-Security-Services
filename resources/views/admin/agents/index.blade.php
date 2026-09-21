@extends('admin.layout')
@section('title', 'Agents')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Agents" />
@endsection

@section('content')
<div class="container-fluid">
<div class="card custom-card">
    <div class="card-header justify-content-between align-items-center">
        <h3 class="card-title">Agents</h3>
        @can('Create Agents')
        <a href="{{ route('admin.agents.create') }}" class="btn btn-primary btn-wave">
            <i class="ri-add-line me-1"></i> Add Agent
        </a>
        @endcan
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="list_table" class="table table-bordered w-100">
                <thead>
                    <tr>
                        <th class="text-center">S.No</th>
                        <th class="text-center">Name</th>
                        <th class="text-center">Mobile</th>
                        <th class="text-center">Email</th>
                        <th class="text-center">Companies</th>
                        <th class="text-center">Employees</th>
                        <th class="text-center">Status</th>
                        @can('Password Agents')
                            <th class="text-center">Password</th>
                        @endcan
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
    @can('View Agents')
        const columns = [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center'},
            {data: 'name', className: 'text-start'},
            {data: 'mobile', className: 'text-start'},
            {data: 'email', className: 'text-start'},
            {data: 'company_count', className: 'text-center'},
            {data: 'employee_count', className: 'text-center'},
            {data: 'status', className: 'text-center'},
        ];
        @can('Password Agents')
            columns.push({data: 'password1', className: 'text-center'});
        @endcan
        columns.push({data: 'actions', orderable: false, className: 'text-center'});

        $(function () {
            const datatableOptions = {
                @can('Export Agents')
                    buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
                @endcan
                ajax: {
                    url: '{{ route("admin.agents.index") }}',
                    type: 'GET'
                },
                columns: columns,
            };
            window.initAdminDataTable('#list_table', datatableOptions);
        });
    @endcan
</script>
@endpush

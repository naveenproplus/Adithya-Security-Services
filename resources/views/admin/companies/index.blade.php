@extends('admin.layout')
@section('title', 'Companies')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Companies" />
@endsection

@section('content')
<div class="container-fluid">
<div class="card custom-card">
    <div class="card-header justify-content-between align-items-center">
        <h3 class="card-title">Companies</h3>
        @can('Create Companies')
        <a href="{{ route('admin.companies.create') }}" class="btn btn-primary btn-wave">
            <i class="ri-add-line me-1"></i> Add Company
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
                        <th>Agent</th>
                        <th class="text-center">Employees</th>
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
    @can('View Companies')
        $(function () {
            const datatableOptions = {
                @can('Export Companies')
                    buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
                @endcan
                ajax: {
                    url: '{{ route("admin.companies.index") }}',
                    type: 'GET'
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center'},
                    {data: 'name'},
                    {data: 'agent_label'},
                    {data: 'employee_count', className: 'text-center'},
                    {data: 'status', className: 'text-center'},
                    {data: 'actions', orderable: false, className: 'text-center'},
                ],
            };
            window.initAdminDataTable('#list_table', datatableOptions);
        });
    @endcan
</script>
@endpush

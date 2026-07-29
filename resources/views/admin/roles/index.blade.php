@extends('admin.layout')
@section('title', 'Roles & Permissions')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Roles & Permissions" />
@endsection

@section('content')
<div class="container-fluid">
<div class="card custom-card">
    <div class="card-header justify-content-between align-items-center">
        <h3 class="card-title">Roles & Permissions</h3>
        <a href="{{ route('admin.roles.create') }}" class="btn btn-primary btn-wave">
            <i class="ri-add-line me-1"></i> Add Role
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="list_table" class="table table-bordered w-100">
                <thead>
                    <tr>
                        <th class="text-center">S.No</th>
                        <th class="text-center">Role Name</th>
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
$(function() {
    window.initAdminDataTable('#list_table', {
        ajax: '{{ route('admin.roles.index') }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'status', name: 'status', className: 'text-center', orderable: false, searchable: false },
            { data: 'actions', name: 'actions', className: 'text-center', orderable: false, searchable: false },
        ],
        order: [[1, 'asc']],
        @can('Export Roles')
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
        @endcan
    });
});
</script>
@endpush

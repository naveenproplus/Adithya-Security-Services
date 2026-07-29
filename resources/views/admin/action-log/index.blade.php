@extends('admin.layout')
@section('title', 'Action Logs')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Action Logs" />
@endsection

@section('content')
<div class="container-fluid">
<div class="card custom-card">
    <div class="card-header justify-content-between align-items-center">
        <h3 class="card-title">Action Logs</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="actionlog_table" class="table table-bordered w-100">
                <thead>
                    <tr>
                        <th class="text-center">Action</th>
                        <th class="text-center">Menu</th>
                        <th class="text-center">Model ID</th>
                        <th class="text-center">IP</th>
                        <th class="text-center">Time</th>
                        <th class="text-center">User</th>
                        <th class="text-center">View</th>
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
    window.initAdminDataTable('#actionlog_table', {
        ajax: window.location.href,
        columns: [
            { data: 'action', name: 'action' },
            { data: 'model', name: 'model' },
            { data: 'refer_id', name: 'refer_id' },
            { data: 'ip', name: 'ip' },
            { data: 'created_at', name: 'created_at' },
            { data: 'user_name', name: 'user_name', orderable: false, searchable: false },
            { data: 'view', name: 'view', orderable: false, searchable: false, className: 'text-center' },
        ],
        order: [[0, 'desc']],
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
    });
});
</script>
@endpush

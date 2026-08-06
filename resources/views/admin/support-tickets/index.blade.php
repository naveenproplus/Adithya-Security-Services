@extends('admin.layout')
@section('title', 'Support Tickets')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Support Tickets" />
@endsection

@section('content')
<div class="container-fluid">
<div class="card custom-card">
    <div class="card-header">
        <h3 class="card-title">Support Tickets</h3>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select id="filter_status" class="form-control">
                    <option value="">All</option>
                    <option value="open">Open</option>
                    <option value="closed">Closed</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Agent</label>
                <select id="filter_agent_id" class="form-control select2">
                    <option value="">All Agents</option>
                    @foreach($agents as $agent)
                        <option value="{{ $agent->id }}">{{ $agent->name }} ({{ $agent->mobile }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="button" class="btn btn-primary btn-wave w-100" onclick="ticketTable.ajax.reload()">
                    <i class="ri-filter-line me-1"></i> Apply Filters
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table id="list_table" class="table table-bordered w-100">
                <thead>
                    <tr>
                        <th class="text-center">S.No</th>
                        <th>Subject</th>
                        <th>Agent</th>
                        <th class="text-center">Status</th>
                        <th>Latest Message</th>
                        <th>Last Activity</th>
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
let ticketTable;
$(function () {
    ticketTable = window.initAdminDataTable('#list_table', {
        @can('Export Support Tickets') buttons: ['copy', 'csv', 'excel', 'pdf', 'print'], @endcan
        order: [[5, 'desc']],
        ajax: {
            url: '{{ route("admin.support-tickets.index") }}',
            type: 'GET',
            data: function (d) {
                d.filter_status = $('#filter_status').val();
                d.filter_agent_id = $('#filter_agent_id').val();
                return d;
            }
        },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center'},
            {data: 'subject'},
            {data: 'agent_name'},
            {data: 'status_badge', className: 'text-center'},
            {data: 'latest_preview', orderable: false},
            {data: 'last_activity'},
            {data: 'actions', orderable: false, searchable: false, className: 'text-center'},
        ],
    });
});
</script>
@endpush

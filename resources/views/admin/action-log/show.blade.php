@extends('admin.layout')
@section('title', 'Action Log Details')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Log #{{ $log->id }}" parent="Action Logs" :parent-route="route('admin.action-logs.index')" />
@endsection

@section('content')
<div class="container-fluid">
    <div class="card custom-card">
        <div class="card-header justify-content-between align-items-center">
            <h3 class="card-title">Action Log Details</h3>
        </div>
        <div class="card-body">
            <div class="row gy-3">
                <div class="col-sm-4 fw-medium text-muted">ID</div>
                <div class="col-sm-8">{{ $log->id }}</div>

                <div class="col-sm-4 fw-medium text-muted">User</div>
                <div class="col-sm-8">
                    @if($log->user)
                        {{ $log->user->name }}
                        <span class="badge bg-primary-transparent ms-1">{{ $log->user->user_type }}</span>
                    @elseif($log->agent)
                        {{ $log->agent->name }}
                        <span class="badge bg-info-transparent ms-1">agent</span>
                    @else
                        -
                    @endif
                </div>

                <div class="col-sm-4 fw-medium text-muted">Action</div>
                <div class="col-sm-8">{{ $log->action }}</div>

                <div class="col-sm-4 fw-medium text-muted">Model</div>
                <div class="col-sm-8">{{ $log->model }}</div>

                <div class="col-sm-4 fw-medium text-muted">Model ID</div>
                <div class="col-sm-8">{{ $log->refer_id }}</div>

                <div class="col-sm-4 fw-medium text-muted">IP</div>
                <div class="col-sm-8">{{ $log->ip }}</div>

                <div class="col-sm-4 fw-medium text-muted">Time</div>
                <div class="col-sm-8">{{ format_datetime($log->created_at, '-') }}</div>
            </div>

            @if(in_array($log->action, ['update', 'updated']) && $log->old_data && $log->new_data)
                <h6 class="fw-semibold mt-4 mb-3">Changed Fields</h6>
                <div class="table-responsive">
                    <table class="table table-bordered text-nowrap">
                        <thead>
                            <tr>
                                <th>Field</th>
                                <th>Old Value</th>
                                <th>New Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $oldData = is_array($log->old_data) ? $log->old_data : json_decode(json_encode($log->old_data), true);
                                $newData = is_array($log->new_data) ? $log->new_data : json_decode(json_encode($log->new_data), true);
                                $changedFields = [];

                                foreach ($newData as $key => $newValue) {
                                    $oldValue = $oldData[$key] ?? null;
                                    if ($oldValue != $newValue && !in_array($key, ['updated_at', 'password', 'remember_token'])) {
                                        $changedFields[$key] = [
                                            'old' => $oldValue,
                                            'new' => $newValue
                                        ];
                                    }
                                }
                            @endphp

                            @forelse($changedFields as $field => $values)
                                <tr>
                                    <td class="fw-medium">{{ ucwords(str_replace('_', ' ', $field)) }}</td>
                                    <td><span class="badge bg-danger-transparent">{{ is_array($values['old']) ? json_encode($values['old']) : format_display_value($values['old'] ?? null) }}</span></td>
                                    <td><span class="badge bg-success-transparent">{{ is_array($values['new']) ? json_encode($values['new']) : format_display_value($values['new'] ?? null) }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No changes detected</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="row gy-3 mt-3">
                <div class="col-sm-4 fw-medium text-muted">Old Data</div>
                <div class="col-sm-8">
                    <pre class="p-3 border rounded bg-light mb-0 overflow-auto">{{ json_encode(format_display_array(is_array($log->old_data) ? $log->old_data : json_decode(json_encode($log->old_data), true) ?? []), JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
                </div>

                <div class="col-sm-4 fw-medium text-muted">New Data</div>
                <div class="col-sm-8">
                    <pre class="p-3 border rounded bg-light mb-0 overflow-auto">{{ json_encode(format_display_array(is_array($log->new_data) ? $log->new_data : json_decode(json_encode($log->new_data), true) ?? []), JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
                </div>
            </div>

            <a href="{{ route('admin.action-logs.index') }}" class="btn btn-secondary btn-wave mt-4">Back to Logs</a>
        </div>
    </div>
</div>
@endsection

@extends('admin.layout')
@section('title', 'Salary Summaries')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Monthly Salary Summaries" />
@endsection

@section('content')
<div class="container-fluid">

    <!-- Period Selector + Generate -->
    <div class="card custom-card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.salary.summaries') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Salary Period</label>
                    <select name="period" class="form-control" onchange="this.form.submit()">
                        @foreach($recentPeriods as $p)
                            <option value="{{ $p['key'] }}" {{ $p['key'] === $periodKey ? 'selected' : '' }}>
                                {{ $p['label'] }} ({{ $p['key'] }})
                            </option>
                        @endforeach
                    </select>
                </div>
                @can('Edit Salary')
                <div class="col-md-auto">
                    <form method="POST" action="{{ route('admin.salary.generate') }}" style="display:inline;">
                        @csrf
                        <input type="hidden" name="period" value="{{ $periodKey }}">
                        <button type="submit" class="btn btn-primary btn-wave">
                            <i class="ri-refresh-line me-1"></i> Generate / Refresh Summaries
                        </button>
                    </form>
                </div>
                @endcan
            </form>
        </div>
    </div>

    @if($missing > 0)
        <div class="alert alert-warning">
            <i class="ri-alert-line me-1"></i> {{ $missing }} active employee(s) don't have a summary for this period yet. Click "Generate / Refresh Summaries" to create them.
        </div>
    @endif

    <div class="card custom-card">
        <div class="card-header justify-content-between align-items-center">
            <h3 class="card-title">Summaries for {{ $periodKey }}</h3>
        </div>
        <div class="card-body">
            @if($summaries->isEmpty())
                <p class="text-muted">No summaries generated yet for this period.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Agent</th>
                                <th class="text-center">Present</th>
                                <th class="text-center">Absent</th>
                                <th class="text-center">Extra Hrs</th>
                                <th class="text-end">Gross</th>
                                <th class="text-end">Advances</th>
                                <th class="text-end">Deductions</th>
                                <th class="text-end">Net Payable</th>
                                <th class="text-center">Status</th>
                                @can('Edit Salary')
                                    <th class="text-center">Actions</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody>
                            @php $totalGross = 0; $totalNet = 0; @endphp
                            @foreach($summaries as $s)
                                @php $totalGross += $s->gross_salary; $totalNet += $s->net_payable; @endphp
                                <tr>
                                    <td><a href="{{ route('admin.security-employees.show', $s->employee_id) }}">{{ $s->employee?->name ?? '—' }}</a></td>
                                    <td>{{ $s->employee?->agent?->name ?? '—' }}</td>
                                    <td class="text-center">{{ $s->present_days }}</td>
                                    <td class="text-center">{{ $s->absent_days }}</td>
                                    <td class="text-center">{{ $s->total_extra_hours }}</td>
                                    <td class="text-end">₹{{ number_format($s->gross_salary, 2) }}</td>
                                    <td class="text-end">₹{{ number_format($s->total_advances, 2) }}</td>
                                    <td class="text-end">₹{{ number_format($s->total_deductions, 2) }}</td>
                                    <td class="text-end"><strong>₹{{ number_format($s->net_payable, 2) }}</strong></td>
                                    <td class="text-center">
                                        @if($s->is_finalized)
                                            <span class="badge bg-success-transparent">Finalized</span>
                                        @else
                                            <span class="badge bg-warning-transparent">Pending</span>
                                        @endif
                                    </td>
                                    @can('Edit Salary')
                                    <td class="text-center">
                                        @if(! $s->is_finalized)
                                            <button onclick="finalizeSummary({{ $s->id }})" class="btn btn-success-light btn-sm btn-wave" title="Finalize">
                                                <i class="ri-check-line"></i>
                                            </button>
                                        @endif
                                    </td>
                                    @endcan
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="5">Totals</td>
                                <td class="text-end">₹{{ number_format($totalGross, 2) }}</td>
                                <td></td><td></td>
                                <td class="text-end">₹{{ number_format($totalNet, 2) }}</td>
                                <td colspan="{{ auth()->user()->can('Edit Salary') ? 2 : 1 }}"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function finalizeSummary(id) {
    Swal.fire({
        title: 'Finalize Salary Summary?',
        text: 'This locks the summary and prevents agent edits for this period.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Finalize',
    }).then(result => {
        if (result.isConfirmed) {
            $.post("{{ route('admin.salary.finalize', ['summary' => '__ID__']) }}".replace('__ID__', id), { _token: '{{ csrf_token() }}' })
                .done(res => {
                    if (res.success) location.reload();
                });
        }
    });
}
</script>
@endpush

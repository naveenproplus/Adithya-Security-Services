@extends('admin.layout')
@section('title', $employee->name)
@section('breadcrumbs')
    <x-admin-breadcrumbs title="{{ $employee->name }}" :links="[['label' => 'Security Employees', 'url' => route('admin.security-employees.index')]]" />
@endsection

@section('content')
<div class="container-fluid">

    <div class="row">
        <!-- Profile Card -->
        <div class="col-md-4">
            <div class="card custom-card">
                <div class="card-body text-center">
                    @if($employee->photo)
                        <img src="{{ Storage::url($employee->photo) }}" class="rounded-circle mb-3" width="80" height="80" style="object-fit:cover;" alt="Photo">
                    @else
                        <div class="bg-primary-transparent rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width:80px;height:80px;font-size:2rem;">
                            {{ strtoupper(substr($employee->name, 0, 1)) }}
                        </div>
                    @endif
                    <h5 class="mb-1">{{ $employee->name }}</h5>
                    <p class="text-muted mb-1">{{ $employee->work_location }}</p>
                    @if($employee->is_active)
                        <span class="badge bg-success-transparent">Active</span>
                    @else
                        <span class="badge bg-warning-transparent">Inactive</span>
                    @endif
                </div>
                <div class="card-body pt-0">
                    <table class="table table-sm table-borderless mb-0">
                        <tr><td class="text-muted">Agent</td><td>{{ $employee->agent?->name ?? '—' }}</td></tr>
                        <tr><td class="text-muted">Mobile</td><td>{{ $employee->mobile ?? '—' }}</td></tr>
                        <tr><td class="text-muted">Daily Salary</td><td>₹{{ number_format($employee->daily_salary, 2) }}</td></tr>
                        <tr><td class="text-muted">Extra Hour Rate</td><td>₹{{ number_format($employee->extra_hour_rate, 2) }}/hr</td></tr>
                        <tr><td class="text-muted">ID Proof</td>
                            <td>{{ $employee->id_proof_type ?? '—' }}
                                @if($employee->id_proof_file)
                                    <a href="{{ Storage::url($employee->id_proof_file) }}" target="_blank" class="ms-1"><i class="ri-file-line"></i></a>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
                @can('Edit Security Employees')
                <div class="card-footer text-end">
                    <a href="{{ route('admin.security-employees.edit', $employee->id) }}" class="btn btn-primary btn-sm btn-wave">
                        <i class="ri-pencil-line me-1"></i> Edit
                    </a>
                </div>
                @endcan
            </div>
        </div>

        <!-- Tabs -->
        <div class="col-md-8">
            <div class="card custom-card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tab-salary">Salary History</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-assignment">Agent History</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-advances">Advances</a></li>
                    </ul>
                </div>
                <div class="card-body tab-content">
                    <!-- Salary Summaries -->
                    <div class="tab-pane fade show active" id="tab-salary">
                        @if($employee->salarySummaries->isEmpty())
                            <p class="text-muted">No salary summaries yet.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead><tr>
                                        <th>Period</th><th>Present</th><th>Absent</th><th>Extra Hrs</th>
                                        <th>Gross</th><th>Advances</th><th>Deductions</th><th>Net Payable</th>
                                        <th>Status</th>
                                    </tr></thead>
                                    <tbody>
                                        @foreach($employee->salarySummaries()->orderByDesc('period_start')->get() as $summary)
                                            <tr>
                                                <td>{{ $summary->period_start->format('d M') }} – {{ $summary->period_end->format('d M Y') }}</td>
                                                <td class="text-center">{{ $summary->present_days }}</td>
                                                <td class="text-center">{{ $summary->absent_days }}</td>
                                                <td class="text-center">{{ $summary->total_extra_hours }}</td>
                                                <td>₹{{ number_format($summary->gross_salary, 2) }}</td>
                                                <td>₹{{ number_format($summary->total_advances, 2) }}</td>
                                                <td>₹{{ number_format($summary->total_deductions, 2) }}</td>
                                                <td><strong>₹{{ number_format($summary->net_payable, 2) }}</strong></td>
                                                <td>
                                                    @if($summary->is_finalized)
                                                        <span class="badge bg-success-transparent">Finalized</span>
                                                    @else
                                                        <span class="badge bg-warning-transparent">Pending</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                    <!-- Agent Assignment History -->
                    <div class="tab-pane fade" id="tab-assignment">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead><tr><th>Agent</th><th>From</th><th>To</th></tr></thead>
                                <tbody>
                                    @foreach($employee->assignments()->with('agent')->orderByDesc('effective_from')->get() as $assignment)
                                        <tr>
                                            <td>{{ $assignment->agent?->name ?? '—' }}</td>
                                            <td>{{ $assignment->effective_from->format('d M Y') }}</td>
                                            <td>{{ $assignment->effective_to ? $assignment->effective_to->format('d M Y') : '<span class="badge bg-success-transparent">Current</span>' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Advances -->
                    <div class="tab-pane fade" id="tab-advances">
                        @can('Create Advances')
                        <div class="mb-3 text-end">
                            <a href="{{ route('admin.advances.create', ['employee_id' => $employee->id]) }}" class="btn btn-primary btn-sm btn-wave">
                                <i class="ri-add-line me-1"></i> Add Advance
                            </a>
                        </div>
                        @endcan
                        @if($employee->advances->isEmpty())
                            <p class="text-muted">No advances recorded.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead><tr><th>Date</th><th>Period</th><th>Amount</th><th>Notes</th></tr></thead>
                                    <tbody>
                                        @foreach($employee->advances()->orderByDesc('date')->get() as $advance)
                                            <tr>
                                                <td>{{ $advance->date->format('d M Y') }}</td>
                                                <td>{{ $advance->salary_period }}</td>
                                                <td>₹{{ number_format($advance->amount, 2) }}</td>
                                                <td>{{ $advance->notes ?? '—' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

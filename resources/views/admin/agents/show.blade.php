@extends('admin.layout')
@section('title', 'Agent — ' . $agent->name)
@section('breadcrumbs')
    <x-admin-breadcrumbs title="{{ $agent->name }}" :links="[['label' => 'Agents', 'url' => route('admin.agents.index')]]" />
@endsection

@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col-md-4">
            <div class="card custom-card">
                <div class="card-body text-center">
                    <div class="avatar avatar-xl bg-primary-transparent rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width:80px;height:80px;font-size:2rem;">
                        {{ strtoupper(substr($agent->name, 0, 1)) }}
                    </div>
                    <h5 class="mb-1">{{ $agent->name }}</h5>
                    <p class="text-muted mb-2">{{ $agent->mobile }}</p>
                    @if($agent->is_active)
                        <span class="badge bg-success-transparent">Active</span>
                    @else
                        <span class="badge bg-warning-transparent">Inactive</span>
                    @endif
                </div>
                <div class="card-footer">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted">Email</td>
                            <td>{{ $agent->email ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Address</td>
                            <td>{{ $agent->address ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Companies</td>
                            <td>{{ $agent->companies->count() }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Employees</td>
                            <td>{{ $agent->securityEmployees->count() }}</td>
                        </tr>
                    </table>
                </div>
                @can('Edit Agents')
                <div class="card-footer text-end">
                    <a href="{{ route('admin.agents.edit', $agent->id) }}" class="btn btn-primary btn-sm btn-wave">
                        <i class="ri-pencil-line me-1"></i> Edit Agent
                    </a>
                </div>
                @endcan
            </div>
        </div>

        <div class="col-md-8">
            <div class="card custom-card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Companies</h3>
                </div>
                <div class="card-body">
                    @if($agent->companies->isEmpty())
                        <p class="text-muted mb-0">No companies assigned to this agent yet.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Mobile</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($agent->companies as $company)
                                        <tr>
                                            <td>{{ $company->name }}</td>
                                            <td>{{ $company->mobile ?? '—' }}</td>
                                            <td>
                                                @if($company->is_active)
                                                    <span class="badge bg-success-transparent">Active</span>
                                                @else
                                                    <span class="badge bg-warning-transparent">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.companies.show', $company->id) }}" class="btn btn-info-light btn-sm btn-icon btn-wave" title="View">
                                                    <i class="ri-eye-line"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card custom-card">
                <div class="card-header">
                    <h3 class="card-title">Assigned Security Employees</h3>
                </div>
                <div class="card-body">
                    @if($agent->securityEmployees->isEmpty())
                        <p class="text-muted">No security employees assigned to this agent yet.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Mobile</th>
                                        <th>Company</th>
                                        <th>Daily Salary</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($agent->securityEmployees as $emp)
                                        <tr>
                                            <td>{{ $emp->name }}</td>
                                            <td>{{ $emp->mobile ?? '—' }}</td>
                                            <td>{{ $emp->company?->name ?? '—' }}</td>
                                            <td>₹{{ number_format($emp->daily_salary, 2) }}</td>
                                            <td>
                                                @if($emp->is_active)
                                                    <span class="badge bg-success-transparent">Active</span>
                                                @else
                                                    <span class="badge bg-warning-transparent">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.security-employees.show', $emp->id) }}" class="btn btn-info-light btn-sm btn-icon btn-wave" title="View">
                                                    <i class="ri-eye-line"></i>
                                                </a>
                                            </td>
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
@endsection

@extends('admin.layout')
@section('title', 'Reports')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Reports" />
@endsection

@section('content')
<div class="container-fluid">
<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card custom-card h-100">
            <div class="card-body text-center">
                <i class="ri-calendar-check-line fs-1 text-primary mb-2"></i>
                <h5>Attendance Report</h5>
                <p class="text-muted">Agent-wise, location-wise, employee-wise attendance by date range.</p>
                <a href="{{ route('admin.reports.attendance') }}" class="btn btn-primary btn-wave">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card custom-card h-100">
            <div class="card-body text-center">
                <i class="ri-money-rupee-circle-line fs-1 text-success mb-2"></i>
                <h5>Monthly Salary Summary</h5>
                <p class="text-muted">Gross salary, advances, deductions, and net payable per period.</p>
                <a href="{{ route('admin.reports.salary') }}" class="btn btn-success btn-wave">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card custom-card h-100">
            <div class="card-body text-center">
                <i class="ri-hand-coin-line fs-1 text-warning mb-2"></i>
                <h5>Advances Report</h5>
                <p class="text-muted">All advances given, filtered by employee or date range.</p>
                <a href="{{ route('admin.reports.advances') }}" class="btn btn-warning btn-wave">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card custom-card h-100">
            <div class="card-body text-center">
                <i class="ri-bill-line fs-1 text-secondary mb-2"></i>
                <h5>Expense Report</h5>
                <p class="text-muted">Operational expenses by category and date range.</p>
                <a href="{{ route('admin.reports.expenses') }}" class="btn btn-secondary btn-wave">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card custom-card h-100">
            <div class="card-body text-center">
                <i class="ri-line-chart-line fs-1 text-info mb-2"></i>
                <h5>Profit & Loss</h5>
                <p class="text-muted">Revenue vs expenses, net profit/loss by period.</p>
                <a href="{{ route('admin.finance.pl') }}" class="btn btn-info btn-wave">View Report</a>
            </div>
        </div>
    </div>
</div>
</div>
@endsection

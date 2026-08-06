@extends('admin.layout')
@section('title', 'Profit & Loss')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Profit & Loss" />
@endsection

@section('content')
<div class="container-fluid">

    <!-- Period selector -->
    <div class="card custom-card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.finance.pl') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Period</label>
                    <select name="period" class="form-control" onchange="this.form.submit()">
                        @foreach($recentPeriods as $p)
                            <option value="{{ $p['key'] }}" {{ $p['key'] === $periodKey ? 'selected' : '' }}>{{ $p['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </div>

    <!-- P&L Cards -->
    <div class="row">
        <div class="col-md-3">
            <div class="card custom-card">
                <div class="card-body text-center">
                    <p class="text-muted mb-1">Total Revenue</p>
                    <h3 class="text-success">₹{{ number_format($totalRevenue, 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card custom-card">
                <div class="card-body text-center">
                    <p class="text-muted mb-1">Salary Expenses (Gross)</p>
                    <h3 class="text-warning">₹{{ number_format($totalSalaryExpenses, 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card custom-card">
                <div class="card-body text-center">
                    <p class="text-muted mb-1">Other Expenses</p>
                    <h3 class="text-warning">₹{{ number_format($otherExpenses, 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card custom-card">
                <div class="card-body text-center">
                    <p class="text-muted mb-1">Net {{ $netProfitLoss >= 0 ? 'Profit' : 'Loss' }}</p>
                    <h3 class="{{ $netProfitLoss >= 0 ? 'text-success' : 'text-danger' }}">
                        ₹{{ number_format(abs($netProfitLoss), 2) }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Breakdown Table -->
    <div class="card custom-card">
        <div class="card-header"><h3 class="card-title">P&L Breakdown — {{ $period['label'] }}</h3></div>
        <div class="card-body">
            <table class="table table-borderless">
                <tbody>
                    <tr class="fw-bold text-success">
                        <td>Revenue</td>
                        <td class="text-end">₹{{ number_format($totalRevenue, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="ps-4">Salary Expenses (Gross across all employees)</td>
                        <td class="text-end text-danger">−₹{{ number_format($totalSalaryExpenses, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="ps-4">Other Operational Expenses</td>
                        <td class="text-end text-danger">−₹{{ number_format($otherExpenses, 2) }}</td>
                    </tr>
                    <tr class="border-top fw-bold">
                        <td>Total Expenses</td>
                        <td class="text-end text-danger">₹{{ number_format($totalExpenses, 2) }}</td>
                    </tr>
                    <tr class="border-top fw-bold fs-5 {{ $netProfitLoss >= 0 ? 'text-success' : 'text-danger' }}">
                        <td>Net {{ $netProfitLoss >= 0 ? 'Profit' : 'Loss' }}</td>
                        <td class="text-end">{{ $netProfitLoss >= 0 ? '' : '−' }}₹{{ number_format(abs($netProfitLoss), 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="card-footer text-end">
            <a href="{{ route('admin.finance.revenue.index') }}" class="btn btn-outline-primary btn-sm me-2">View Revenue</a>
            <a href="{{ route('admin.finance.expenses.index') }}" class="btn btn-outline-secondary btn-sm">View Expenses</a>
        </div>
    </div>
</div>
@endsection

@extends('admin.layout')
@section('title', 'Operational Expenses')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Expenses" :links="[['label' => 'Finance', 'url' => route('admin.finance.pl')]]" />
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        @can('Create Finance')
        <div class="col-md-4">
            <div class="card custom-card">
                <div class="card-header"><h3 class="card-title">Add Expense</h3></div>
                <div class="card-body">
                    <form action="{{ route('admin.finance.expenses.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Category *</label>
                            <select name="category" class="form-control" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Amount (₹) *</label>
                            <input type="number" name="amount" step="0.01" min="0.01" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date *</label>
                            <input type="date" name="date" class="form-control" value="{{ now()->toDateString() }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Salary Period</label>
                            <select name="salary_period" class="form-control">
                                <option value="">-- None --</option>
                                @foreach($recentPeriods as $p)
                                    <option value="{{ $p['key'] }}">{{ $p['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="2"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-wave w-100"><i class="ri-add-line me-1"></i> Add Expense</button>
                    </form>
                </div>
            </div>
        </div>
        @endcan

        <div class="{{ auth()->user()->can('Create Finance') ? 'col-md-8' : 'col-12' }}">
            <div class="card custom-card">
                <div class="card-header"><h3 class="card-title">Operational Expenses</h3></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Date</th><th>Category</th><th>Period</th><th class="text-end">Amount</th><th>Notes</th>
                                    @can('Delete Finance')<th>Delete</th>@endcan
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($expenses as $e)
                                    <tr>
                                        <td>{{ $e->date->format('d M Y') }}</td>
                                        <td>{{ $e->category }}</td>
                                        <td>{{ $e->salary_period ?? '—' }}</td>
                                        <td class="text-end">₹{{ number_format($e->amount, 2) }}</td>
                                        <td>{{ $e->notes ?? '—' }}</td>
                                        @can('Delete Finance')
                                        <td>
                                            <a href="javascript:void(0);" onclick="commonDelete('{{ route('admin.finance.expenses.destroy', $e->id) }}', 'Expense')" class="btn btn-danger-light btn-sm btn-icon btn-wave"><i class="ri-delete-bin-line"></i></a>
                                        </td>
                                        @endcan
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $expenses->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

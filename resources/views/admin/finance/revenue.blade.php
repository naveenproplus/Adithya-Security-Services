@extends('admin.layout')
@section('title', 'Revenue Entries')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Revenue" :links="[['label' => 'Finance', 'url' => route('admin.finance.pl')]]" />
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Add form -->
        @can('Create Finance')
        <div class="col-md-4">
            <div class="card custom-card">
                <div class="card-header"><h3 class="card-title">Add Revenue Entry</h3></div>
                <div class="card-body">
                    <form action="{{ route('admin.finance.revenue.store') }}" method="POST">
                        @csrf
                        @if($errors->any())
                            <div class="alert alert-danger text-sm"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                        @endif
                        <div class="mb-3">
                            <label class="form-label">Amount (₹) *</label>
                            <input type="number" name="amount" step="0.01" min="0.01" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Client / Contract Label</label>
                            <input type="text" name="client_label" class="form-control" placeholder="e.g. ABC Corp Q2">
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
                        <button type="submit" class="btn btn-primary btn-wave w-100"><i class="ri-add-line me-1"></i> Add Revenue</button>
                    </form>
                </div>
            </div>
        </div>
        @endcan

        <!-- List -->
        <div class="{{ auth()->user()->can('Create Finance') ? 'col-md-8' : 'col-12' }}">
            <div class="card custom-card">
                <div class="card-header"><h3 class="card-title">Revenue Entries</h3></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Date</th><th>Client</th><th>Period</th><th class="text-end">Amount</th><th>Notes</th>
                                    @can('Delete Finance')<th class="text-center">Delete</th>@endcan
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($revenues as $r)
                                    <tr>
                                        <td>{{ $r->date->format('d M Y') }}</td>
                                        <td>{{ $r->client_label ?? '—' }}</td>
                                        <td>{{ $r->salary_period ?? '—' }}</td>
                                        <td class="text-end">₹{{ number_format($r->amount, 2) }}</td>
                                        <td>{{ $r->notes ?? '—' }}</td>
                                        @can('Delete Finance')
                                        <td class="text-center">
                                            <a href="javascript:void(0);" onclick="commonDelete('{{ route('admin.finance.revenue.destroy', $r->id) }}', 'Revenue Entry')" class="btn btn-danger-light btn-sm btn-icon btn-wave"><i class="ri-delete-bin-line"></i></a>
                                        </td>
                                        @endcan
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $revenues->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

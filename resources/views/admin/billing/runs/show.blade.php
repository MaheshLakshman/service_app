@extends('layouts.admin')

@section('header', 'Billing Run #' . $billingRun->id)

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h5 class="card-title">Run Details</h5>
                <div class="row mt-3">
                    <div class="col-md-4">
                        <small class="text-muted d-block">Organization</small>
                        <strong>{{ $billingRun->organization->name }}</strong>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Period</small>
                        <strong>{{ $billingRun->start_date }} to {{ $billingRun->end_date }}</strong>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Status</small>
                        <span class="badge bg-{{ $billingRun->status == 'completed' ? 'success' : 'warning' }}">
                            {{ ucfirst($billingRun->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100 bg-light">
             <div class="card-body text-center d-flex flex-column justify-content-center">
                <h2 class="display-6 fw-bold text-primary">{{ $billingRun->bills->sum('grand_total') }}</h2>
                <span class="text-muted">Total Run Value ({{ $billingRun->organization->currency }})</span>
             </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Generated Bills</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Bill ID</th>
                        <th>Account</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">Discount</th>
                        <th class="text-end">Tax</th>
                        <th class="text-end">Grand Total</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($billingRun->bills as $bill)
                    <tr>
                        <td>#{{ $bill->id }}</td>
                        <td>{{ $bill->account->name }}</td>
                        <td class="text-end">{{ number_format($bill->subtotal, 2) }}</td>
                        <td class="text-end">{{ number_format($bill->discount_total, 2) }}</td>
                        <td class="text-end">{{ number_format($bill->tax_total, 2) }}</td>
                        <td class="text-end fw-bold">{{ number_format($bill->grand_total, 2) }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ ucfirst($bill->status) }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.bills.show', $bill->id) }}" class="btn btn-sm btn-outline-info">
                                <i class="bi bi-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">No bills generated for this run.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

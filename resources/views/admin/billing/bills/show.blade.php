@extends('layouts.admin')

@section('header', 'Invoice #' . $bill->id)

@section('content')
<div class="container-fluid px-0">
    <div class="mb-3">
        <a href="{{ route('admin.billing-runs.show', $bill->billingRun) }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Back to Run</a>
    </div>

    <div class="card shadow-lg border-0">
        <div class="card-body p-5">
            <div class="row justify-content-between mb-5">
                <div class="col-md-6">
                    <h4 class="fw-bold text-primary">{{ $bill->billingRun->organization->name }}</h4>
                    <p class="text-muted">
                        Invoice ID: #{{ $bill->id }}<br>
                        Date: {{ $bill->created_at->format('M d, Y') }}<br>
                        Status: <span class="badge bg-{{ $bill->status == 'paid' ? 'success' : 'danger' }}">{{ ucfirst($bill->status) }}</span>
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <h5 class="fw-bold">Bill To:</h5>
                    <p>
                        <strong>{{ $bill->account->name }}</strong><br>
                        <!-- Address could go here -->
                        Account ID: {{ $bill->account->id }}
                    </p>
                </div>
            </div>

            <div class="table-responsive mb-5">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Description</th>
                            <th class="text-center">Unit Price</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bill->charges as $charge)
                        <tr>
                            <td>
                                {{ $charge->description }}
                                <br><small class="text-muted">Source: {{ ucfirst($charge->source_type) }} #{{ $charge->source_id }}</small>
                            </td>
                            <td class="text-center">{{ number_format($charge->rate, 2) }}</td>
                            <td class="text-center">{{ $charge->quantity }} {{ $charge->unit->code ?? '' }}</td>
                            <td class="text-end">{{ number_format($charge->amount, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end">Subtotal</td>
                            <td class="text-end">{{ number_format($bill->subtotal, 2) }}</td>
                        </tr>
                         <tr>
                            <td colspan="3" class="text-end">Tax</td>
                            <td class="text-end">{{ number_format($bill->tax_total, 2) }}</td>
                        </tr>
                         <tr>
                            <td colspan="3" class="text-end">Discount</td>
                            <td class="text-end text-danger">-{{ number_format($bill->discount_total, 2) }}</td>
                        </tr>
                        <tr class="fs-5 fw-bold bg-light">
                            <td colspan="3" class="text-end">Grand Total</td>
                            <td class="text-end">{{ number_format($bill->grand_total, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="text-muted small">Thank you for your business. Please pay within 30 days.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

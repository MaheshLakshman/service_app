@extends('layouts.admin')

@section('header', 'Billing Runs')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
         <div class="row">
            <div class="col-md-12 text-end">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#generateModal">
                    <i class="bi bi-play-circle me-2"></i> Generate New Bill Run
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Organization</th>
                        <th>Period</th>
                        <th>Status</th>
                        <th>Bills Generated</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($billingRuns as $run)
                    <tr>
                        <td>#{{ $run->id }}</td>
                        <td>{{ $run->organization->name }}</td>
                        <td>{{ $run->start_date }} to {{ $run->end_date }}</td>
                        <td>
                            <span class="badge bg-{{ $run->status == 'completed' ? 'success' : 'warning' }}">
                                {{ ucfirst($run->status) }}
                            </span>
                        </td>
                        <td>{{ $run->bills_count }}</td>
                        <td>{{ $run->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.billing-runs.show', $run) }}" class="btn btn-sm btn-outline-primary">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">No billing runs found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $billingRuns->links() }}
        </div>
    </div>
</div>

{{-- Generate Modal --}}
<div class="modal fade" id="generateModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.billing-runs.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Generate Billing Run</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Organization <span class="text-danger">*</span></label>
                        <select name="organization_id" class="form-select" required>
                            @foreach($organizations as $org)
                                <option value="{{ $org->id }}">{{ $org->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                             <label class="form-label">Start Date <span class="text-danger">*</span></label>
                             <input type="text" class="form-control datepicker" name="start_date" required>
                        </div>
                        <div class="col-md-6 mb-3">
                             <label class="form-label">End Date <span class="text-danger">*</span></label>
                             <input type="text" class="form-control datepicker" name="end_date" required>
                        </div>
                    </div>
                    <div class="alert alert-info small">
                        This will calculate all subscriptions, usages, taxes, and adjustments for the selected period.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Generate</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

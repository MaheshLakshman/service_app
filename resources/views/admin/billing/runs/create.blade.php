@extends('layouts.admin')

@section('header', 'New Billing Run')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="alert alert-info border-0 d-flex align-items-center mb-4">
                    <i class="bi bi-info-circle-fill me-2 fs-4"></i>
                    <div>
                        Starting a billing run will calculate charges and generate invoices for all accounts in the selected organization for the specified period.
                    </div>
                </div>

                <form action="{{ route('admin.billing-runs.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="organization_id" class="form-label">Organization</label>
                        <select class="form-select @error('organization_id') is-invalid @enderror" id="organization_id" name="organization_id" required>
                             <option value="" selected disabled>Select Organization</option>
                             @foreach($organizations as $org)
                                <option value="{{ $org->id }}" {{ old('organization_id') == $org->id ? 'selected' : '' }}>{{ $org->name }}</option>
                            @endforeach
                        </select>
                        @error('organization_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="start_date" class="form-label">Period Start Date</label>
                            <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date', now()->startOfMonth()->format('Y-m-d')) }}" required>
                             @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="end_date" class="form-label">Period End Date</label>
                             <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ old('end_date', now()->endOfMonth()->format('Y-m-d')) }}" required>
                             @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.billing-runs.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-gear-fill"></i> Execute Run</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('header', 'Invoice Charges')

@push('styles')
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i> This is a read-only view of all line items generated in bills.
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 w-100" id="charges-table">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Bill (Account)</th>
                        <th>Description</th>
                        <th>Type</th>
                        <th>Qty/Unit</th>
                        <th>Rate</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(function () {
        var table = $('#charges-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.charges.index') }}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'bill_id', name: 'bill_id'},
                {data: 'description', name: 'description'},
                {data: 'source_type', name: 'source_type'},
                {data: 'quantity', name: 'quantity'},
                {data: 'rate', name: 'rate'},
                {data: 'amount', name: 'amount'},
                
            ]
        });
    });
</script>
@endpush

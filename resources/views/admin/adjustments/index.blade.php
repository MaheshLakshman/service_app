@extends('layouts.admin')

@section('header', 'Adjustment Management')

@push('styles')
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <div class="row g-3">
             <div class="col-md-4">
                <select id="accountFilter" class="form-select">
                    <option value="">All Accounts</option>
                    @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}">{{ $acc->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-8 text-end">
                <button type="button" class="btn btn-success" id="createAdjustment">
                    <i class="bi bi-plus-lg"></i> Record Adjustment
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0 w-100" id="adjustments-table">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Account</th>
                        <th>Amount</th>
                        <th>Reason</th>
                        <th>Created At</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Add Modal --}}
<div class="modal fade" id="adjustmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalHeading">Record Adjustment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="adjustmentForm" name="adjustmentForm" class="form-horizontal">
                    <div class="mb-3">
                        <label for="account_id" class="form-label">Account <span class="text-danger">*</span></label>
                        <select class="form-select" id="account_id" name="account_id" required>
                             <option value="" disabled selected>Select Account</option>
                            @foreach($accounts as $acc)
                                <option value="{{ $acc->id }}">{{ $acc->name }}</option>
                            @endforeach
                        </select>
                         <div class="invalid-feedback" id="account_id_error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control" id="amount" name="amount" placeholder="Negative for Credit, Positive for Charge" required>
                        <small class="text-muted">Use negative value (e.g. -10.00) to credit the account.</small>
                         <div class="invalid-feedback" id="amount_error"></div>
                    </div>

                    <x-translatable-input name="reason" label="Reason" type="textarea" required="true" />
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveBtn">Save Adjustment</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(function () {
        
        // Initialize Select2
        $('#account_id').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#adjustmentModal')
        });

        var table = $('#adjustments-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.adjustments.index') }}",
                data: function (d) {
                    d.account_id = $('#accountFilter').val();
                }
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'account_id', name: 'account.name'},
                {data: 'amount', name: 'amount'},
                {data: 'reason', name: 'reason'},
                {data: 'created_at', name: 'created_at'},
                {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end'},
            ]
        });

        $('#accountFilter').change(function(){
            table.draw();
        });

        // Show Create Modal
        $('#createAdjustment').click(function () {
            $('#saveBtn').val("create-adjustment");
            $('#adjustmentForm').trigger("reset");
            $('#account_id').val('').trigger('change');
            $('#modalHeading').html("Record Adjustment");
            
            $('#adjustmentModal').modal('show');
            $('.invalid-feedback').text('');
            $('.form-control, .form-select').removeClass('is-invalid');
        });

        // Save
        $('#saveBtn').click(function (e) {
            e.preventDefault();
            $(this).html('Sending..');
            
            var url = "{{ route('admin.adjustments.store') }}";
            var type = "POST";

            $.ajax({
                data: $('#adjustmentForm').serialize(),
                url: url,
                type: type,
                dataType: 'json',
                success: function (data) {
                    $('#adjustmentForm').trigger("reset");
                    $('#adjustmentModal').modal('hide');
                    table.draw();
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: data.success,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    $('#saveBtn').html('Save Adjustment');
                },
                error: function (data) {
                    $('#saveBtn').html('Save Adjustment');
                    if(data.responseJSON.errors) {
                         $.each(data.responseJSON.errors, function(key, value){
                            var inputId = key.replace(/\./g, '_');
                            $('#' + inputId).addClass('is-invalid');
                            
                            if (key.indexOf('.') !== -1) {
                                $(document.getElementById(key + '_error')).text(value[0]);
                            } else {
                                $('#' + key + '_error').text(value[0]);
                            }
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong!',
                        });
                    }
                }
            });
        });

        // Delete
        $('body').on('click', '.delete-btn', function () {
            var id = $(this).data("id");
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "DELETE",
                        url: "{{ route('admin.adjustments.store') }}"+'/'+id,
                        success: function (data) {
                            table.draw();
                            Swal.fire(
                                'Deleted!',
                                data.success,
                                'success'
                            )
                        },
                        error: function (data) {
                             Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong!',
                            });
                        }
                    });
                }
            });
        });
    });
</script>
@endpush

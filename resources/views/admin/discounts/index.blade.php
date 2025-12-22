@extends('layouts.admin')

@section('header', 'Discount Management')

@push('styles')
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
         <div class="row">
            <div class="col-md-12 text-end">
                <button type="button" class="btn btn-success" id="createNewDiscount">
                    <i class="bi bi-plus-lg"></i> Add New Discount
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0 w-100" id="discounts-table">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Value</th>
                        <th>Scope</th>
                        <th>Valid From</th>
                        <th>Valid To</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Add/Edit Modal --}}
<div class="modal fade" id="discountModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalHeading">Add New Discount</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="discountForm" name="discountForm" class="form-horizontal">
                    <input type="hidden" name="id" id="discount_id">
                    
                    <div class="mb-3">
                        <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="flat">Flat Amount</option>
                            <option value="percentage">Percentage</option>
                        </select>
                         <div class="invalid-feedback" id="type_error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="value" class="form-label">Value <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control" id="value" name="value" required>
                         <div class="invalid-feedback" id="value_error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="scope" class="form-label">Scope <span class="text-danger">*</span></label>
                         <select class="form-select" id="scope" name="scope" required>
                            <option value="bill">Total Bill</option>
                            <option value="service" disabled>Service (Not Implemented)</option>
                            <option value="plan" disabled>Plan (Not Implemented)</option>
                        </select>
                         <div class="invalid-feedback" id="scope_error"></div>
                    </div>

                    <div class="mb-3">
                         <label for="reference_id" class="form-label">Reference ID (0 for Global) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="reference_id" name="reference_id" value="0" required>
                        <div class="invalid-feedback" id="reference_id_error"></div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="valid_from" class="form-label">Valid From <span class="text-danger">*</span></label>
                            <input type="text" class="form-control datepicker" id="valid_from" name="valid_from" required>
                            <div class="invalid-feedback" id="valid_from_error"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="valid_to" class="form-label">Valid To <span class="text-danger">*</span></label>
                            <input type="text" class="form-control datepicker" id="valid_to" name="valid_to" required>
                            <div class="invalid-feedback" id="valid_to_error"></div>
                        </div>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveBtn">Save Discount</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(function () {
        
        var table = $('#discounts-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.discounts.index') }}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'type', name: 'type'},
                {data: 'value', name: 'value'},
                {data: 'scope', name: 'scope'},
                {data: 'valid_from', name: 'valid_from'},
                {data: 'valid_to', name: 'valid_to'},
                {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end'},
            ]
        });

        // Show Create Modal
        $('#createNewDiscount').click(function () {
            $('#saveBtn').val("create-discount");
            $('#discount_id').val('');
            $('#discountForm').trigger("reset");
            $('#modalHeading').html("Add New Discount");
            
            $('#discountModal').modal('show');
            $('.invalid-feedback').text('');
            $('.form-control, .form-select').removeClass('is-invalid');
        });

        // Show Edit Modal
        $('body').on('click', '.edit-btn', function () {
            var id = $(this).data('id');
            $.get("{{ route('admin.discounts.index') }}" +'/' + id +'/edit', function (data) {
                $('#modalHeading').html("Edit Discount");
                $('#saveBtn').val("edit-discount");
                $('#discountModal').modal('show');
                $('#discount_id').val(data.id);
                $('#type').val(data.type);
                $('#value').val(data.value);
                $('#scope').val(data.scope);
                $('#reference_id').val(data.reference_id);
                $('#valid_from').val(data.valid_from); // Flatpickr handles yyyy-mm-dd
                $('#valid_to').val(data.valid_to);

                $('.invalid-feedback').text('');
                $('.form-control, .form-select').removeClass('is-invalid');
            });
        });

        // Save
        $('#saveBtn').click(function (e) {
            e.preventDefault();
            $(this).html('Sending..');
            
            var id = $('#discount_id').val();
            var url = id ? "{{ route('admin.discounts.index') }}/" + id : "{{ route('admin.discounts.store') }}";
            var type = id ? "PUT" : "POST";

            $.ajax({
                data: $('#discountForm').serialize(),
                url: url,
                type: type,
                dataType: 'json',
                success: function (data) {
                    $('#discountForm').trigger("reset");
                    $('#discountModal').modal('hide');
                    table.draw();
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: data.success,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    $('#saveBtn').html('Save Discount');
                },
                error: function (data) {
                    $('#saveBtn').html('Save Discount');
                    if(data.responseJSON.errors) {
                         $.each(data.responseJSON.errors, function(key, value){
                            $('#'+key).addClass('is-invalid');
                            $('#'+key+'_error').text(value[0]);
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
                        url: "{{ route('admin.discounts.store') }}"+'/'+id,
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

@extends('layouts.admin')

@section('header', 'Tax Management')

@push('styles')
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
         <div class="row">
            <div class="col-md-12 text-end">
                <button type="button" class="btn btn-success" id="createNewTax">
                    <i class="bi bi-plus-lg"></i> Add New Tax
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0 w-100" id="taxes-table">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Rate (%)</th>
                        <th>Applies To</th>
                        <th>Applied On</th>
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

{{-- Add/Edit Modal --}}
<div class="modal fade" id="taxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalHeading">Add New Tax</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="taxForm" name="taxForm" class="form-horizontal">
                    <input type="hidden" name="id" id="tax_id">
                    
                    <x-translatable-input name="name" label="Tax Name" required="true" />

                    <div class="mb-3">
                        <label for="rate" class="form-label">Rate (%) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control" id="rate" name="rate" placeholder="e.g. 18.00" required>
                         <div class="invalid-feedback" id="rate_error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="applies_to" class="form-label">Applies To <span class="text-danger">*</span></label>
                        <select class="form-select" id="applies_to" name="applies_to" required>
                            <option value="bill">Total Bill (Global)</option>
                            <option value="service">Specific Service</option>
                        </select>
                         <div class="invalid-feedback" id="applies_to_error"></div>
                    </div>

                    <div class="mb-3 d-none" id="service_div">
                        <label for="service_id" class="form-label">Service <span class="text-danger">*</span></label>
                         <select class="form-select" id="service_id" name="service_id">
                            <option value="">Select Service</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}">{{ $service->name }}</option>
                            @endforeach
                        </select>
                         <div class="invalid-feedback" id="service_id_error"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveBtn">Save Tax</button>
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
        
        var table = $('#taxes-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.taxes.index') }}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'name', name: 'name'},
                {data: 'rate', name: 'rate'},
                {data: 'applies_to', name: 'applies_to'},
                {data: 'service_name', name: 'service.name', orderable: false},
                {data: 'created_at', name: 'created_at'},
                {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end'},
            ]
        });

        // Toggle Service Dropdown
        $('#applies_to').change(function() {
            if ($(this).val() == 'service') {
                $('#service_div').removeClass('d-none');
                $('#service_id').prop('required', true);
            } else {
                $('#service_div').addClass('d-none');
                $('#service_id').prop('required', false);
                $('#service_id').val('');
            }
        });

        // Show Create Modal
        $('#createNewTax').click(function () {
            $('#saveBtn').val("create-tax");
            $('#tax_id').val('');
            $('#taxForm').trigger("reset");
            $('#modalHeading').html("Add New Tax");
            $('#applies_to').trigger('change');
            
            $('#taxModal').modal('show');
            $('.invalid-feedback').text('');
            $('.form-control, .form-select').removeClass('is-invalid');
        });

        // Show Edit Modal
        $('body').on('click', '.edit-btn', function () {
            var tax_id = $(this).data('id');
            $.get("{{ route('admin.taxes.index') }}" +'/' + tax_id +'/edit', function (data) {
                $('#modalHeading').html("Edit Tax");
                $('#saveBtn').val("edit-tax");
                $('#taxModal').modal('show');
                $('#tax_id').val(data.id);
                
                // Populate translations
                if (data.name) {
                    $.each(data.name, function(code, value) {
                        $('#name_' + code).val(value);
                    });
                }

                $('#rate').val(data.rate);
                $('#applies_to').val(data.applies_to).trigger('change');
                if(data.service_id) {
                    $('#service_id').val(data.service_id);
                }

                $('.invalid-feedback').text('');
                $('.form-control, .form-select').removeClass('is-invalid');
            });
        });

        // Save
        $('#saveBtn').click(function (e) {
            e.preventDefault();
            $(this).html('Sending..');
            
            var tax_id = $('#tax_id').val();
            var url = tax_id ? "{{ route('admin.taxes.index') }}/" + tax_id : "{{ route('admin.taxes.store') }}";
            var type = tax_id ? "PUT" : "POST";

            $.ajax({
                data: $('#taxForm').serialize(),
                url: url,
                type: type,
                dataType: 'json',
                success: function (data) {
                    $('#taxForm').trigger("reset");
                    $('#taxModal').modal('hide');
                    table.draw();
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: data.success,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    $('#saveBtn').html('Save Tax');
                },
                error: function (data) {
                    $('#saveBtn').html('Save Tax');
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
            var tax_id = $(this).data("id");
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
                        url: "{{ route('admin.taxes.store') }}"+'/'+tax_id,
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

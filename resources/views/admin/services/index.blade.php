@extends('layouts.admin')

@section('header', 'Service Management')

@push('styles')
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <select id="organizationFilter" class="form-select">
                    <option value="">All Organizations</option>
                    @foreach($organizations as $org)
                        <option value="{{ $org->id }}">{{ $org->name }}</option>
                    @endforeach
                </select>
            </div>
             <div class="col-md-3">
                <input type="text" id="searchFilter" class="form-control" placeholder="Search Service">
            </div>
            <div class="col-md-3">
                 <select id="statusFilter" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="col-md-3 text-end">
                <button type="button" class="btn btn-success" id="createNewService">
                    <i class="bi bi-plus-lg"></i> Add New Service
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0 w-100" id="services-table">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Organization</th>
                        <th>Billing Model</th>
                        <th>Unit</th>
                        <th>Status</th>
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
<div class="modal fade" id="serviceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalHeading"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="serviceForm" name="serviceForm" class="form-horizontal">
                    <input type="hidden" name="id" id="service_id">
                    
                    <div class="mb-3">
                        <label for="organization_id" class="form-label">Organization <span class="text-danger">*</span></label>
                        <select class="form-select" id="organization_id" name="organization_id" required>
                             <option value="" disabled selected>Select Organization</option>
                            @foreach($organizations as $org)
                                <option value="{{ $org->id }}">{{ $org->name }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback" id="organization_id_error"></div>
                    </div>

                    <x-translatable-input name="name" label="Name" required="true" />

                    <div class="mb-3">
                        <label for="billing_model" class="form-label">Billing Model <span class="text-danger">*</span></label>
                        <select class="form-select" id="billing_model" name="billing_model" required>
                            <option value="subscription">Subscription</option>
                            <option value="usage">Usage</option>
                            <option value="hybrid">Hybrid (Subscription + Usage)</option>
                        </select>
                        <div class="invalid-feedback" id="billing_model_error"></div>
                    </div>

                     <div class="mb-3">
                        <label for="default_unit_id" class="form-label">Unit <span class="text-danger">*</span></label>
                        <select class="form-select" id="default_unit_id" name="default_unit_id" required>
                             <option value="" disabled selected>Select Unit</option>
                            @foreach($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->name }} ({{ $unit->code }})</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback" id="default_unit_id_error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="is_active" class="form-label">Status</label>
                        <select class="form-select" id="is_active" name="is_active" required>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        <div class="invalid-feedback" id="is_active_error"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveBtn">Save changes</button>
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
        
        var table = $('#services-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.services.index') }}",
                data: function (d) {
                    d.organization_id = $('#organizationFilter').val();
                    d.search_term = $('#searchFilter').val();
                    d.status = $('#statusFilter').val();
                }
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'name', name: 'name'},
                {data: 'organization_id', name: 'organization.name'},
                {data: 'billing_model', name: 'billing_model'},
                {data: 'default_unit_id', name: 'defaultUnit.code'},
                {data: 'is_active', name: 'is_active'},
                {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end'},
            ]
        });

        $('#organizationFilter, #statusFilter').change(function(){
            table.draw();
        });

        $('#searchFilter').keyup(function(){
            table.draw();
        });

        // Show Create Modal
        $('#createNewService').click(function () {
            $('#saveBtn').val("create-service");
            $('#service_id').val('');
            $('#serviceForm').trigger("reset");
            $('#modalHeading').html("Add New Service");
            $('#serviceModal').modal('show');
            $('.invalid-feedback').text('');
            $('.form-control, .form-select').removeClass('is-invalid');
        });

        // Show Edit Modal
        $('body').on('click', '.edit-btn', function () {
            var service_id = $(this).data('id');
            // Fetch data
            $.get("{{ route('admin.services.index') }}" +'/' + service_id +'/edit', function (data) {
                $('#modalHeading').html("Edit Service");
                $('#saveBtn').val("edit-service");
                $('#serviceModal').modal('show');
                $('#service_id').val(data.id);
                $('#organization_id').val(data.organization_id);
                
                // Populate translations
                if (data.name) {
                    $.each(data.name, function(code, value) {
                        $('#name_' + code).val(value);
                    });
                }

                $('#billing_model').val(data.billing_model);
                $('#default_unit_id').val(data.default_unit_id);
                $('#is_active').val(data.is_active ? 1 : 0);

                $('.invalid-feedback').text('');
                $('.form-control, .form-select').removeClass('is-invalid');
            });
        });

        // Save (Create/Update)
        $('#saveBtn').click(function (e) {
            e.preventDefault();
            $(this).html('Sending..');
            
            var service_id = $('#service_id').val();
            var url = service_id ? "{{ route('admin.services.index') }}/" + service_id : "{{ route('admin.services.store') }}";
            var type = service_id ? "PUT" : "POST";

            $.ajax({
                data: $('#serviceForm').serialize(),
                url: url,
                type: type,
                dataType: 'json',
                success: function (data) {
                    $('#serviceForm').trigger("reset");
                    $('#serviceModal').modal('hide');
                    table.draw();
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: data.success,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    $('#saveBtn').html('Save changes');
                },
                error: function (data) {
                    console.log('Error:', data);
                    $('#saveBtn').html('Save changes');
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
            var service_id = $(this).data("id");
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
                        url: "{{ route('admin.services.store') }}"+'/'+service_id,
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

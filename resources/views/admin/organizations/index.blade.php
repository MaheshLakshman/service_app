@extends('layouts.admin')

@section('header', 'Organization Management')

@push('styles')
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
               {{-- Custom filters if needed, DataTables has built-in search.
                    We can add custom status filter hooked to DataTable --}}
                <select id="statusFilter" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
             <div class="col-md-8 text-end">
                <button type="button" class="btn btn-success" id="createNewOrg">
                    <i class="bi bi-plus-lg"></i> Add New Organization
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0 w-100" id="organizations-table">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Currency</th>
                        <th>Timezone</th>
                        <th>Status</th>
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
<div class="modal fade" id="organizationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalHeading"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="organizationForm" name="organizationForm" class="form-horizontal">
                    <input type="hidden" name="id" id="org_id">
                    
                    <x-translatable-input name="name" label="Name" required="true" />

                    <div class="mb-3">
                        <label for="currency" class="form-label">Currency</label>
                        <input type="text" class="form-control" id="currency" name="currency" placeholder="USD" maxlength="3" required>
                        <div class="invalid-feedback" id="currency_error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="timezone" class="form-label">Timezone</label>
                        <select class="form-select" id="timezone" name="timezone" required>
                            <option value="UTC">UTC</option>
                            <option value="America/New_York">America/New_York</option>
                            <option value="Europe/London">Europe/London</option>
                            <option value="Asia/Kolkata">Asia/Kolkata</option>
                            <option value="Asia/Tokyo">Asia/Tokyo</option>
                            {{-- Add more usage timezones --}}
                        </select>
                        <div class="invalid-feedback" id="timezone_error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        <div class="invalid-feedback" id="status_error"></div>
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
        
        var table = $('#organizations-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.organizations.index') }}",
                data: function (d) {
                    d.status = $('#statusFilter').val();
                }
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false}, // Or 'id' if you prefer
                {data: 'name', name: 'name'},
                {data: 'currency', name: 'currency'},
                {data: 'timezone', name: 'timezone'},
                {data: 'status', name: 'status'},
                {data: 'created_at', name: 'created_at', render: function(data) {
                    return data ? new Date(data).toISOString().split('T')[0] : '';
                }},
                {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end'},
            ]
        });

        $('#statusFilter').change(function(){
            table.draw();
        });

        // Show Create Modal
        $('#createNewOrg').click(function () {
            $('#saveBtn').val("create-org");
            $('#org_id').val('');
            $('#organizationForm').trigger("reset");
            $('#modalHeading').html("Add New Organization");
            $('#organizationModal').modal('show');
            $('.invalid-feedback').text('');
            $('.form-control, .form-select').removeClass('is-invalid');
        });

        // Show Edit Modal
        $('body').on('click', '.edit-btn', function () {
            var org_id = $(this).data('id');
            // Fetch data
            $.get("{{ route('admin.organizations.index') }}" +'/' + org_id +'/edit', function (data) {
                $('#modalHeading').html("Edit Organization");
                $('#saveBtn').val("edit-org");
                $('#organizationModal').modal('show');
                $('#org_id').val(data.id);
                
                // Populate translations
                if (data.name) {
                    $.each(data.name, function(code, value) {
                        $('#name_' + code).val(value);
                    });
                }

                $('#currency').val(data.currency);
                $('#timezone').val(data.timezone); // Ensure timezone exists in options or add basic ones
                $('#status').val(data.status);
                $('.invalid-feedback').text('');
                $('.form-control, .form-select').removeClass('is-invalid');
            });
        });

        // Save (Create/Update)
        $('#saveBtn').click(function (e) {
            e.preventDefault();
            $(this).html('Sending..');
            
            var org_id = $('#org_id').val();
            var url = org_id ? "{{ route('admin.organizations.index') }}/" + org_id : "{{ route('admin.organizations.store') }}";
            var type = org_id ? "PUT" : "POST";

            $.ajax({
                data: $('#organizationForm').serialize(),
                url: url,
                type: type,
                dataType: 'json',
                success: function (data) {
                    $('#organizationForm').trigger("reset");
                    $('#organizationModal').modal('hide');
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
                            // Handle both normal keys and dotted keys (translations)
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
            var org_id = $(this).data("id");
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
                        url: "{{ route('admin.organizations.store') }}"+'/'+org_id,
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

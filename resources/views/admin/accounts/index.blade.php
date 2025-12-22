@extends('layouts.admin')

@section('header', 'Account Management')

@push('styles')
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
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
             <div class="col-md-2">
                <select id="typeFilter" class="form-select">
                    <option value="">All Types</option>
                    <option value="individual">Individual</option>
                    <option value="company">Company</option>
                </select>
            </div>
            <div class="col-md-2">
                <select id="statusFilter" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>
             <div class="col-md-5 text-end">
                <button type="button" class="btn btn-success" id="createNewAccount">
                    <i class="bi bi-plus-lg"></i> Add New Account
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0 w-100" id="accounts-table">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Organization</th>
                        <th>Locations</th>
                        <th>Type</th>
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
<div class="modal fade" id="accountModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalHeading"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="accountForm" name="accountForm" class="form-horizontal">
                    <input type="hidden" name="id" id="account_id">
                    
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
                        <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="individual">Individual</option>
                            <option value="company">Company</option>
                        </select>
                        <div class="invalid-feedback" id="type_error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="locations" class="form-label">Locations</label>
                        <select class="form-control" id="locations" name="locations[]" multiple="multiple">
                            <!-- Populated via AJAX based on Org -->
                        </select>
                        <div class="invalid-feedback" id="locations_error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="suspended">Suspended</option>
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(function () {
        
        // Initialize Select2 for Locations
        $('#locations').select2({
            theme: 'bootstrap-5',
            placeholder: 'Select Locations',
            dropdownParent: $('#accountModal')
        });

        var table = $('#accounts-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.accounts.index') }}",
                data: function (d) {
                    d.organization_id = $('#organizationFilter').val();
                    d.type = $('#typeFilter').val();
                    d.status = $('#statusFilter').val();
                }
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'name', name: 'name'},
                {data: 'organization_id', name: 'organization.name'},
                {data: 'locations', name: 'locations', orderable: false, searchable: false},
                {data: 'type', name: 'type'},
                {data: 'status', name: 'status'},
                {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end'},
            ]
        });

        $('#organizationFilter, #typeFilter, #statusFilter').change(function(){
            table.draw();
        });

        // Function to load locations for a specific organization
        function loadLocations(orgId, selectedLocations = []) {
            if(!orgId) {
                $('#locations').empty().trigger('change');
                return;
            }
            $.get("{{ url('admin/ajax/organizations') }}/" + orgId + "/locations", function(data) {
                $('#locations').empty();
                $.each(data, function(key, value) {
                    var option = new Option(value.name + ' (' + value.type + ')', value.id, false, false);
                    if(selectedLocations.includes(value.id)) {
                        option.selected = true;
                    }
                    $('#locations').append(option);
                });
                $('#locations').trigger('change');
            });
        }

        $('#organization_id').change(function() {
            var orgId = $(this).val();
            loadLocations(orgId);
        });

        // Show Create Modal
        $('#createNewAccount').click(function () {
            $('#saveBtn').val("create-account");
            $('#account_id').val('');
            $('#accountForm').trigger("reset");
            $('#modalHeading').html("Add New Account");
            $('#locations').empty().trigger('change'); // Clear locations
            $('#accountModal').modal('show');
            $('.invalid-feedback').text('');
            $('.form-control, .form-select').removeClass('is-invalid');
        });

        // Show Edit Modal
        $('body').on('click', '.edit-btn', function () {
            var account_id = $(this).data('id');
            // Fetch data
            $.get("{{ route('admin.accounts.index') }}" +'/' + account_id +'/edit', function (data) {
                $('#modalHeading').html("Edit Account");
                $('#saveBtn').val("edit-account");
                $('#accountModal').modal('show');
                $('#account_id').val(data.id);
                $('#organization_id').val(data.organization_id);
                
                // Populate translations
                if (data.name) {
                    $.each(data.name, function(code, value) {
                        $('#name_' + code).val(value);
                    });
                }

                $('#type').val(data.type);
                $('#status').val(data.status);
                
                // Load locations and select attached ones
                var selectedLocs = [];
                if(data.locations) {
                    selectedLocs = data.locations.map(function(loc) { return loc.id; });
                }
                loadLocations(data.organization_id, selectedLocs);
                
                $('.invalid-feedback').text('');
                $('.form-control, .form-select').removeClass('is-invalid');
            });
        });

        // Save (Create/Update)
        $('#saveBtn').click(function (e) {
            e.preventDefault();
            $(this).html('Sending..');
            
            var account_id = $('#account_id').val();
            var url = account_id ? "{{ route('admin.accounts.index') }}/" + account_id : "{{ route('admin.accounts.store') }}";
            var type = account_id ? "PUT" : "POST";

            $.ajax({
                data: $('#accountForm').serialize(),
                url: url,
                type: type,
                dataType: 'json',
                success: function (data) {
                    $('#accountForm').trigger("reset");
                    $('#accountModal').modal('hide');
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
                                 // Handle array validation keys like locations.0
                                 var fieldId = key.split('.')[0];
                                 $('#'+fieldId).addClass('is-invalid');
                                 $('#'+fieldId+'_error').text(value[0]);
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
            var account_id = $(this).data("id");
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
                        url: "{{ route('admin.accounts.store') }}"+'/'+account_id,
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

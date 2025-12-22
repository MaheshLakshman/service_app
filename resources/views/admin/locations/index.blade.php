@extends('layouts.admin')

@section('header', 'Location Management')

@push('styles')
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <div class="row g-3">
             <div class="col-md-4">
                <select id="organizationFilter" class="form-select">
                    <option value="">All Organizations</option>
                    @foreach($organizations as $org)
                        <option value="{{ $org->id }}">{{ $org->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                 <input type="text" id="searchFilter" class="form-control" placeholder="Search by Name">
            </div>
            <div class="col-md-4 text-end">
                <button type="button" class="btn btn-success" id="createNewLocation">
                    <i class="bi bi-plus-lg"></i> Add New Location
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0 w-100" id="locations-table">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Parent Location</th>
                        <th>Organization</th>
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
<div class="modal fade" id="locationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalHeading"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="locationForm" name="locationForm" class="form-horizontal">
                    <input type="hidden" name="id" id="location_id">
                    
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
                        <input type="text" class="form-control" id="type" name="type" placeholder="e.g. Building, Floor, Room" required>
                        <div class="invalid-feedback" id="type_error"></div>
                    </div>

                    <div class="mb-3">
                        <label for="parent_id" class="form-label">Parent Location</label>
                        <select class="form-select" id="parent_id" name="parent_id">
                            <option value="">None</option>
                        </select>
                        <div class="invalid-feedback" id="parent_id_error"></div>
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
        
        var table = $('#locations-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.locations.index') }}",
                data: function (d) {
                    d.organization_id = $('#organizationFilter').val();
                    d.search_term = $('#searchFilter').val();
                }
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'name', name: 'name'},
                {data: 'type', name: 'type'},
                {data: 'parent_name', name: 'parent.name', orderable: false},
                {data: 'organization_id', name: 'organization.name'},
                {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end'},
            ]
        });

        $('#organizationFilter').change(function(){
            table.draw();
        });
        
        $('#searchFilter').keyup(function(){
            table.draw();
        });

        function loadParents(orgId, selectedParentId = null, excludeId = null) {
            if(!orgId) {
                $('#parent_id').html('<option value="">None</option>');
                return;
            }
            var url = "{{ url('admin/ajax/organizations') }}/" + orgId + "/parent-locations";
            var data = {};
            if(excludeId) data.exclude_id = excludeId;

            $.get(url, data, function(data) {
                var options = '<option value="">None</option>';
                $.each(data, function(key, value) {
                    var selected = (selectedParentId == value.id) ? 'selected' : '';
                    options += '<option value="'+value.id+'" '+selected+'>'+value.name+'</option>';
                });
                $('#parent_id').html(options);
            });
        }

        $('#organization_id').change(function() {
            var orgId = $(this).val();
            // Retrieve current exclude_id if editing
            var excludeId = $('#location_id').val();
            loadParents(orgId, null, excludeId);
        });

        // Show Create Modal
        $('#createNewLocation').click(function () {
            $('#saveBtn').val("create-location");
            $('#location_id').val('');
            $('#locationForm').trigger("reset");
            $('#modalHeading').html("Add New Location");
            $('#parent_id').html('<option value="">None</option>');
            $('#locationModal').modal('show');
            $('.invalid-feedback').text('');
            $('.form-control, .form-select').removeClass('is-invalid');
        });

        // Show Edit Modal
        $('body').on('click', '.edit-btn', function () {
            var location_id = $(this).data('id');
            // Fetch data
            $.get("{{ route('admin.locations.index') }}" +'/' + location_id +'/edit', function (data) {
                $('#modalHeading').html("Edit Location");
                $('#saveBtn').val("edit-location");
                $('#locationModal').modal('show');
                $('#location_id').val(data.id);
                $('#organization_id').val(data.organization_id);
                
                // Populate translations
                if (data.name) {
                    $.each(data.name, function(code, value) {
                        $('#name_' + code).val(value);
                    });
                }

                $('#type').val(data.type);
                
                loadParents(data.organization_id, data.parent_id, location_id);

                $('.invalid-feedback').text('');
                $('.form-control, .form-select').removeClass('is-invalid');
            });
        });

        // Save (Create/Update)
        $('#saveBtn').click(function (e) {
            e.preventDefault();
            $(this).html('Sending..');
            
            var location_id = $('#location_id').val();
            var url = location_id ? "{{ route('admin.locations.index') }}/" + location_id : "{{ route('admin.locations.store') }}";
            var type = location_id ? "PUT" : "POST";

            $.ajax({
                data: $('#locationForm').serialize(),
                url: url,
                type: type,
                dataType: 'json',
                success: function (data) {
                    $('#locationForm').trigger("reset");
                    $('#locationModal').modal('hide');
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
            var location_id = $(this).data("id");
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
                        url: "{{ route('admin.locations.store') }}"+'/'+location_id,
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

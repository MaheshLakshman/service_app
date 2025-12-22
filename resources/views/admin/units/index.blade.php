@extends('layouts.admin')

@section('header', 'Unit Management')

@push('styles')
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <div class="row g-3">
             <div class="col-md-6">
                 <input type="text" id="searchFilter" class="form-control" placeholder="Search by Code or Category">
            </div>
            <div class="col-md-6 text-end">
                <button type="button" class="btn btn-success" id="createNewUnit">
                    <i class="bi bi-plus-lg"></i> Add New Unit
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0 w-100" id="units-table">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Code / Name</th>
                        <th>Category</th>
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
<div class="modal fade" id="unitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalHeading"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="unitForm" name="unitForm" class="form-horizontal">
                    <input type="hidden" name="id" id="unit_id">
                    
                    <x-translatable-input name="code" label="Code / Name" required="true" />

                    <div class="mb-3">
                        <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="category" name="category" placeholder="e.g. Storage, Time, License" required>
                         <div class="invalid-feedback" id="category_error"></div>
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
        
        var table = $('#units-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.units.index') }}",
                data: function (d) {
                    d.search_term = $('#searchFilter').val();
                }
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'code', name: 'code'},
                {data: 'category', name: 'category'},
                {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end'},
            ]
        });

        $('#searchFilter').keyup(function(){
            table.draw();
        });

        // Show Create Modal
        $('#createNewUnit').click(function () {
            $('#saveBtn').val("create-unit");
            $('#unit_id').val('');
            $('#unitForm').trigger("reset");
            $('#modalHeading').html("Add New Unit");
            $('#unitModal').modal('show');
            $('.invalid-feedback').text('');
            $('.form-control, .form-select').removeClass('is-invalid');
        });

        // Show Edit Modal
        $('body').on('click', '.edit-btn', function () {
            var unit_id = $(this).data('id');
            // Fetch data
            $.get("{{ route('admin.units.index') }}" +'/' + unit_id +'/edit', function (data) {
                $('#modalHeading').html("Edit Unit");
                $('#saveBtn').val("edit-unit");
                $('#unitModal').modal('show');
                $('#unit_id').val(data.id);
                
                // Populate translations
                if (data.code) {
                    $.each(data.code, function(code, value) {
                        $('#code_' + code).val(value);
                    });
                }
                
                $('#category').val(data.category);

                $('.invalid-feedback').text('');
                $('.form-control, .form-select').removeClass('is-invalid');
            });
        });

        // Save (Create/Update)
        $('#saveBtn').click(function (e) {
            e.preventDefault();
            $(this).html('Sending..');
            
            var unit_id = $('#unit_id').val();
            var url = unit_id ? "{{ route('admin.units.index') }}/" + unit_id : "{{ route('admin.units.store') }}";
            var type = unit_id ? "PUT" : "POST";

            $.ajax({
                data: $('#unitForm').serialize(),
                url: url,
                type: type,
                dataType: 'json',
                success: function (data) {
                    $('#unitForm').trigger("reset");
                    $('#unitModal').modal('hide');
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
            var unit_id = $(this).data("id");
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
                        url: "{{ route('admin.units.store') }}"+'/'+unit_id,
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

@extends('layouts.admin')

@section('header', 'Plan Management')

@push('styles')
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <div class="row g-3">
             <div class="col-md-4">
                 <select id="serviceFilter" class="form-select">
                    <option value="">All Services</option>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}">{{ $service->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                 <input type="text" id="searchFilter" class="form-control" placeholder="Search by Plan Name">
            </div>
            <div class="col-md-4 text-end">
                <button type="button" class="btn btn-success" id="createNewPlan">
                    <i class="bi bi-plus-lg"></i> Add New Plan
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0 w-100" id="plans-table">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Service</th>
                        <th>Organization</th>
                        <th>Type</th>
                        <th>Rate</th>
                        <th>Cycle</th>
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
<div class="modal fade" id="planModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalHeading"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="planForm" name="planForm" class="form-horizontal">
                    <input type="hidden" name="id" id="plan_id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="service_id" class="form-label">Service <span class="text-danger">*</span></label>
                            <select class="form-select" id="service_id" name="service_id" required>
                                 <option value="" disabled selected>Select Service</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="service_id_error"></div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <x-translatable-input name="name" label="Plan Name" required="true" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="pricing_type" class="form-label">Pricing Type <span class="text-danger">*</span></label>
                            <select class="form-select" id="pricing_type" name="pricing_type" required>
                                <option value="flat_rate">Flat Rate</option>
                                <option value="per_unit">Per Unit</option>
                                <option value="tiered">Tiered</option>
                            </select>
                            <div class="invalid-feedback" id="pricing_type_error"></div>
                        </div>

                         <div class="col-md-6 mb-3">
                            <label for="billing_cycle" class="form-label">Billing Cycle <span class="text-danger">*</span></label>
                            <select class="form-select" id="billing_cycle" name="billing_cycle" required>
                                <option value="monthly">Monthly</option>
                                <option value="quarterly">Quarterly</option>
                                <option value="yearly">Yearly</option>
                                <option value="one_time">One Time</option>
                            </select>
                            <div class="invalid-feedback" id="billing_cycle_error"></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="rate" class="form-label">Rate <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="rate" name="rate" placeholder="0.00" required>
                            <div class="invalid-feedback" id="rate_error"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="unit_id" class="form-label">Unit <span class="text-danger">*</span></label>
                            <select class="form-select" id="unit_id" name="unit_id" required>
                                 <option value="" disabled selected>Select Unit</option>
                                @foreach($units as $unit)
                                    <option value="{{ $unit->id }}">{{ $unit->name }} ({{ $unit->code }})</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="unit_id_error"></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="min_quantity" class="form-label">Min Quantity</label>
                            <input type="number" class="form-control" id="min_quantity" name="min_quantity" placeholder="0">
                            <div class="invalid-feedback" id="min_quantity_error"></div>
                        </div>
                         <div class="col-md-6 mb-3">
                            <label for="max_quantity" class="form-label">Max Quantity</label>
                            <input type="number" class="form-control" id="max_quantity" name="max_quantity" placeholder="Optional">
                            <div class="invalid-feedback" id="max_quantity_error"></div>
                        </div>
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
        
        var table = $('#plans-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.plans.index') }}",
                data: function (d) {
                    d.service_id = $('#serviceFilter').val();
                    d.search_term = $('#searchFilter').val();
                }
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'name', name: 'name'},
                {data: 'service_name', name: 'service.name', orderable: false},
                {data: 'organization_name', name: 'service.organization.name', orderable: false},
                {data: 'pricing_type', name: 'pricing_type'},
                {data: 'rate', name: 'rate'},
                {data: 'billing_cycle', name: 'billing_cycle'},
                {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end'},
            ]
        });

        $('#serviceFilter').change(function(){
            table.draw();
        });

        $('#searchFilter').keyup(function(){
            table.draw();
        });

        // Show Create Modal
        $('#createNewPlan').click(function () {
            $('#saveBtn').val("create-plan");
            $('#plan_id').val('');
            $('#planForm').trigger("reset");
            $('#modalHeading').html("Add New Plan");
            $('#planModal').modal('show');
            $('.invalid-feedback').text('');
            $('.form-control, .form-select').removeClass('is-invalid');
        });

        // Show Edit Modal
        $('body').on('click', '.edit-btn', function () {
            var plan_id = $(this).data('id');
            // Fetch data
            $.get("{{ route('admin.plans.index') }}" +'/' + plan_id +'/edit', function (data) {
                $('#modalHeading').html("Edit Plan");
                $('#saveBtn').val("edit-plan");
                $('#planModal').modal('show');
                $('#plan_id').val(data.id);
                $('#service_id').val(data.service_id);
                
                // Populate translations
                if (data.name) {
                    $.each(data.name, function(code, value) {
                        $('#name_' + code).val(value);
                    });
                }

                $('#pricing_type').val(data.pricing_type);
                $('#rate').val(data.rate);
                $('#unit_id').val(data.unit_id);
                $('#billing_cycle').val(data.billing_cycle);
                $('#min_quantity').val(data.min_quantity);
                $('#max_quantity').val(data.max_quantity);

                $('.invalid-feedback').text('');
                $('.form-control, .form-select').removeClass('is-invalid');
            });
        });

        // Save (Create/Update)
        $('#saveBtn').click(function (e) {
            e.preventDefault();
            $(this).html('Sending..');
            
            var plan_id = $('#plan_id').val();
            var url = plan_id ? "{{ route('admin.plans.index') }}/" + plan_id : "{{ route('admin.plans.store') }}";
            var type = plan_id ? "PUT" : "POST";

            $.ajax({
                data: $('#planForm').serialize(),
                url: url,
                type: type,
                dataType: 'json',
                success: function (data) {
                    $('#planForm').trigger("reset");
                    $('#planModal').modal('hide');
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
            var plan_id = $(this).data("id");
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
                        url: "{{ route('admin.plans.store') }}"+'/'+plan_id,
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

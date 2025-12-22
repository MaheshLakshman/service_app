@extends('layouts.admin')

@section('header', 'Subscription Management')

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
                <select id="accountFilter" class="form-select">
                    <option value="">All Accounts</option>
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}">{{ $account->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                 <select id="statusFilter" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="paused">Paused</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="col-md-6 text-end">
                <button type="button" class="btn btn-success" id="createNewSubscription">
                    <i class="bi bi-plus-lg"></i> Add New Subscription
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0 w-100" id="subscriptions-table">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Account</th>
                        <th>Location</th>
                        <th>Plan</th>
                        <th>Status</th>
                        <th>Start Date</th>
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
<div class="modal fade" id="subscriptionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalHeading"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="subscriptionForm" name="subscriptionForm" class="form-horizontal">
                    <input type="hidden" name="id" id="subscription_id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="account_id" class="form-label">Account <span class="text-danger">*</span></label>
                            <select class="form-select" id="account_id" name="account_id" required>
                                 <option value="" disabled selected>Select Account</option>
                                @foreach($accounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="account_id_error"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="location_id" class="form-label">Location <span class="text-danger">*</span></label>
                            <select class="form-select" id="location_id" name="location_id" required>
                                <option value="">Select Account First</option>
                            </select>
                            <div class="invalid-feedback" id="location_id_error"></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="plan_id" class="form-label">Plan <span class="text-danger">*</span></label>
                            <select class="form-select" id="plan_id" name="plan_id" required>
                                <option value="" disabled selected>Select Plan</option>
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}">{{ $plan->name }} ({{ $plan->service->name }})</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="plan_id_error"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="active">Active</option>
                                <option value="paused">Paused</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                            <div class="invalid-feedback" id="status_error"></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                            <input type="text" class="form-control datepicker" id="start_date" name="start_date" required>
                            <div class="invalid-feedback" id="start_date_error"></div>
                        </div>
                         <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="text" class="form-control datepicker" id="end_date" name="end_date">
                            <div class="invalid-feedback" id="end_date_error"></div>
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(function () {
        
        // Initialize Select2
        $('#plan_id').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#subscriptionModal')
        });

         // Initialize Select2 for Account as well
        $('#account_id').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#subscriptionModal')
        });

        var table = $('#subscriptions-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.subscriptions.index') }}",
                data: function (d) {
                    d.account_id = $('#accountFilter').val();
                    d.status = $('#statusFilter').val();
                }
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'account_name', name: 'account.name', orderable: false},
                {data: 'location_name', name: 'location.name', orderable: false},
                {data: 'plan_name', name: 'plan.name', orderable: false},
                {data: 'status', name: 'status'},
                {data: 'start_date', name: 'start_date'},
                {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end'},
            ]
        });

        $('#accountFilter, #statusFilter').change(function(){
            table.draw();
        });

        function loadLocations(accountId, selectedLocationId = null) {
             if(!accountId) {
                $('#location_id').html('<option value="">Select Account First</option>');
                return;
            }
            // Use the AJAX helper we defined earlier/exists for Account locations
            $.get("{{ url('admin/ajax/accounts') }}/" + accountId + "/locations", function(data) {
                var options = '<option value="">Select Location</option>';
                $.each(data, function(key, value) {
                    var selected = (selectedLocationId == value.id) ? 'selected' : '';
                    options += '<option value="'+value.id+'" '+selected+'>'+value.name+'</option>';
                });
                $('#location_id').html(options);
            });
        }

        $('#account_id').change(function() {
            loadLocations($(this).val());
        });

        // Show Create Modal
        $('#createNewSubscription').click(function () {
            $('#saveBtn').val("create-subscription");
            $('#subscription_id').val('');
            $('#subscriptionForm').trigger("reset");
            $('#plan_id').val('').trigger('change');
            $('#account_id').val('').trigger('change');
            $('#location_id').html('<option value="">Select Account First</option>');
            $('#modalHeading').html("Add New Subscription");
            $('#subscriptionModal').modal('show');
            $('.invalid-feedback').text('');
            $('.form-control, .form-select').removeClass('is-invalid');
        });

        // Show Edit Modal
        $('body').on('click', '.edit-btn', function () {
            var subscription_id = $(this).data('id');
            // Fetch data
            $.get("{{ route('admin.subscriptions.index') }}" +'/' + subscription_id +'/edit', function (data) {
                $('#modalHeading').html("Edit Subscription");
                $('#saveBtn').val("edit-subscription");
                $('#subscriptionModal').modal('show');
                $('#subscription_id').val(data.id);
                $('#account_id').val(data.account_id).trigger('change');
                // Trigger change usually loads locations, but asynchronous. 
                // We better load locations manually with preselection or wait. 
                // Since this is async, let's call loadLocations with selection.
                loadLocations(data.account_id, data.location_id);

                $('#plan_id').val(data.plan_id).trigger('change');
                $('#status').val(data.status);
                $('#start_date').val(data.start_date);
                $('#end_date').val(data.end_date);

                $('.invalid-feedback').text('');
                $('.form-control, .form-select').removeClass('is-invalid');
            });
        });

        // Save (Create/Update)
        $('#saveBtn').click(function (e) {
            e.preventDefault();
            $(this).html('Sending..');
            
            var subscription_id = $('#subscription_id').val();
            var url = subscription_id ? "{{ route('admin.subscriptions.index') }}/" + subscription_id : "{{ route('admin.subscriptions.store') }}";
            var type = subscription_id ? "PUT" : "POST";

            $.ajax({
                data: $('#subscriptionForm').serialize(),
                url: url,
                type: type,
                dataType: 'json',
                success: function (data) {
                    $('#subscriptionForm').trigger("reset");
                    $('#subscriptionModal').modal('hide');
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
            var subscription_id = $(this).data("id");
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
                        url: "{{ route('admin.subscriptions.store') }}"+'/'+subscription_id,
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

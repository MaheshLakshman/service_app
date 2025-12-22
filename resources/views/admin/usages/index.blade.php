@extends('layouts.admin')

@section('header', 'Usage Management')

@push('styles')
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <div class="row g-3">
             <div class="col-md-6">
                <select id="accountFilter" class="form-select">
                    <option value="">All Accounts</option>
                    @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}">{{ $acc->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 text-end">
                <button type="button" class="btn btn-success" id="recordUsage">
                    <i class="bi bi-plus-lg"></i> Record Usage
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0 w-100" id="usages-table">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Account</th>
                        <th>Service</th>
                        <th>Location</th>
                        <th>Period</th>
                        <th>Quantity</th>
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
<div class="modal fade" id="usageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalHeading">Record Usage</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="usageForm" name="usageForm" class="form-horizontal">
                    <input type="hidden" name="id" id="usage_id">
                    
                    <div class="mb-3">
                        <label for="account_id" class="form-label">Account <span class="text-danger">*</span></label>
                        <select class="form-select" id="account_id" name="account_id" required>
                             <option value="" disabled selected>Select Account</option>
                            @foreach($accounts as $acc)
                                <option value="{{ $acc->id }}">{{ $acc->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Select account to find subscriptions</small>
                    </div>

                    <div class="mb-3">
                        <label for="subscription_id" class="form-label">Subscription <span class="text-danger">*</span></label>
                        <select class="form-select" id="subscription_id" name="subscription_id" required>
                            <option value="">Select Account First</option>
                        </select>
                         <div class="invalid-feedback" id="subscription_id_error"></div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="period_start" class="form-label">Period Start <span class="text-danger">*</span></label>
                            <input type="text" class="form-control datepicker" id="period_start" name="period_start" required>
                             <div class="invalid-feedback" id="period_start_error"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="period_end" class="form-label">Period End <span class="text-danger">*</span></label>
                            <input type="text" class="form-control datepicker" id="period_end" name="period_end" required>
                             <div class="invalid-feedback" id="period_end_error"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control" id="quantity" name="quantity" placeholder="0.00" required>
                         <div class="invalid-feedback" id="quantity_error"></div>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveBtn">Save Usage</button>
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
            dropdownParent: $('#usageModal')
        });

         $('#subscription_id').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#usageModal')
        });

        var table = $('#usages-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.usages.index') }}",
                data: function (d) {
                    d.account_id = $('#accountFilter').val();
                }
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'account_id', name: 'account.name', orderable: false},
                {data: 'service_id', name: 'service.name', orderable: false},
                {data: 'location_name', name: 'location.name', orderable: false},
                {data: 'period', name: 'usage_start', searchable: false},
                {data: 'quantity', name: 'quantity'},
                {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end'},
            ]
        });

        $('#accountFilter').change(function(){
            table.draw();
        });

        function loadSubscriptions(accountId) {
             if(!accountId) {
                $('#subscription_id').html('<option value="">Select Account First</option>');
                return;
            }
            $.get("{{ url('admin/ajax/accounts') }}/" + accountId + "/active-subscriptions", function(data) {
                var options = '<option value="">Select Subscription</option>';
                $.each(data, function(key, value) {
                    options += '<option value="'+value.id+'">'+value.name+'</option>';
                });
                $('#subscription_id').html(options);
            });
        }

        $('#account_id').change(function() {
            loadSubscriptions($(this).val());
        });

        // Show Create Modal
        $('#recordUsage').click(function () {
            $('#saveBtn').val("create-usage");
            $('#usage_id').val('');
            $('#usageForm').trigger("reset");
            $('#modalHeading').html("Record Usage");
            $('#account_id').val('').trigger('change');
            $('#subscription_id').html('<option value="">Select Account First</option>');
            
            $('#usageModal').modal('show');
            $('.invalid-feedback').text('');
            $('.form-control, .form-select').removeClass('is-invalid');
        });

        // Save (Create Only for now)
        $('#saveBtn').click(function (e) {
            e.preventDefault();
            $(this).html('Sending..');
            
            var url = "{{ route('admin.usages.store') }}";
            var type = "POST";

            $.ajax({
                data: $('#usageForm').serialize(),
                url: url,
                type: type,
                dataType: 'json',
                success: function (data) {
                    $('#usageForm').trigger("reset");
                    $('#usageModal').modal('hide');
                    table.draw();
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: data.success,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    $('#saveBtn').html('Save Usage');
                },
                error: function (data) {
                    console.log('Error:', data);
                    $('#saveBtn').html('Save Usage');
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
            var usage_id = $(this).data("id");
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
                        url: "{{ route('admin.usages.store') }}"+'/'+usage_id,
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

@extends('layouts.admin')

@section('header', 'Service Rules (Holidays & Absence)')

@push('styles')
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
         <div class="row">
            <div class="col-md-12 text-end">
                <button type="button" class="btn btn-success" id="createRule">
                    <i class="bi bi-plus-lg"></i> Add New Rule
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0 w-100" id="rules-table">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Service</th>
                        <th>Type</th>
                        <th>Scope</th>
                        <th>Date</th>
                        <th>Reason</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Add Modal --}}
<div class="modal fade" id="ruleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Service Rule</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="ruleForm">
                    <div class="mb-3">
                        <label class="form-label">Service <span class="text-danger">*</span></label>
                         <select class="form-select" name="service_id" required>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}">{{ $service->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                         <label class="form-label">Rule Type <span class="text-danger">*</span></label>
                         <select class="form-select" name="rule_type" required>
                            <option value="skip">Skip Billing (Holiday/Absence)</option>
                            <option value="blackout">Blackout (Service Unavailable)</option>
                            <option value="surcharge" disabled>Surcharge (Not Implemented)</option>
                        </select>
                         <small class="text-muted">Use 'Skip' to define Holidays or Custom Absences where customer won't be charged.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Scope <span class="text-danger">*</span></label>
                        <select class="form-select" id="scope_type" name="scope_type" required>
                            <option value="global">Global (e.g. Public Holiday)</option>
                            <option value="account">Specific Account (e.g. Absence)</option>
                        </select>
                    </div>

                    <div class="mb-3 d-none" id="account_div">
                        <label class="form-label">Account</label>
                         <select class="form-select" id="scope_id" name="scope_id">
                             <option value="">Select Account</option>
                             @foreach($accounts as $acc)
                                <option value="{{ $acc->id }}">{{ $acc->name }}</option>
                             @endforeach
                         </select>
                    </div>

                    <div class="mb-3">
                         <label class="form-label">Date <span class="text-danger">*</span></label>
                         <input type="text" class="form-control datepicker" name="rule_date" required>
                    </div>
                    
                    <x-translatable-input name="reason" label="Reason" required="true" />
                </form>
            </div>
             <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveBtn">Save Rule</button>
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
        $('#scope_id').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#ruleModal')
        });

        var table = $('#rules-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.service-rules.index') }}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'service_name', name: 'service.name'},
                {data: 'rule_type', name: 'rule_type'},
                {data: 'scope_type', name: 'scope_type'},
                {data: 'rule_date', name: 'rule_date'},
                {data: 'reason', name: 'reason'},
                {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end'}
            ]
        });

        $('#scope_type').change(function() {
            if($(this).val() == 'account') {
                $('#account_div').removeClass('d-none');
                $('#scope_id').prop('required', true);
            } else {
                $('#account_div').addClass('d-none');
                $('#scope_id').prop('required', false);
            }
        });

        $('#createRule').click(function(){
            $('#ruleForm').trigger('reset');
            $('#scope_id').val('').trigger('change');
            $('#ruleModal').modal('show');
        });

        $('#saveBtn').click(function (e) {
            e.preventDefault();
            $(this).html('Sending..');
            
            $.ajax({
                data: $('#ruleForm').serialize(),
                url: "{{ route('admin.service-rules.store') }}",
                type: "POST",
                dataType: 'json',
                success: function (data) {
                    $('#ruleModal').modal('hide');
                    table.draw();
                    Swal.fire('Success', data.success, 'success');
                    $('#saveBtn').html('Save Rule');
                },
                error: function (data) {
                    $('#saveBtn').html('Save Rule');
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
                        url: "{{ route('admin.service-rules.store') }}"+'/'+id,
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

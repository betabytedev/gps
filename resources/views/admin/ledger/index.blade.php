@extends('layouts.app')
@section('title','Ledger Master')

@push('style')
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<style>
    .wrap-syte {
        display: flex;
        justify-content: space-between;
    }

    .wraping {
        display: flex;
        align-items: center;
    }

    .form-check-label {
        font-size: 14px;
        color: #333;
    }

    .form-check-input:checked {
        background-color: #4E73DF;
        border-color: #4E73DF;
    }

    .permission-checkbox {
        margin-bottom: 8px;
        padding: 8px 10px;
        border-radius: 5px;
        transition: background 0.2s;
    }

    .permission-checkbox:hover {
        background: #F8F9FC;
    }

    .text-style {
        font-size: 16px;
        font-weight: 700;
        color: #033f7f;
    }

    .modal-body {
        background: #f6fbff;
    }

    .modal-header {
        background: #3c5b8f;
        color: #fff;
    }
</style>
@endpush

@section('content')

<div class="row">
    <main class="col-md-10 ms-sm-auto main-main">
        <div class="container-fluid main-dash">
<div class="main-content">
    <div class="container-fluid">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-lg-12 px-4">
                    <div class="page-header-title">
                        <div class="wrap-syte">
                            <div class="wraping">
                                <i class="ik ik-box bg-blue"></i>
                                <h5>Ledger Master</h5>
                            </div>
                            <button class="btn btn-primary" onclick="modalOpen()">Add Ledger</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="demoModal" tabindex="-1" role="dialog" aria-labelledby="demoModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="demoModalLabel">Add Ledger</h5>
                    </div>
                    <div class="modal-body">
                        <form id="ledgerForm" name="ledgerForm">
                            <div class="modal-body">
                                <div class="row">
                                    <input type="hidden" name="ledgerId" id="ledgerId">
                                    <div class="col-md-6">
                                        <div class="form-group mb-2 mr-sm-2 mb-sm-0">
                                            <label for="groups" class="form-label">Group</label>
                                            <select name="groups" id="groups" class="form-control">
                                                @if (!empty($groups))
                                                    <option value="" selected>Select Groups</option>
                                                    @foreach ($groups as $row)
                                                        <option value="{{ $row->groupCode }}">{{ $row->name }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                        <div class="text-danger" id="groups_errors"></div>
                                    </div>

                                    <div class="col-md-6" style="display: none;">
                                        <div class="form-group mb-2 mr-sm-2 mb-sm-0">
                                            <label for="ledger_code" class="form-label">Ledger Code</label>
                                            <input id="ledger_code" name="ledger_code" readonly type="text"
                                                class="form-control">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-2 mr-sm-2 mb-sm-0">
                                            <label for="ledger_name" class="form-label">Ledger Name</label>
                                            <input id="ledger_name" name="ledger_name" type="text"
                                                class="form-control">
                                            <div class="text-danger" id="ledger_name_errors"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-2 mr-sm-2 mb-sm-0">
                                            <label for="opening_amount" class="form-label">Opening Amount</label>
                                            <input id="opening_amount" name="opening_amount" type="text"
                                                class="form-control">
                                            <div class="text-danger" id="opening_amount_errors"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="type" class="form-label">Opening Type</label>
                                            <select name="type" id="type" class="form-control">
                                                <option value="" selected>Select Type</option>
                                                <option value="Dr">Dr</option>
                                                <option value="Cr">Cr</option>
                                            </select>
                                        </div>
                                        <div class="text-danger" id="type_errors"></div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Status</label>
                                            <select class="form-control select2" name="status" id="status">
                                                <option value="1">Active</option>
                                                <option value="0">Inactive</option>
                                            </select>
                                        </div>
                                        <div class="text-danger" id="status_errors"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" onclick="modalClose()">Close</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ledger Table -->
        <section class="content">
            <div class="row mt-4">
                <div class="container-fluid">
                    <div class="box">
                        <div class="box-body table-responsive">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Sr.No</th>
                                        <th>Group Code</th>
                                        <th>Ledger Name</th>
                                        <th>Ledger Code</th>
                                        <th>Opening Amt.</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!empty($ledgers))
                                        @foreach ($ledgers as $row)
                                        <tr class="text-center">
                                            <td>{{ $loop->index + 1 }}</td>
                                            <td>{{ ucwords($row->groupCode) }}</td>
                                            <td>{{ ucwords($row->name) }}</td>
                                            <td>{{ ucwords($row->ledgerCode) }}</td>
                                            <td>{{ $row->openingAmount }}</td>
                                            <td>{{ $row->openingType }}</td>
                                            <td>
                                                <span class="badge badge-pill {{ $row->status == " Active" ? 'badge-primary'
                                                    : 'badge-danger' }} mb-1">
                                                    {{ $row->status }}
                                                </span>
                                            </td>
                                            @if ($row->can_change === 'No')
                                                <td></td>
                                            @else
                                                <td>
                                                    <i class="fa fa-eye text-primary" onclick="ledgerEdit({{ $row->id }})"></i>
                                                </td>
                                            @endif
                                        </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function modalOpen(){
        $('#ledgerForm')[0].reset();
        $('#demoModal').modal('show');
    }

    function modalClose(){
        $('#ledgerForm')[0].reset();
        $('#demoModal').modal('hide');
    }

    function ledgerEdit(id) {
        let actionType = 'ledgerEdit';

        $.ajax({
            url: "{{ route('Ledger.Edit') }}",
            type: 'POST',
            data: { id: id, actionType: actionType },
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            dataType: 'json',
            success: function(res) {
                if (res.status === true) {
                    let ledgers = res.ledgers;
                    if (ledgers) {
                        $('#ledgerId').val(ledgers.id);
                        $('#groups').val(ledgers.groupCode);
                        $('#ledger_name').val(ledgers.name);
                        $('#ledger_code').val(ledgers.ledgerCode);
                        $('#opening_amount').val(ledgers.openingAmount);
                        $('#type').val(ledgers.openingType);
                        $('#status').val(ledgers.status);
                        $('#demoModal').modal('show');
                    } else {
                        $('#ledgerId').val('');
                        $('#groups').val('');
                        $('#ledger_name').val('');
                        $('#ledger_code').val('');
                        $('#opening_amount').val('');
                        $('#type').val('');
                        $('#status').val('');
                        $('#demoModal').modal('hide');
                    }
                } else {
                    toastr.error(res.message, 'Validation Error!');
                }
            },
            error: function(xhr) {
                toastr.error("Permission Unauthorized Action For This Route.", 'Error!');
                $('button[type="submit"]').html('Submit').prop('disabled', false);
            }
        });
    }

    $(document).ready(function() {
        $('#ledgerForm').validate({
            rules: {
                ledger_name: { required: true },
                type: { required: true },
                status: { required: true },
            },
            messages: {
                ledger_name: { required: 'Enter Ledger Name' },
                type: { required: 'Select Opening Type' },
                status: { required: 'Select Status' },
            },
            errorElement: 'p',
            errorPlacement: function(error, element) {
                error.addClass('text-danger');
                error.insertAfter(element);
            }
        });

        $(document).on('submit', '#ledgerForm', function(event) {
            event.preventDefault();

            if ($(this).valid()) {
                $('button[type="submit"]').prop('disabled', true);

                let formData = new FormData(this);
                let ledgerId = $('#ledgerId').val();
                let url = ledgerId ? "{{ route('Ledger.Edit') }}" : "{{ route('Ledger.Add') }}";

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    beforeSend: function () {
                        toastr.info("Processing... Please wait.", "Info");
                        $('button[type="submit"]').html('Loading...').prop('disabled', true);
                        $('.validation-error').remove();
                        $('.is-invalid').removeClass('is-invalid');
                    },
                    dataType: 'json',
                    success: function(res) {
                        $('button[type="submit"]').html('Submit').prop('disabled', false);
                        if (res.status === true) {
                            toastr.success(res.message, "Success!");
                            setTimeout(() => {
                                $('#ledgerForm')[0].reset();
                                $('#demoModal').modal('hide');
                                window.location.href = "{{ route('Master.Ledger.Index') }}";
                            }, 1000);
                        } else {
                            let errors = res.errors || {};
                            $('.validation-error').remove();
                            $('.is-invalid').removeClass('is-invalid');

                            $.each(errors, function(field, messages) {
                                let input = $('[name="' + field + '"]');
                                input.addClass('is-invalid');

                                if (input.next('.validation-error').length === 0) {
                                    input.after('<p class="text-danger validation-error">' + messages[0] + '</p>');
                                }
                            });

                            toastr.error(res.message, "Validation Error!");
                        }
                    },
                    error: function(xhr) {
                        toastr.error("Permission Unauthorized Action For This Route.", "Error!");
                        $('button[type="submit"]').html('Submit').prop('disabled', false);
                    }
                });
            }
        });
    });
</script>
@endpush

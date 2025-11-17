@extends('layouts.app')
@section('title','Group Master')
@push('style')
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
<!-- jQuery Core -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- jQuery Validation Plugin -->
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

<!-- Toastr -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
toastr.options = {
    "closeButton": true,
    "debug": false,
    "newestOnTop": true,
    "progressBar": true,
    "positionClass": "toast-top-right",
    "preventDuplicates": true,
    "onclick": null,
    "showDuration": "300",
    "hideDuration": "1000",
    "timeOut": "3000",
    "extendedTimeOut": "1000",
    "showEasing": "swing",
    "hideEasing": "linear",
    "showMethod": "fadeIn",
    "hideMethod": "fadeOut"
};
</script>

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
                                <h5>Group Master</h5>
                            </div>
                            <button class="btn btn-primary" onclick="modalOpen()">Add Group</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="demoModal" tabindex="-1" role="dialog" aria-labelledby="demoModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="demoModalLabel">Add Group</h5>
                    </div>
                    <div class="modal-body">
                        <form id="groupForm" name="groupForm">
                            <div class="modal-body">
                                <div class="row">
                                    <input type="hidden" name="groupId" id="groupId">
                                    <div class="col-md-6">
                                        <div class="form-group mb-2 mr-sm-2 mb-sm-0">
                                            <label for="group_name" class="form-label">Group Name</label>
                                            <input id="group_name" name="group_name" type="text" class="form-control ">
                                        </div>
                                        <div class="text-danger" id="group_name_errors"></div>
                                    </div>

                                    <div class="col-md-6" style="display: none;">
                                        <div class="form-group mb-2 mr-sm-2 mb-sm-0">
                                            <label for="grouCode" class="form-label">Group Code</label>
                                            <input id="grouCode" name="grouCode" readonly type="text" class="form-control ">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Group Type</label>
                                            <select class="form-control select2" name="groupType" id="groupType">
                                                <option value="" selected>Select Group Type</option>
                                                <option value="Liability">Liability</option>
                                                <option value="Asset">Asset</option>
                                                <option value="Expenditure">Expenditure</option>
                                                <option value="Income">Income</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="text-danger" id="groupType_errors"></div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Status</label>
                                            <select class="form-control select2" name="status" id="status">
                                                <option value="1">Active</option>
                                                <option value="0">Inactive</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="text-danger" id="status_errors"></div>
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

    <section class="content">
        <div class="row mt-4">
            <div class="container-fluid">
                <div class="box">
                    <div class="box-body table-responsive">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Sr.No</th>
                                    <th>Group Name</th>
                                    <th>Group Code</th>
                                    <th>Group Type</th>
                                    <th>Status</th>
                                    <th>Edit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($groups))
                                    @foreach ($groups as $row)
                                        <tr class="text-center">
                                            <td>{{ $loop->index + 1 }}</td>
                                            <td>{{ ucwords($row->name) }}</td>
                                            <td>{{ $row->groupCode }}</td>
                                            <td>{{ $row->type }}</td>
                                            <td>
                                                <span
                                                    class="badge badge-pill {{ $row->status == 'Active' ? 'badge-primary' : 'badge-danger' }} mb-1">
                                                    {{ $row->status }}
                                                </span>
                                            </td>
                                            @if ($row->can_change === "No")
                                                <td></td>
                                            @else
                                                <td>
                                                    <i class="fa fa-eye text-primary"
                                                        onclick="groupEdit({{ $row->id }})"></i>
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
<script>
    function modalOpen(){
        $('#groupForm')[0].reset();
        $('#demoModal').modal('show');
    }

    function modalClose(){
        $('#groupForm')[0].reset();
        $('#demoModal').modal('hide');
    }

    function groupEdit(id) {
        let actionType = 'groupEdit';
        $.ajax({
            url: "{{ route('Group.Edit') }}",
            type: 'POST',
            data: {id: id, actionType: actionType},
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            dataType: 'json',
            success: function(res) {
                if (res.status === true) {
                    let checkGroup = res.checkGroup;
                    if (checkGroup) {
                        $('#groupId').val(checkGroup.id);
                        $('#group_name').val(checkGroup.name);
                        $('#grouCode').val(checkGroup.groupCode);
                        $('#groupType').val(checkGroup.type);
                        $('#status').val(checkGroup.status);
                        $('#demoModal').modal('show');
                    } else {
                        $('#groupForm')[0].reset();
                        $('#demoModal').modal('hide');
                    }
                } else {
                    toastr.error(res.message || 'Something went wrong!');
                    $('button[type="submit"]').prop('disabled', false);
                }
            },
            error: function(xhr) {
                toastr.error("An unexpected error occurred.");
            }
        });
    }

    $(document).ready(function() {
        $('#groupForm').validate({
            rules: {
                group_name: { required: true },
                groupType: { required: true },
                status: { required: true },
            },
            messages: {
                group_name: { required: 'Enter Group Name' },
                groupType: { required: 'Select Group Type' },
                status: { required: 'Select Status' },
            },
            errorElement: 'p',
            errorPlacement: function(error, element) {
                error.addClass('text-danger');
                error.insertAfter(element);
            }
        });

        $(document).on('submit', '#groupForm', function(event) {
            event.preventDefault();

            if ($(this).valid()) {
                $('button[type="submit"]').prop('disabled', true);

                let formData = new FormData(this);
                let groupId = $('#groupId').val();
                let url = groupId ? "{{ route('Group.Edit') }}" : "{{ route('Group.Add') }}";

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    beforeSend: function () {
                        toastr.info("Processing... Please wait.");
                        $('button[type="submit"]').html('Loading...').prop('disabled', true);
                        $('.validation-error').remove();
                        $('.is-invalid').removeClass('is-invalid');
                    },
                    dataType: 'json',
                    success: function(res) {
                        $('button[type="submit"]').html('Submit').prop('disabled', false);
                        if (res.status === true) {
                            toastr.success(res.message);
                            setTimeout(() => {
                                $('#groupForm')[0].reset();
                                $('#demoModal').modal('hide');
                                window.location.href = "{{ route('Master.Group.Index') }}";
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
                            toastr.error(res.message || 'Validation error!');
                        }
                    },
                    error: function(xhr) {
                        toastr.error("An unexpected error occurred.");
                        $('button[type="submit"]').html('Submit').prop('disabled', false);
                    }
                });
            }
        });
    });
</script>
@endpush

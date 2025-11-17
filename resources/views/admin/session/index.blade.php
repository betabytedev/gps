@extends('layouts.app')
@section('title', 'Session Master')

@push('style')
<!-- ✅ jQuery UI CSS for Datepicker -->
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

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
                                <h5>Session Master</h5>
                            </div>
                            <button class="btn btn-primary" onclick="modalOpen()">Add Session</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="demoModal" tabindex="-1" role="dialog" aria-labelledby="demoModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="demoModalLabel">Add Session</h5>
                    </div>
                    <div class="modal-body">
                        <form id="sessionForm" name="sessionForm">
                            <div class="modal-body">
                                <div class="row">
                                    <input type="hidden" name="sessionid" id="sessionid" value="">

                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label>Session Start Date</label>
                                            <input type="text" class="form-control datepicker" id="start_date" name="start_date" placeholder="Enter Start Date">
                                            <div class="text-danger" id="start_date_errors"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label>Session End Date</label>
                                            <input type="text" class="form-control datepicker" id="end_date" name="end_date" placeholder="Enter End Date" readonly>
                                            <div class="text-danger" id="end_date_errors"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Audit Performed</label>
                                            <select class="form-control select2" name="audit_perform" id="audit_perform">
                                                <option value="No">No</option>
                                                <option value="Yes">Yes</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select class="form-control select2" name="status" id="status">
                                                <option value="1">Active</option>
                                                <option value="0">Inactive</option>
                                            </select>
                                        </div>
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


        <section class="content">
            <div class="row mt-4">
                <div class="container-fluid">
                    <div class="box">
                        <div class="box-body table-responsive">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Sr.No</th>
                                        <th>Session Start Date</th>
                                        <th>Session End Date</th>
                                        <th>Audit Perform</th>
                                        <th>Status</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!empty($sessions))
                                        @foreach ($sessions as $row)
                                            <tr class="text-center">
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ \Carbon\Carbon::parse($row->startDate)->format('d-m-Y') }}</td>
                                                <td>{{ \Carbon\Carbon::parse($row->endDate)->format('d-m-Y') }}</td>
                                                <td>{{ $row->auditPerformed }}</td>
                                                <td>
                                                    <span class="badge badge-pill {{ $row->status == 'Active' ? 'badge-primary' : 'badge-danger' }}">
                                                        {{ $row->status }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <i class="fa fa-eye text-primary" onclick="editsession({{ $row->id }})"></i>
                                                </td>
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
<!-- ✅ Ensure correct load order -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function modalOpen() {
    $('#sessionForm')[0].reset();
    $('#demoModal').modal('show');
}

function modalClose() {
    $('#sessionForm')[0].reset();
    $('#demoModal').modal('hide');
}

$(document).ready(function() {

    // ✅ Initialize datepicker safely
    $(".datepicker").datepicker({
        dateFormat: "dd-mm-yy",
        changeMonth: true,
        changeYear: true
    });

    // ✅ Automatically set end date as 31 March of next year
    $('#start_date').on('change', function() {
        let start = $(this).val();
        let parts = start.split('-'); // dd-mm-yyyy
        if (parts.length === 3) {
            let year = parseInt(parts[2]);
            $('#end_date').val('31-03-' + (year + 1));
        }
    });

    // ✅ jQuery Validation
    $('#sessionForm').validate({
        rules: {
            start_date: { required: true },
            end_date: { required: true },
            status: { required: true },
            audit_perform: { required: true }
        },
        messages: {
            start_date: { required: 'Enter Session Start Date' },
            end_date: { required: 'Enter Session End Date' },
            status: { required: 'Select Status' },
            audit_perform: { required: 'Select Audit Status' }
        },
        errorElement: 'p',
        errorClass: 'text-danger'
    });

    // ✅ Submit via AJAX
    $(document).on('submit', '#sessionForm', function(e) {
        e.preventDefault();
        if (!$(this).valid()) return;

        let formData = new FormData(this);
        let url = $('#sessionid').val() ? "{{ route('Session.Edit') }}" : "{{ route('Session.Add') }}";

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            contentType: false,
            processData: false,
            beforeSend: function() {
                Swal.fire({
                    title: "Processing...",
                    text: "Please wait...",
                    icon: "info",
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
            },
            success: function(res) {
                Swal.close();
                if (res.status) {
                    Swal.fire({ title: "Success!", text: res.message, icon: "success", timer: 2000, showConfirmButton: false });
                    setTimeout(() => location.reload(), 2000);
                } else {
                    Swal.fire({ title: "Error!", text: res.message, icon: "error" });
                }
            },
            error: function() {
                Swal.fire({ title: "Error!", text: "Something went wrong!", icon: "error" });
            }
        });
    });
});
function formatDate(dateString) {
    const date = new Date(dateString);
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0'); // Month is 0-indexed
    const year = date.getFullYear();
    return `${day}-${month}-${year}`; // format: DD-MM-YYYY
}
    function editsession(id) {
        let actionType = 'sessionEdit';

        $.ajax({
            url: "{{ route('Session.Edit') }}",
            type: 'POST',
            data: {
                id: id,
                actionType: actionType
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: 'json',
            success: function(res) {
                if (res.status === true) {
                    let sessions = res.sessions;
                    if (sessions) {
                        $('#sessionid').val(sessions.id);
                        $('#start_date').val(formatDate(sessions.startDate));
                        $('#end_date').val(formatDate(sessions.endDate));
                        $('#status').val(sessions.status);
                        $('#audit_perform').val(sessions.auditPerformed);
                        $('#demoModal').modal('show');

                    } else {
                        $('#sessionid').val('');
                        $('#start_date').val('');
                        $('#end_date').val('');
                        $('#status').val('');
                        $('#audit_perform').val('');
                        $('#demoModal').modal('show');
                    }
                } else {
                    Swal.fire({
                        title: "Error!",
                        text: res.message || 'Something went wrong!',
                        icon: "error",
                        showConfirmButton: true,
                        timerProgressBar: true
                    });
                    $('button[type="submit"]').prop('disabled', false);
                }
            },
            error: function(xhr) {
                Swal.fire({
                    title: "Error..!",
                    text: "Permission Unauthorized Action For This Route.",
                    icon: "error",
                    showConfirmButton: true
                });
            }
        });
    }

</script>
@endpush

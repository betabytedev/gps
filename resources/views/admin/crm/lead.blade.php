@extends('layouts.app')
@section('title', 'CRM Dashboard')

@section('content')

<style>
    div.dt-container .dt-paging .dt-paging-button.current,
    div.dt-container .dt-paging .dt-paging-button.current:hover {
        color: #fff !important;
        background: #132A56 !important;
        font-weight: 700 !important;
    }
    .no-caret::after {
        display: none !important;
        }

    /* keep button background transparent on hover */
    .btn-outline-secondary:hover,
    .btn-outline-secondary:focus,
    .btn-outline-secondary:active {
            background-color: transparent !important;
            color: inherit !important;
            border-color: transparent !important;
            box-shadow: none !important;
        }
        button#leadActions {
            border: none;
        }
</style>

<!-- Main content -->
<div class="row">
    <main class="col-md-10 ms-sm-auto main-main">

        <div class="container-fluid main-dash">

            <div class="d-flex flex-wrap justify-content-between align-items-center my-3">
                <h2 class="Add-heding mb-2 mb-md-0">Lead Management</h2>

                <!-- Add Global Button -->
                <button class="btn btn-primary" type="button" data-bs-toggle="modal"
                        data-bs-target="#leadModal" id="add-new-record-btn">
                    Add
                </button>
            </div>

                    <div class="table-responsive">
                        <table  id="myTable" class="display">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Company</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Owner</th>
                                    <th>Stage</th>
                                    <th>Expected Value</th>
                                    <th>Follow Up</th>
                                    <th>Source</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($leads as $lead)
                                <tr data-id="{{ $lead->id }}"
                                    data-name="{{ $lead->name }}"
                                    data-company="{{ $lead->company }}"
                                    data-email="{{ $lead->email }}"
                                    data-phone="{{ $lead->phone }}"
                                    data-employee_id="{{ $lead->employee_id }}"
                                    data-stage_id="{{ $lead->stage_id }}"
                                    data-expected_value="{{ $lead->expected_value }}"
                                    data-follow_up_on="{{ $lead->follow_up_on }}"
                                    data-source="{{ $lead->source }}"
                                    data-notes="{{ $lead->notes }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $lead->name }}</td>
                                    <td>{{ $lead->company }}</td>
                                    <td>{{ $lead->email }}</td>
                                    <td>{{ $lead->phone }}</td>
                                    <td>{{ $lead->employee->name ?? '-' }}</td>
                                    <td>{{ $lead->stage->name ?? '-' }}</td>
                                    <td>{{ $lead->expected_value ? '₹'.number_format($lead->expected_value,2) : '-' }}</td>
                                    <td>{{ $lead->follow_up_on ?? '-' }}</td>
                                    <td>{{ $lead->source ?? '-' }}</td>
                                    <td>
                                        <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-secondary no-caret dropdown-toggle" type="button" id="leadActions"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fa fa-ellipsis-v"></i> <!-- vertical 3 dots -->
                                                    </button>
                                            <ul class="dropdown-menu" aria-labelledby="leadActions">
                                            <li><a class="dropdown-item edit-lead" href="#">Edit</a></li>
                                            <li><a class="dropdown-item delete-lead" href="#">Delete</a></li>
                                            <li><a class="dropdown-item send-email" href="#">Send Email</a></li>
                                            @if(is_null($lead->converted_at)) <!-- Only show if not converted -->
                                                <li><a class="dropdown-item convert-lead" href="#">Convert</a></li>
                                            @endif

                                            </ul>
                                        </div>
                                        </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
            <div class="modal fade" id="leadModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <form id="lead-form">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Add Lead</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="id" id="lead_id" />
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="form-label">Name</label>
                                        <input type="text" name="name" id="name" class="form-control" required />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Company</label>
                                        <input type="text" name="company" id="company" class="form-control" />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" id="email" class="form-control" />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Phone</label>
                                        <input type="text" name="phone" id="phone" class="form-control" />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Owner</label>
                                        <select name="employee_id" id="employee_id" class="form-select">
                                            <option value="">Unassigned</option>
                                            @foreach($employees as $emp)
                                                <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Stage</label>
                                        <select name="stage_id" id="stage_id" class="form-select">
                                            <option value="">--</option>
                                            @foreach($stages as $st)
                                                <option value="{{ $st->id }}">{{ $st->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Expected Value</label>
                                        <input type="number" step="0.01" name="expected_value" id="expected_value" class="form-control" />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Follow Up On</label>
                                        <input type="date" name="follow_up_on" id="follow_up_on" class="form-control" />
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Source</label>
                                        <input type="text" name="source" id="source" class="form-control" />
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Notes</label>
                                        <textarea name="notes" id="notes" class="form-control"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" id="save-btn">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script>
                $(function(){
                    $('#add-new-record-btn').on('click', function(){
                        resetLeadForm();
                        $('#leadModal .modal-title').text('Add Lead');
                        $('#save-btn').text('Save');
                    });

                    $(document).on('click', '.edit-lead', function(){
                        const tr = $(this).closest('tr');
                        $('#lead_id').val(tr.data('id'));
                        $('#name').val(tr.data('name'));
                        $('#company').val(tr.data('company'));
                        $('#email').val(tr.data('email'));
                        $('#phone').val(tr.data('phone'));
                        $('#employee_id').val(tr.data('employee_id'));
                        $('#stage_id').val(tr.data('stage_id'));
                        $('#expected_value').val(tr.data('expected_value'));
                        $('#follow_up_on').val(tr.data('follow_up_on'));
                        $('#source').val(tr.data('source'));
                        $('#notes').val(tr.data('notes'));
                        $('#leadModal .modal-title').text('Edit Lead');
                        $('#save-btn').text('Update');
                        $('#leadModal').modal('show');
                    });

                    $(document).on('click', '.delete-lead', function(){
                        if(!confirm('Delete this lead?')) return;
                        const id = $(this).closest('tr').data('id');
                        $.post(
                            "{{ route('CRM.deleteLead') }}",
                            { _token: "{{ csrf_token() }}", id },
                            function(res){ if(res.success){ location.reload(); } }
                        );
                    });

                    $(document).on('click', '.send-email', function(){
                        const tr = $(this).closest('tr');
                        $('#send_lead_id').val(tr.data('id'));
                        $('#sendEmailModal').modal('show');
                    });

                    $(document).on('click', '.convert-lead', function(){
                        const tr = $(this).closest('tr');
                        $('#convert_lead_id').val(tr.data('id'));
                        $('#deal_name').val(tr.data('company') ? (tr.data('company') + ' Deal') : (tr.data('name') + ' Deal'));
                        $('#deal_amount').val(tr.data('expected_value'));
                        $('#convertModal').modal('show');
                    });

                    $('#lead-form').on('submit', function(e){
                        e.preventDefault();
                        const hasId = $('#lead_id').val() !== '';
                        const url = hasId ? "{{ route('CRM.updateLead') }}" : "{{ route('CRM.storeLead') }}";
                        $.ajax({
                            url,
                            method: 'POST',
                            data: $(this).serialize(),
                            success: function(res){
                                if(res.success){ $('#leadModal').modal('hide'); location.reload(); }
                            },
                            error: function(xhr){
                                alert('Validation failed');
                            }
                        });
                    });

                    function resetLeadForm(){
                        $('#lead-form')[0].reset();
                        $('#lead_id').val('');
                    }
                });
            </script>

            <div class="modal fade" id="sendEmailModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form id="send-email-form">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Send Email to Lead</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="lead_id" id="send_lead_id" />
                                <div class="mb-2">
                                    <label class="form-label">Template</label>
                                    <select class="form-select" name="email_template_id" id="email_template_id" required>
                                        <option value="">Select Template</option>
                                        @foreach($templates as $tpl)
                                            <option value="{{ $tpl->id }}">{{ $tpl->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">Send</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="convertModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form id="convert-form">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Convert Lead</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="lead_id" id="convert_lead_id" />
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" value="1" id="create_deal" name="create_deal" checked>
                                    <label class="form-check-label" for="create_deal">Create Deal</label>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Deal Name</label>
                                    <input type="text" class="form-control" id="deal_name" name="deal_name" />
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Deal Amount</label>
                                    <input type="number" step="0.01" class="form-control" id="deal_amount" name="deal_amount" />
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Close Date</label>
                                    <input type="date" class="form-control" id="close_date" name="close_date" />
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-dark">Convert</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <script>
                $(function(){
                    $('#convert-form').on('submit', function(e){
                        e.preventDefault();
                        $.post(
                            "{{ route('CRM.convertLead') }}",
                            $(this).serialize(),
                            function(res){
                                if(res.success){
                                    toastr.success('Converted successfully');
                                    $('#convertModal').modal('hide');
                                    location.reload();
                                }
                            }
                        ).fail(function(){ toastr.error('Conversion failed'); });
                    });
                });
            </script>

            <script>
                $(function(){
                    $('#send-email-form').on('submit', function(e){
                        e.preventDefault();
                        $.post(
                            "{{ route('CRM.Lead.SendEmail') }}",
                            $(this).serialize(),
                            function(res){
                                toastr.success(res.message || ('Status: ' + res.status));
                                if(res.success){ $('#sendEmailModal').modal('hide'); }
                            }
                        ).fail(function(xhr){ toastr.error('Failed to send'); });
                    });
                });
            </script>

@endsection

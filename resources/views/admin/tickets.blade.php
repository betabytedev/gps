@extends('layouts.app')
@section('title', 'Tickets')

@section('content')
<style>
    div.dt-container .dt-paging .dt-paging-button.current,
    div.dt-container .dt-paging .dt-paging-button.current:hover {
        color: #fff !important;
        background: #132A56 !important;
        font-weight: 700 !important;
    }
</style>

<div class="row">
    <main class="col-md-10 ms-sm-auto main-main">
        <div class="container-fluid main-dash">
            <div class="container mt-4">
                <h4 class="mb-4">Ticket Management</h4>

                {{-- Add Ticket Button --}}
                <button id="showFormBtn" class="btn btn-primary mb-3">Add Ticket</button>

                {{-- Ticket Form (hidden by default) --}}
                <form id="ticketForm" style="display:none;">
                    @csrf
                    <input type="hidden" name="ticket_id">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label>Customer</label>
                            <select name="customer_id" class="form-control">
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Priority</label>
                            <select name="priority" class="form-control">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Assign To</label>
                            <select name="assigned_to" class="form-control">
                                <option value="">--None--</option>
                                @foreach($agents as $agent)
                                    <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Subject</label>
                        <input type="text" name="subject" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>

                    <button type="submit" class="btn btn-success">Save Ticket</button>
                    <button type="button" id="cancelFormBtn" class="btn btn-secondary">Cancel</button>
                </form>



                {{-- Tickets Table --}}


            <div class="table-responsive">
                <table id="myTable" class="display">
                    <thead>
                        <tr>
                            <th>Ticket No</th>
                            <th>Customer</th>
                            <th>Subject</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Assigned To</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>

                {{-- Modal for comments --}}
                <div id="commentsModal" style="display:none;">
                    <h5>Comments</h5>
                    <div id="commentsList" style="max-height:200px; overflow-y:auto; border:1px solid #ccc; padding:10px;"></div>
                    <textarea id="newComment" class="form-control mt-2" placeholder="Add comment"></textarea>
                    <button id="addCommentBtn" class="btn btn-success mt-2">Add Comment</button>
                </div>
            </div>
        {{-- </div>
    </main>
</div> --}}

<script>
$(document).ready(function(){

    // Show Ticket Form
    $('#showFormBtn').click(function(){
        $('#ticketForm').slideDown();
        $(this).hide();
    });

    // Cancel Form
    $('#cancelFormBtn').click(function(){
        $('#ticketForm').slideUp();
        $('#showFormBtn').show();
        $('#ticketForm')[0].reset();
        $('input[name=ticket_id]').val('');
    });

    // Load Tickets
    function loadTickets(){
        $.get("{{ route('tickets.formdata') }}", function(response){
            if(response.success){
                let rows = '';
                $.each(response.data, function(i, t){
                    rows += `<tr>
                        <td>${t.ticket_number}</td>
                        <td>${t.customer?.name ?? 'N/A'}</td>
                        <td>${t.subject}</td>
                        <td>${t.priority}</td>
                        <td>${t.status}</td>
                        <td>${t.assignee?.name ?? '-'}</td>
                        <td>
                            <button class="btn btn-sm btn-info edit-btn" data-id="${t.id}">Edit</button>
                            <button class="btn btn-sm btn-warning comment-btn" data-id="${t.id}">Comments</button>
                            <button class="btn btn-sm btn-danger delete-btn" data-id="${t.id}">Delete</button>
                        </td>
                    </tr>`;
                });
                    $('#myTable').DataTable().destroy();
                    $('#myTable tbody').html(rows);
                    $('#myTable').DataTable();
            }
        });
    }
    loadTickets();

    // Save Ticket
    $('#ticketForm').submit(function(e){
        e.preventDefault();
        $.post("{{ route('tickets.store') }}", $(this).serialize(), function(res){
            if(res.success){
                toastr.success(res.message);
                $('#ticketForm')[0].reset();
                $('input[name=ticket_id]').val('');
                $('#ticketForm').slideUp();
                $('#showFormBtn').show();
                loadTickets();
            } else {
                toastr.error(res.message);
            }
        });
    });

    // Edit Ticket
    $(document).on('click','.edit-btn', function(){
        let id = $(this).data('id');
        $.get(`{{ url('admin/tickets/formdata') }}`, function(response){
            let ticket = response.data.find(t=>t.id==id);
            if(ticket){
                $('#ticketForm').slideDown();
                $('#showFormBtn').hide();
                $('input[name=ticket_id]').val(ticket.id);
                $('select[name=customer_id]').val(ticket.customer_id);
                $('select[name=priority]').val(ticket.priority);
                $('select[name=assigned_to]').val(ticket.assigned_to);
                $('input[name=subject]').val(ticket.subject);
                $('textarea[name=description]').val(ticket.description);
            }
        });
    });

    // Delete Ticket
    $(document).on('click','.delete-btn', function(){
        if(confirm('Are you sure?')){
            let id = $(this).data('id');
            $.ajax({
                url:`tickets/${id}/delete`,
                method:'DELETE',
                data:{_token:"{{ csrf_token() }}"},
                success:function(res){
                    if(res.success){
                        toastr.success(res.message);
                        loadTickets();
                    } else toastr.error(res.message);
                }
            });
        }
    });

    // Show Comments
    let currentTicket = null;
    $(document).on('click','.comment-btn', function(){
        currentTicket = $(this).data('id');
        $('#commentsModal').show();
        loadComments(currentTicket);
    });

    function loadComments(ticket_id){
        $.get(`tickets/${ticket_id}/comments`, function(res){
            if(res.success){
                let html = '';
                $.each(res.data, function(i,c){
                    html += `<p><strong>${c.user?.name ?? 'System'}:</strong> ${c.comment}</p>`;
                });
                $('#commentsList').html(html);
            }
        });
    }

    // Add Comment
    $('#addCommentBtn').click(function(){
        let comment = $('#newComment').val();
        if(!comment) return toastr.error('Comment required');
        $.post("{{ route('tickets.add_comment') }}", {ticket_id:currentTicket, comment:comment,_token:"{{ csrf_token() }}"}, function(res){
            if(res.success){
                toastr.success(res.message);
                $('#newComment').val('');
                loadComments(currentTicket);
            } else toastr.error(res.message);
        });
    });

});
</script>
@endsection

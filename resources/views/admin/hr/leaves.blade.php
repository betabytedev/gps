@extends('layouts.app')
@section('title', 'Leave - Employee')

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
            <div class="container-fluid mt-4">

                <h2 class="Add-heding">Leave Request</h2>

                <form id="leaveForm">
                    <select name="type">
                        <option value="Sick">Sick</option>
                        <option value="Casual">Casual</option>
                        <option value="Earned">Earned</option>
                    </select>
                    <input type="date" name="start_date" required>
                    <input type="date" name="end_date" required>
                    <input type="text" name="reason" placeholder="Reason">
                    <button type="submit">Request Leave</button>
                </form>

                <h2 class="Add-heding mt-4">All Leaves</h2>

                <div class="table-responsive">
                    <table id="myTable" class="display">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Employee</th>
                                <th>Type</th>
                                <th>Dates</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="mylist"></tbody>
                    </table>
                </div>

                {{-- ✅ Toastr JS --}}
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
                <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

                <script>
                const APP_URL = "{{ config('app.url') }}";

                $.ajaxSetup({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                });

                // ✅ Fetch all leaves
        function fetchLeaves() {
    $.ajax({
        url: `${APP_URL}/admin/leaves/fetch`,
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            if ($.fn.DataTable.isDataTable('#myTable')) $('#myTable').DataTable().destroy();

            $('#mylist').empty();

            $('#myTable').DataTable({
                data: data,
                columns: [
                    { data: 'id' },
                    { data: 'employee.name', defaultContent: 'N/A' },
                    { data: 'type' },
                    { data: null, render: row => `${row.start_date} to ${row.end_date}` },
                    { data: 'status' },
                    {
                        data: null,
                        render: function(row) {
                            // Only show buttons if Super Admin AND Pending
                            @if (Auth::guard('employee')->user()->role->name === 'Super Admin')
                                if (row.status === 'Pending') {
                                    return `
                                        <button class="approve btn btn-success btn-sm" data-id="${row.id}">Approve</button>
                                        <button class="reject btn btn-danger btn-sm" data-id="${row.id}">Reject</button>
                                    `;
                                }
                            @endif
                            return '';
                        }
                    }
                ],
                language: {
                    emptyTable: "No leave requests found"
                }
            });
        },
        error: function(xhr) {
            toastr.error('Error fetching leaves.');
            console.error('Error fetching leaves:', xhr.responseText);
        }
    });
}


                fetchLeaves();

                // ✅ Submit leave
                $('#leaveForm').submit(function(e) {
                    e.preventDefault();
                    $.ajax({
                        url: `${APP_URL}/admin/leaves/store`,
                        type: 'POST',
                        data: $(this).serialize(),
                        success: function(res) {
                            toastr.success(res.message);
                            $('#leaveForm')[0].reset();
                            fetchLeaves();
                        },
                        error: function(xhr) {
                            toastr.error('Error submitting leave.');
                            console.error(xhr.responseText);
                        }
                    });
                });

                // ✅ Approve leave
                $(document).on('click', '.approve', function() {
                    let id = $(this).data('id');
                    $.ajax({
                        url: `${APP_URL}/admin/leaves/${id}/approve`,
                        type: 'PATCH',
                        success: function(res) {
                            toastr.success(res.message);
                            fetchLeaves();
                        },
                        error: function(xhr) {
                            toastr.error('Error approving leave.');
                            console.error(xhr.responseText);
                        }
                    });
                });

                // ✅ Reject leave
                $(document).on('click', '.reject', function() {
                    let id = $(this).data('id');
                    $.ajax({
                        url: `${APP_URL}/admin/leaves/${id}/reject`,
                        type: 'PATCH',
                        success: function(res) {
                            toastr.warning(res.message);
                            fetchLeaves();
                        },
                        error: function(xhr) {
                            toastr.error('Error rejecting leave.');
                            console.error(xhr.responseText);
                        }
                    });
                });
                </script>
@endsection

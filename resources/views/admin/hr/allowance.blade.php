@extends('layouts.app')
@section('title', 'Allowance - Employee')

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

                <h2 class="Add-heding">Allowance Request</h2>

                <form id="allowanceForm">
                    <div class="row mb-3">
                    <div class="col-md-3">
                    <select name="type" required class="form-control">
                        <option value="">Select Type</option>
                        <option value="Petrol">Petrol</option>
                        <option value="Travel">Travel</option>
                        <option value="Office Expense">Office Expense</option>
                    </select>
                    </div>
                      <div class="col-md-3">
                    <input type="number" name="amount" step="0.01" placeholder="Amount" class="form-control" required>
                      </div>
                    <div class="col-md-3">
                    <input type="text" name="description" class="form-control" placeholder="Description">
                    </div>
                    <div class="col-md-3">
                    <button type="submit" class="btn btn-primary mb-3" >Request Allowance</button>
                    </div>
                    </div>
                </form>

                <h2 class="Add-heding mt-4">All Allowances</h2>

                <div class="table-responsive">
                    <table id="myTable" class="display">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Employee</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Description</th>
                                <th>Requested At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="mylist"></tbody>
                    </table>
                </div>

                {{-- ✅ Toastr JS --}}
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
                <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
                <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
                <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

                <script>
                const APP_URL = "{{ config('app.url') }}";

                $.ajaxSetup({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                });

                // ✅ Fetch All Allowances
                function fetchAllowances() {
                    $.ajax({
                        url: `${APP_URL}/admin/allowances/fetch`,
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
                                    { data: 'amount' },
                                    { data: 'status' },
                                    { data: 'description', defaultContent: '-' },
                                    { data: 'created_at', render: row => new Date(row).toLocaleDateString() },
                                    {
                                        data: null,
                                        render: function(row) {
                                            // Show buttons conditionally
                                            let buttons = '';

                                            // 🧑 Employee: delete pending
                                            @if (Auth::guard('employee')->user()->role->name !== 'Super Admin')
                                                if (row.status === 'pending') {
                                                    buttons += `<button class="delete btn btn-danger btn-sm" data-id="${row.id}">Delete</button>`;
                                                }
                                            @endif

                                            // 👑 Super Admin: approve / reject
                                            @if (Auth::guard('employee')->user()->role->name === 'Super Admin')
                                                if (row.status === 'pending') {
                                                    buttons += `
                                                        <button class="approve btn btn-success btn-sm" data-id="${row.id}">Approve</button>
                                                        <button class="reject btn btn-danger btn-sm" data-id="${row.id}">Reject</button>
                                                    `;
                                                }
                                            @endif

                                            return buttons;
                                        }
                                    }
                                ],
                                language: {
                                    emptyTable: "No allowance requests found"
                                }
                            });
                        },
                        error: function(xhr) {
                            toastr.error('Error fetching allowances.');
                            console.error('Error fetching allowances:', xhr.responseText);
                        }
                    });
                }

                fetchAllowances();

                // ✅ Submit Allowance
                $('#allowanceForm').submit(function(e) {
                    e.preventDefault();
                    $.ajax({
                        url: `${APP_URL}/admin/allowances/store`,
                        type: 'POST',
                        data: $(this).serialize(),
                        success: function(res) {
                            toastr.success(res.message ?? 'Allowance request submitted.');
                            $('#allowanceForm')[0].reset();
                            fetchAllowances();
                        },
                        error: function(xhr) {
                            toastr.error('Error submitting allowance.');
                            console.error(xhr.responseText);
                        }
                    });
                });

                // ✅ Approve Allowance
                $(document).on('click', '.approve', function() {
                    let id = $(this).data('id');
                    $.ajax({
                        url: `${APP_URL}/admin/allowances/${id}/approve`,
                        type: 'PATCH',
                        success: function(res) {
                            toastr.success(res.message ?? 'Allowance approved.');
                            fetchAllowances();
                        },
                        error: function(xhr) {
                            toastr.error('Error approving allowance.');
                            console.error(xhr.responseText);
                        }
                    });
                });

                // ✅ Reject Allowance
                $(document).on('click', '.reject', function() {
                    let id = $(this).data('id');
                    $.ajax({
                        url: `${APP_URL}/admin/allowances/${id}/reject`,
                        type: 'PATCH',
                        success: function(res) {
                            toastr.warning(res.message ?? 'Allowance rejected.');
                            fetchAllowances();
                        },
                        error: function(xhr) {
                            toastr.error('Error rejecting allowance.');
                            console.error(xhr.responseText);
                        }
                    });
                });

                // ✅ Delete Allowance (Employee)
                $(document).on('click', '.delete', function() {
                    let id = $(this).data('id');
                    if (!confirm('Delete this pending allowance request?')) return;
                    $.ajax({
                        url: `${APP_URL}/admin/allowances/${id}`,
                        type: 'DELETE',
                        success: function(res) {
                            toastr.error(res.message ?? 'Allowance deleted.');
                            fetchAllowances();
                        },
                        error: function(xhr) {
                            toastr.error('Error deleting allowance.');
                            console.error(xhr.responseText);
                        }
                    });
                });
                </script>

@endsection

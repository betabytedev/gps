@extends('layouts.app')
@section('title', 'Attendance - '.$employee->name)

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

    <h2 class="Add-heding">Attendance - {{ $employee->name }}</h2>
    <a href="{{ route('admin.employees.list') }}" class="btn btn-secondary mb-3">Back to Employees</a>

    <!-- Add / Update Attendance Form -->
    <div class="card mb-3 p-3">
        <h5>Add / Update Attendance</h5>
        <form id="attendanceForm">
            @csrf

            <input type="hidden" name="employee_id" value="{{ $employee->id }}" data-name="{{ $employee->created_at }}">
            <div class="row">
                <div class="col-md-3">
                    <label>Date</label>
                    <input type="date" name="date" class="form-control" id="att-date" required>
                </div>
                <div class="col-md-3">
                    <label>Check In</label>
                    <input type="time" name="check_in" class="form-control" id="att-check-in">
                </div>
                <div class="col-md-3">
                    <label>Check Out</label>
                    <input type="time" name="check_out" class="form-control" id="att-check-out">
                </div>
                <div class="col-md-3">
                    <label>Status</label>
                    <select name="status" class="form-select" id="att-status">
                        <option value="present">Present</option>
                        <option value="absent">Absent</option>
                        <option value="leave">Leave</option>
                        <option value="halfday">Half Day</option>
                    </select>
                </div>
            </div>
            <div class="mt-2">
                <label>Note</label>
                <textarea name="note" class="form-control" id="att-note" rows="2"></textarea>
            </div>
            <div class="mt-2 text-end">
                <button type="submit" class="btn btn-primary">Save Attendance</button>
            </div>
        </form>
    </div>

    <!-- Attendance Table -->
    <div class="card p-3">
        <h5>Attendance Records</h5>
        <table class="table table-bordered" id="attendanceTable">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Status</th>
                    <th>Note</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="attendanceList"></tbody>
        </table>
    </div>

</div>

<script>
$(document).ready(async function(){

    const employeeId = {{ $employee->id }};


    async function loadAttendance(){
        const APP_URL = "{{ config('app.url') }}";
        let res = await callAjax({formUrl: `${APP_URL}/admin/employees/${employeeId}/attendances/list`, content_Type:false, process_Data:false});
        let html = res.data.length > 0 ? res.data.map(a=>`
            <tr>
                <td>${new Date(a.date).toLocaleDateString('en-IN')}</td>
                <td>${a.check_in ?? '-'}</td>
                <td>${a.check_out ?? '-'}</td>
                <td>${a.status}</td>
                <td>${a.note ?? '-'}</td>
                <td>
                    <i class="fa fa-edit text-primary me-2 edit-attendance-btn" data-json='${JSON.stringify(a)}'></i>
                    <i class="fa fa-trash text-danger delete-attendance-btn" data-id="${a.id}"></i>
                </td>
            </tr>`).join('') : '<tr><td colspan="6" class="text-center text-muted">No attendance found</td></tr>';

        $('#attendanceList').html(html);
    }

    await loadAttendance();

    // Edit attendance
    $(document).on('click', '.edit-attendance-btn', function(){
        let data = $(this).data('json');
        $('#att-date').val(data.date);
        $('#att-check-in').val(data.check_in);
        $('#att-check-out').val(data.check_out);
        $('#att-status').val(data.status);
        $('#att-note').val(data.note);
    });

    // Save Add/Update attendance
    $('#attendanceForm').on('submit', async function(e){
        e.preventDefault();
        let formData = new FormData(this);
        let res = await callAjax({
            formUrl: "{{ route('admin.employees.attendance.store') }}",
            method:"POST",
            formData: formData,
            content_Type:false,
            process_Data:false
        });
        if(res.status){

            toastr.success(res.message || 'Attendance saved successfully');
            this.reset();
            loadAttendance();
        } else {
            toastr.error(res.message || 'Failed');
        }
    });

    // Delete attendance
    $(document).on('click', '.delete-attendance-btn', async function(){
        if(!confirm('Delete this attendance record?')) return;
        let id = $(this).data('id');
        let res = await callAjax({formUrl:`/admin/employees/attendances/${id}`, method:'DELETE', content_Type:false, process_Data:false});
        if(res.status){ toastr.success('Deleted successfully'); loadAttendance(); }
        else toastr.error(res.message);
    });

});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const joiningDate = "{{ $employee->created_at ?? '' }}"; // Format: YYYY-MM-DD
    const dateInput = document.getElementById('att-date');

    const today = new Date().toISOString().split('T')[0]; // Current date in YYYY-MM-DD

    // Set today's date as default
    dateInput.value = today;

    // Prevent selecting a date greater than joining date (if available)
    if (joiningDate) {
        dateInput.min = joiningDate;
    }
});
</script>

@endsection

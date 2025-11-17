@extends('layouts.app')
@section('title', 'Employee Salary')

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

            <div class="d-flex flex-wrap justify-content-between align-items-center my-3">
                <h2 class="Add-heding">Salary - {{ $employee->name }}</h2>
                <button class="btn btn-primary" type="button" id="add-new-salary-btn" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight">Add Salary</button>
            </div>

            <div class="table-responsive">
                <table id="salaryTable" class="display">
                    <thead>
                        <tr>
                            <th>Sr No.</th>
                            <th>Month</th>
                            <th>Year</th>
                            <th>Basic Salary</th>
                            <th>Allowance</th>
                            <th>Deductions</th>
                            <th>Net Salary</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="salary-list"></tbody>
                </table>
            </div>

        {{-- </div>
    </main>
</div> --}}

<script>
$(document).ready(async function() {
    const EMPLOYEE_ID = "{{ $employee->id }}";
    const APP_URL = "{{ config('app.url') }}";

    // Load Salary List
    async function loadSalaries() {
        let response = await callAjax({
            formUrl: `${APP_URL}/admin/employees/${EMPLOYEE_ID}/salaries/list`,
            content_Type: false,
            process_Data: false
        });

        let rows = '';
        let salaryExists = false;
        if (response.status && response.data.length > 0) {
            salaryExists = true;
            const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

            $.each(response.data, function(index, item) {
                rows += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${monthNames[item.month - 1]}</td>
                        <td>${item.year}</td>
                        <td>${item.basic_salary}</td>
                        <td>${item.allowance}</td>
                        <td>${item.deductions}</td>
                        <td>${item.net_salary}</td>
                        <td>${new Date(item.created_at).toLocaleDateString()}</td>
                        <td>
                            <i class="fa fa-edit text-primary edit-salary-btn" data-id="${item.id}" style="cursor:pointer;"></i>
                            &nbsp;
                            <i class="fa fa-trash text-danger delete-salary-btn" data-id="${item.id}" style="cursor:pointer;"></i>
                        </td>
                    </tr>`;
            });
        }
        if (salaryExists) {
            console.log('hideee')
            $('#add-new-salary-btn').hide();
        } else {
            console.log('showww')
            $('#add-new-salary-btn').show();
        }
        if ($.fn.DataTable.isDataTable('#salaryTable')) $('#salaryTable').DataTable().destroy();
        $('#salary-list').html(rows);
        $('#salaryTable').DataTable();
    }

    await loadSalaries();

    // Render Add/Edit Salary Form
    function renderSalaryForm(data = {}) {
        let isEdit = data.id ? true : false;
        let html = `
            <form id="salaryForm" method="POST">
                @csrf
                <input type="hidden" name="employee_id" value="${EMPLOYEE_ID}">
                ${isEdit ? `<input type="hidden" name="salary_id" value="${data.id}">` : ''}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Month</label>
                        <input type="number" name="month" class="form-control" min="1" max="12" value="${data.month || ''}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Year</label>
                        <input type="number" name="year" class="form-control" min="2000" max="2100" value="${data.year || new Date().getFullYear()}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Basic Salary</label>
                        <input type="number" step="0.01" name="basic_salary" class="form-control" value="${data.basic_salary || ''}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Allowance</label>
                        <input type="number" step="0.01" name="allowance" class="form-control" value="${data.allowance || 0}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Deductions</label>
                        <input type="number" step="0.01" name="deductions" class="form-control" value="${data.deductions || 0}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Net Salary</label>
                        <input type="number" step="0.01" name="net_salary" class="form-control" value="${data.net_salary || ''}" required>
                    </div>
                </div>
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-primary">${isEdit ? 'Update' : 'Save'} Salary</button>
                </div>
            </form>`;
        $('#offcanvas-body-content').html(html);
    }

    // Open Add Salary Form
    $(document).on('click', '#add-new-salary-btn', function() {
        renderSalaryForm();
    });

    // Open Edit Salary Form
    $(document).on('click', '.edit-salary-btn', async function() {
        let id = $(this).data('id');
        let response = await callAjax({
            formUrl: `${APP_URL}/admin/salary/${id}/get`,
            content_Type: false,
            process_Data: false
        });
        if (response.status) {
            renderSalaryForm(response.data);
            $('#offcanvasRight').offcanvas('show');
        } else {
            toastr.error(response.message || 'Failed to fetch salary data');
        }
    });

    // Add/Edit Salary Submit
    $(document).on('submit', '#salaryForm', async function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        let salary_id = formData.get('salary_id');
        let url = salary_id
            ? `${APP_URL}/admin/salary/${salary_id}/update`
            : `${APP_URL}/admin/employees/${EMPLOYEE_ID}/salaries/add`;

        let response = await callAjax({
            formUrl: url,
            method: 'POST',
            formData: formData,
            content_Type: false,
            process_Data: false,
            notification: { beforeSend: 'Processing...', success: salary_id ? 'Salary updated!' : 'Salary added!' },
            trigger: 'form:success'
        });

        if (response.status) {
            $('#offcanvasRight').offcanvas('hide');
            loadSalaries();
        } else {
            // Show validation errors
            if (response.errors) {
                $.each(response.errors, function(key, error) {
                    toastr.error(error[0]);
                });
            } else {
                toastr.error(response.message || 'Something went wrong');
            }
        }
    });

    // Delete Salary
    $(document).on('click', '.delete-salary-btn', async function() {
        if (!confirm('Are you sure you want to delete this record?')) return;
        let id = $(this).data('id');

        let response = await callAjax({
            formUrl: `${APP_URL}/admin/salary/${id}/delete`,
            method: 'POST',
            formData: jsonToFormData({ _token: '{{ csrf_token() }}' }),
            notification: { beforeSend: 'Deleting...', success: 'Deleted successfully!' }
        });

        if (response.status) loadSalaries();
    });

});
</script>
@endsection

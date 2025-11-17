@extends('layouts.app')
@section('title', 'Employees')

@section('content')

<!-- Toastr CSS & JS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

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
                <h2 class="Add-heding">Employees</h2>
                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"
                    aria-controls="offcanvasRight" id="add-new-record-btn">Add</button>
            </div>

            <div class="table-responsive">
                <table id="myTable" class="display">
                    <thead>
                        <tr>
                            <th>Sr no.</th>
                            <th>Name</th>
                            <th>Code</th>
                            <th>Mobile Number</th>
                            <th>Email ID</th>
                            <th>Role</th>
                            <th>Reporting Manager</th>
                            <th>KPI Target</th>
                            <th>Status</th>
                            <th>Join Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="list"></tbody>
                </table>
            </div>
        {{-- </div>
    </main>
</div> --}}

<script>
$(document).ready(async function() {

    // Toastr Options
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "3000"
    };

    // ---------------- Generic AJAX Function -----------------
    async function callAjax(options) {
        let { formUrl, method = 'POST', formData = null, notification = {} } = options;
        try {
            let res = await $.ajax({
                url: formUrl,
                method: method,
                data: formData,
                processData: false,
                contentType: false,
            });

            if (res.status) {
                if (notification.success) toastr.success(notification.success);
            } else {
                if (res.errors) {
                    for (const [key, val] of Object.entries(res.errors)) {
                        toastr.error(val[0]);
                    }
                } else if (res.message) {
                    toastr.error(res.message);
                }
            }
            return res;
        } catch (e) {
            toastr.error('Request failed!');
            return { status: false };
        }
    }

    // ---------------- Fetch Form Data -----------------
    let formData = await callAjax({
        formUrl: "{{ route('admin.employees.formData') }}",
        content_Type: false,
        process_Data: false,
    });

    const ConfigStatus = AdminConfig.employee.status;

    // ---------------- Fetch Employee Listing -----------------
    async function fetchListing() {
        let listingData = await callAjax({
            formUrl: "{{ route('admin.employees.list') }}",
            content_Type: false,
            process_Data: false,
        });
        appendListing(listingData);
    }

    await fetchListing();

    // ---------------- Append Listing -----------------
    function appendListing(response) {
        let rows = '';
        if (response.status && response.data.length > 0) {
            $.each(response.data, function (index, item) {
                let RoleData = formData.data.role.find(role => role.id == item.role_id);
                const APP_URLs = "{{ config('app.url') }}";
                rows += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${item.name}</td>
                        <td>${item.code}</td>
                        <td>${item.mobile_number}</td>
                        <td>${item.email}</td>
                        <td>${RoleData?.name ?? 'Invalid'}</td>
                        <td>${item.reporting_manager}</td>
                        <td>${item.kpi_target}</td>
                        <td>${ConfigStatus[item.status] ?? 'Invalid'}</td>
                        <td>${new Date(item.created_at).toLocaleString('en-IN', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true })}</td>
                        <td>
                            <i class="fa fa-edit me-3 update-existing-record-btn" data-json='${JSON.stringify(item)}' data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"></i>
                            <i class="fa fa-eye me-3 view-existing-record-btn" data-json='${JSON.stringify(item)}' data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"></i>
                            <i class="fa fa-trash me-3 delete-record-btn" data-json='${JSON.stringify(item)}'></i>
                            <a href="${APP_URLs}/admin/employees/${item.id}/attendances" class="fa fa-calendar me-3" title="Attendance"></a>
                            <a href="${APP_URLs}/admin/employees/${item.id}/salaries" class="fa fa-money me-3" title="Salary"></a>
                        </td>
                    </tr>`;
            });
        }

        if ($.fn.DataTable.isDataTable('#myTable')) $('#myTable').DataTable().destroy();
        $('#list').html(rows);
        $('#myTable').DataTable({ pageLength: 10, lengthChange: true, searching: true, destroy: true });
    }

    // ---------------- Add / Edit / View -----------------
    $(document).on('click', '#add-new-record-btn, .update-existing-record-btn, .view-existing-record-btn', function () {
        const pageTitle = $('meta[name="title"]').attr('content');
        $('#offcanvas-body-heading').html(pageTitle);

        let FormAction = "{{ route('admin.employees.add') }}";
        let disabled = false;
        let dataJson = {};
        let submitText = "Add";

        if ($(this).is('.update-existing-record-btn')) {
            FormAction = "{{ route('admin.employees.edit') }}";
            dataJson = $(this).data('json');
            submitText = "Update";
        }

        if ($(this).is('.view-existing-record-btn')) {
            dataJson = $(this).data('json');
            disabled = true;
            submitText = "";
        }

        const APP_URL = "{{ config('app.url') }}";
        const fileUrl = dataJson?.aadhar_pan_upload ? `${APP_URL}/storage/app/public/${dataJson.aadhar_pan_upload}` : null;

        let html = `
            <form id="employeeForm" method="POST" action="${FormAction}" enctype="multipart/form-data">
                @csrf
                ${dataJson.id ? `<input type="hidden" name="id" value="${dataJson.id}">` : ''}

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Employee Name</label>
                        <input type="text" name="name" class="form-control" value="${dataJson?.name ?? ''}" ${disabled ? 'disabled' : ''}>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Company</label>
                        <select name="company_id" class="form-control select2-local" ${disabled ? 'disabled' : ''}>
                            ${formData.data.company.map(c =>
                                `<option value="${c.id}" ${c.id == dataJson?.company_id ? 'selected' : ''}>${c.name}</option>`
                            ).join('')}
                        </select>
                    </div>

                    ${dataJson.id ? `
                    <div class="col-md-6 mb-3">
                        <label>Code</label>
                        <input type="text" name="code" class="form-control" value="${dataJson?.code ?? ''}" readonly>
                    </div>` : ''}

                    <div class="col-md-6 mb-3">
                        <label>Mobile</label>
                        <input type="text" name="mobile_number" class="form-control" value="${dataJson?.mobile_number ?? ''}" ${disabled ? 'disabled' : ''}>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="text" name="email" class="form-control" value="${dataJson?.email ?? ''}" ${disabled ? 'disabled' : ''}>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Adhaar or PAN</label>
                        <input type="file" name="aadhar_pan_upload" class="form-control" ${disabled ? 'disabled' : ''}>
                        ${fileUrl ? `<img src="${fileUrl}" style="max-width:200px;margin-top:10px;">` : ''}
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>KPI Target</label>
                        <input type="text" name="kpi_target" class="form-control" value="${dataJson?.kpi_target ?? ''}" ${disabled ? 'disabled' : ''}>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Reporting Manager</label>
                        <input type="text" name="reporting_manager" class="form-control" value="${dataJson?.reporting_manager ?? ''}" ${disabled ? 'disabled' : ''}>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Role</label>
                        <select name="role_id" class="form-control" ${disabled ? 'disabled' : ''}>
                            ${formData.data.role.map(r =>
                                `<option value="${r.id}" ${r.id == dataJson?.role_id ? 'selected' : ''}>${r.name}</option>`
                            ).join('')}
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control" ${disabled ? 'disabled' : ''}>
                            ${Object.entries(ConfigStatus).map(([key, val]) =>
                                `<option value="${key}" ${key == dataJson?.status ? 'selected' : ''}>${val}</option>`
                            ).join('')}
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Joining Date</label>
                        <input type="date" name="created_at" class="form-control"
                            value="${dataJson.created_at ? new Date(dataJson.created_at).toISOString().slice(0,10) : new Date().toISOString().slice(0,10)}"
                            ${disabled ? 'disabled' : ''}>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter password"  ${disabled ? 'disabled' : ''}>
                    </div>
                </div>

                ${submitText ? `<div class="mt-3 text-end"><button type="submit" class="btn btn-primary">${submitText}</button></div>` : ''}
            </form>
        `;

        $('#offcanvas-body-content').html(html);
    });

    // ---------------- Submit Form via AJAX -----------------
    $(document).on('submit', '#employeeForm', async function(e) {
        e.preventDefault();
        let form = $(this)[0];
        let fd = new FormData(form);

        let response = await callAjax({
            formUrl: $(this).attr('action'),
            formData: fd,
            notification: { success: "Employee saved successfully!" }
        });

        if (response.status) {
            const offcanvasEl = document.getElementById('offcanvasRight');
            const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvasEl) || new bootstrap.Offcanvas(offcanvasEl);
            offcanvasInstance.hide();
            offcanvasEl.addEventListener('hidden.bs.offcanvas', function () {
                // Cleanup (in case Bootstrap fails to remove)
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
                $('.offcanvas-backdrop').remove();
            }, { once: true });

            await fetchListing();
        }
    });

    // ---------------- Delete Employee -----------------
    $(document).on('click', '.delete-record-btn', async function () {
        let dataJson = $(this).data('json');

        $('#customModalTitle').text('Confirm Delete');
        $('#customModalBody').html(`<p>Are you sure you want to delete ${dataJson?.name}?</p>`);

        $('#customModalSubmitButton')
            .text('Delete')
            .removeClass('btn-primary')
            .addClass('btn-danger')
            .off('click')
            .on('click', async function () {
                let formData = await callAjax({
                    formUrl: "{{ route('admin.employees.delete') }}",
                    method: 'POST',
                    formData: jsonToFormData({ 'id': dataJson?.id }),
                    notification: { success: 'Employee deleted successfully!' }
                });

                if (formData.status) $('#customModal').modal('hide');
                await fetchListing();
            });

        $('#customModal').modal('show');
    });

});
</script>

@endsection

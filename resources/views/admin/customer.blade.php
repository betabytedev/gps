@extends('layouts.app')
@section('title', 'Customer Master')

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
                <h2 class="Add-heding">Customer Master</h2>
                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"
                    aria-controls="offcanvasRight" id="add-new-record-btn">Add</button>
            </div>

            <div class="table-responsive">
                <table id="myTable" class="display">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Company</th>
                            <th>Employee</th>
                            <th>GST</th>
                            <th>PAN</th>
                            <th>Status</th>
                            <th>Updated On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="list"></tbody>
                </table>
            </div>
        {{-- </div>
    </main>
</div> --}}

<!-- Offcanvas Form -->
<div class="offcanvas offcanvas-end offcanvas-size " tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel"  data-bs-backdrop="static"
     data-bs-keyboard="false">
    <div class="offcanvas-header">
        <h5 class="Add-heding" id="offcanvasRightLabel">Add Customer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form id="customerForm">
            <input type="hidden" name="id" id="id">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Customer Name</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Mobile</label>
                    <input type="text" name="mobile" id="mobile" class="form-control" required>
                </div>
        
                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" id="email" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Company</label>
                    <select name="company_id" id="company_id" class="form-control">
                        <option value="">Select Company</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Employee</label>
                    <select name="employee_id" id="employee_id" class="form-control">
                        <option value="">Select Employee</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>GST</label>
                    <input type="text" name="gst" id="gst" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>PAN</label>
                    <input type="text" name="pancard" id="pancard" class="form-control">
                </div>
                <div class="col-md-12 mb-3">
                    <label>Address</label>
                    <input type="text" name="address" id="address" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function () {
    loadCustomers();
    loadFormData();

    // Load Table Data
    function loadCustomers() {
        $.get("{{ route('customers.list') }}", function (response) {
            let rows = '';
            $.each(response.data, function (index, item) {
                rows += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${item.name}</td>
                        <td>${item.mobile}</td>
                        <td>${item.email ?? ''}</td>
                        <td>${item.company?.name ?? '-'}</td>
                        <td>${item.employee?.name ?? '-'}</td>
                        <td>${item.gst ?? ''}</td>
                        <td>${item.pancard ?? ''}</td>
                        <td>${item.status == 1 ? 'Active' : 'Inactive'}</td>
                        <td>${new Date(item.updated_at).toLocaleString()}</td>
                        <td>
                            <i class="fa fa-edit me-3 editBtn" data-id="${item.id}" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"></i>
                            <i class="fa fa-trash deleteBtn" data-id="${item.id}"></i>
                        </td>
                    </tr>
                `;
            });
            $('#list').html(rows);
            $('#myTable').DataTable();
        });
    }

    // Load Form Dropdowns
    function loadFormData() {
        $.get("{{ route('customers.formData') }}", function (response) {
            if (response.status) {
                let companyOptions = '<option value="">Select Company</option>';
                $.each(response.data.companies, function (i, company) {
                    companyOptions += `<option value="${company.id}">${company.name}</option>`;
                });
                $('#company_id').html(companyOptions);

                let employeeOptions = '<option value="">Select Employee</option>';
                $.each(response.data.employees, function (i, emp) {
                    employeeOptions += `<option value="${emp.id}">${emp.name}</option>`;
                });
                $('#employee_id').html(employeeOptions);
            }
        });
    }

    // Add New
    $('#add-new-record-btn').click(function () {
        $('#customerForm')[0].reset();
        $('#id').val('');
        $('#offcanvasRightLabel').text('Add Customer');
        $('#saveBtn').text('Save');
    });

    // Edit
    $(document).on('click', '.editBtn', function () {
        let id = $(this).data('id');
        $.get("{{ url('admin/customers') }}/" + id, function (data) {
            $('#offcanvasRight').offcanvas('show');
            $('#offcanvasRightLabel').text('Edit Customer');
            $('#saveBtn').text('Update');

            $('#id').val(data.id);
            $('#name').val(data.name);
            $('#mobile').val(data.mobile);
            $('#email').val(data.email);
            $('#gst').val(data.gst);
            $('#pancard').val(data.pancard);
            $('#address').val(data.address);
            $('#company_id').val(data.company_id);
            $('#employee_id').val(data.employee_id);
            $('#status').val(data.status);
        });
    });

    // Save / Update
    $('#customerForm').submit(function (e) {
        e.preventDefault();
        let id = $('#id').val();
        let url = id ? "{{ route('customers.update') }}" : "{{ route('customers.store') }}";

        $.ajax({
            url: url,
            type: 'POST',
            data: $(this).serialize(),
            success: function (response) {
                toastr.success(response.message);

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
                    $('#myTable').DataTable().destroy();
                    loadCustomers();
                }
            }
        });
    });

    // Delete
    $(document).on('click', '.deleteBtn', function () {
        if (!confirm('Are you sure you want to delete this customer?')) return;
        let id = $(this).data('id');
        $.ajax({
            url: "{{ route('customers.delete') }}",
            type: 'POST',
            data: { id: id, _token: "{{ csrf_token() }}" },
            success: function (response) {

                toastr.success(response.message);
                $('#myTable').DataTable().destroy();
                loadCustomers();
            }
        });
    });
});
</script>

@endsection

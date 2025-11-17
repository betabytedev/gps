@extends('layouts.app')
@section('title', 'Company')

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
            <h2 class="Add-heding mb-2 mb-md-0">Company</h2>
            <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" id="add-new-record-btn">Add</button>
        </div>
        <div class="d-flex justify-content-end my-3">
            <button class="btn btn-success" type="button" data-bs-toggle="modal" data-bs-target="#bulkUploadModal">
                Bulk Upload
            </button>
        </div>

            <div class="table-responsive">
                <table id="myTable" class="display">
                    <thead>
                        <tr>
                            <th>Sr no.</th>
                            <th>Company</th>
                            <th>Type</th>
                            <th>Address</th>
                            <th>Pin Code</th>
                            <th>Person Name</th>
                            <th>Contact Number</th>
                            <th>Status</th>
                            <th>Updated On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="list"></tbody>
                </table>
            </div>


{{-- ✅ Offcanvas --}}
<div class="offcanvas offcanvas-end  offcanvas-size " tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel"
    data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="offcanvas-header">
        <h5 class="Add-heding" id="offcanvas-body-heading">Company</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body" id="offcanvas-body-content">
        <form id="companyForm" method="POST" action="{{ route('add.company') }}">
            @csrf
            <input type="hidden" name="id" id="id">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name">Company Name</label>
                    <input type="text" name="name" id="name" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="type">Type</label>
                    <select name="type" id="type" class="form-control select2-local"></select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="address">Address</label>
                    <input type="text" name="address" id="address" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="pincode">Pin Code</label>
                    <input type="text" name="pincode" id="pincode" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="person_name">Person Name</label>
                    <input type="text" name="person_name" id="person_name" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="contact_number">Contact Number</label>
                    <input type="text" name="contact_number" id="contact_number" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="parent_id">Select Parent</label>
                    <select name="parent_id" id="parent_id" class="form-control select2-local"></select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="account_holder_name">Account Holder Name</label>
                    <input type="text" name="account_holder_name" id="account_holder_name" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="account_number">Account Number</label>
                    <input type="text" name="account_number" id="account_number" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="bank_name">Bank Name</label>
                    <input type="text" name="bank_name" id="bank_name" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="ifsc_code">IFSC Code</label>
                    <input type="text" name="ifsc_code" id="ifsc_code" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="branch_name">Branch Name</label>
                    <input type="text" name="branch_name" id="branch_name" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-control select2-local"></select>
                </div>
            </div>

            <div class="bottom-btn text-right mt-3">
                <button type="submit" class="btn btn-primary" id="submit_button">Submit</button>
            </div>
        </form>
    </div>
</div>

{{-- ✅ Custom Delete Modal --}}
<div class="modal fade" id="customModal" tabindex="-1" aria-labelledby="customModalTitle" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="customModalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="customModalBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="customModalSubmitButton">Delete</button>
            </div>
        </div>
    </div>
</div>
<!-- Bulk Upload Modal -->
<div class="modal fade" id="bulkUploadModal" tabindex="-1" aria-labelledby="bulkUploadModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="bulkUploadForm" method="POST" action="{{ route('bulk.company') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="bulkUploadModalLabel">Bulk Upload Companies</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Upload CSV or Excel file containing company details.</p>
                    <div class="mb-3">
                        <input type="file" name="file" accept=".csv, .xlsx" class="form-control" required>
                    </div>
                    <a href="{{ route('download.sample.company') }}" class="btn btn-link">Download Sample CSV[Type - 0 for company,1 for Branch, 2 for vendor]</a>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Upload</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Add this inside your <script> at the bottom --}}

<script>
$(document).ready(async function () {
    const ConfigStatus = AdminConfig.company.status;

    // Fetch and populate company listing
    let listingData = await callAjax({ formUrl: "{{ route('list.company') }}" });
    appendListing(listingData);

    function populateDropdown($select, data, selected = null) {
        $select.empty();
        $.each(data, function (key, value) {
            let sel = selected == key ? 'selected' : '';
            $select.append(`<option value="${key}" ${sel}>${value}</option>`);
        });
    }

    function populateParentDropdown($select, data, selected = null) {
        $select.empty().append(`<option value="">Select Parent</option>`);
        $.each(data, function (i, item) {
            let sel = selected == item.id ? 'selected' : '';
            $select.append(`<option value="${item.id}" ${sel}>${item.new_name}</option>`);
        });
    }

    // Add/Edit/View Company
    $(document).on('click', '#add-new-record-btn, .update-existing-record-btn, .view-existing-record-btn', function () {
        let mode = 'add';
        let dataJson = {};
        $('#companyForm')[0].reset();
        $('#id').val('');
        $('#companyForm').attr('action', "{{ route('add.company') }}");
        $('#submit_button').text('Submit').show();
        $('#offcanvas-body-heading').text('Add Company');

        if ($(this).is('.update-existing-record-btn')) {
            mode = 'edit';
            dataJson = $(this).data('json');
            $('#companyForm').attr('action', "{{ route('edit.company') }}");
            $('#offcanvas-body-heading').text('Edit Company');
            $('#submit_button').text('Update').show();
        }

        if ($(this).is('.view-existing-record-btn')) {
            mode = 'view';
            dataJson = $(this).data('json');
            $('#offcanvas-body-heading').text('View Company');
            $('#submit_button').hide();
        }

        populateDropdown($('#type'), AdminConfig.company.type, dataJson?.type);
        populateDropdown($('#status'), ConfigStatus, dataJson?.status);

        for (const [key, value] of Object.entries(dataJson)) {
            $(`#${key}`).val(value ?? '');
        }

        $('#companyForm input, #companyForm select').prop('disabled', mode === 'view');
        initializeSelect2Local();
    });

    // ================= AJAX Form Submission =================
    $('#companyForm').on('submit', async function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        let action = $(this).attr('action');

        let res = await callAjax({
            formUrl: action,
            method: 'POST',
            formData: formData,
            trigger: 'form:success'
        });

        if(res.status){
            toastr.success(res.message);
            // $('#offcanvasRight').offcanvas('hide');
             const offcanvasEl = document.getElementById('offcanvasRight');
            const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvasEl) || new bootstrap.Offcanvas(offcanvasEl);
            offcanvasInstance.hide();
            offcanvasEl.addEventListener('hidden.bs.offcanvas', function () {
                // Cleanup (in case Bootstrap fails to remove)
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
                $('.offcanvas-backdrop').remove();
            }, { once: true });
            $(document).trigger('form:success');
        } else {
            toastr.error(res.message ?? 'Something went wrong!');
        }
    });

    // ================= Bulk Upload AJAX =================
    $('#bulkUploadForm').on('submit', async function(e){
        e.preventDefault();
        let formData = new FormData(this);

        try {
            let res = await $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                dataType: 'json'
            });

            if(res.status){
                toastr.success(res.message);
                $('#bulkUploadModal').modal('hide');
                $(document).trigger('form:success');
            } else {
                toastr.error(res.message ?? 'Bulk upload failed!');
            }
        } catch(err){
            toastr.error(err.responseJSON?.message ?? 'Error uploading file.');
        }
    });

    // ================= Download Sample CSV =================
    $('#bulkUploadForm a').on('click', function(e){
        e.preventDefault();
        $.ajax({
            url: $(this).attr('href'),
            type: 'GET',
            xhrFields: { responseType: 'blob' },
            success: function(blob){
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = "sample_companies.csv";
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            },
            error: function(xhr){
                toastr.error(xhr.responseJSON?.message ?? 'Error downloading sample CSV.');
            }
        });
    });

    // ================= Delete Record =================
    $(document).on('click', '.delete-record-btn', async function () {
        let dataJson = $(this).data('json');
        $('#customModalTitle').text('Confirm Delete');
        $('#customModalBody').html(`<p>Are you sure you want to delete <b>${dataJson?.name}</b>?</p>`);
        $('#customModalSubmitButton').off('click').on('click', async function () {
            let res = await callAjax({
                formUrl: "{{ route('delete.company') }}",
                method: "POST",
                formData: jsonToFormData({ id: dataJson?.id }),
                trigger: 'form:success'
            });
            if (res.status) $('#customModal').modal('hide');
        });
        $('#customModal').modal('show');
    });

    // ================= Append Listing =================
    async function appendListing(response) {
        let rows = '';
        if (response.status && response.data.length > 0) {
            $.each(response.data, function (index, item) {
                rows += `<tr>
                    <td>${index + 1}</td>
                    <td>${item.new_name}</td>
                    <td>${AdminConfig.company.type[item.type]}</td>
                    <td>${item.address}</td>
                    <td>${item.pincode}</td>
                    <td>${item.person_name}</td>
                    <td>${item.contact_number}</td>
                    <td>${ConfigStatus[item.status] ?? 'Invalid'}</td>
                    <td>${new Date(item.updated_at).toLocaleString('en-IN')}</td>
                    <td>
                        <i class="fa fa-edit me-3 update-existing-record-btn" data-json='${JSON.stringify(item)}' data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"></i>
                        <i class="fa fa-eye me-3 view-existing-record-btn" data-json='${JSON.stringify(item)}' data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"></i>
                        <i class="fa fa-trash delete-record-btn" data-json='${JSON.stringify(item)}'></i>
                    </td>
                </tr>`;
            });
        }
        if ($.fn.DataTable.isDataTable('#myTable')) $('#myTable').DataTable().destroy();
        $('#list').html(rows);
        $('#myTable').DataTable({ pageLength: 10 });
    }
});
</script>


@endsection

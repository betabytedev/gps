@extends('layouts.app')
@section('title', 'Accounts')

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
                <h2 class="Add-heding">Accounts</h2>
                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" id="add-new-record-btn">
                    Add
                </button>
            </div>

            <div class="table-responsive">
                <table id="myTable" class="display">
                    <thead>
                        <tr>
                            <th scope="col">Sr no.</th>
                            <th scope="col">Name</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Website</th>
                            <th scope="col">Contacts</th>
                            <th scope="col">Deals</th>
                            <th scope="col">Status</th>
                            <th scope="col">Created At</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody id="list"></tbody>
                </table>
            </div>

        </div>
    </main>
</div>

<script>
$(document).ready(async function() {

    // --------- Fetch initial data ---------
    let formData = await callAjax({
        formUrl: "{{ route('admin.accounts.formData') }}",
        content_Type: false,
        process_Data: false,
    });

    const ConfigStatus = AdminConfig.account.status;

    let listingData = await callAjax({
        formUrl: "{{ route('admin.accounts.list') }}",
        content_Type: false,
        process_Data: false,
    });
    appendListing(listingData);

    // --------- Add / Edit / View Offcanvas ---------
    $(document).on('click', '#add-new-record-btn, .update-existing-record-btn, .view-existing-record-btn', function () {
        const pageTitle = $('meta[name="title"]').attr('content');
        $('#offcanvas-body-heading').html(pageTitle);

        let FormAction = "{{ route('admin.accounts.add') }}";
        let disabled = false;
        let dataJson = {};
        let submitText = "Add";

        if ($(this).is('.update-existing-record-btn')) {
            FormAction = "{{ route('admin.accounts.edit') }}";
            dataJson = $(this).data('json');
            submitText = "Update";
        }

        if ($(this).is('.view-existing-record-btn')) {
            dataJson = $(this).data('json');
            disabled = true;
            submitText = "";
        }

        let html = `
            <form id="accountForm" method="POST" action="${FormAction}" enctype="multipart/form-data">

                ${dataJson.id ? `<input type="hidden" name="id" value="${dataJson.id}">` : ''}

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Account Name</label>
                        <input type="text" name="name" class="form-control" value="${dataJson?.name ?? ''}" ${disabled ? 'disabled' : ''}>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control" value="${dataJson?.phone ?? ''}" ${disabled ? 'disabled' : ''}>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Website</label>
                        <input type="text" name="website" class="form-control" value="${dataJson?.website ?? ''}" ${disabled ? 'disabled' : ''}>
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
                        <label>Created At</label>
                        <input type="date" name="created_at" class="form-control"
                            value="${dataJson.created_at ? new Date(dataJson.created_at).toISOString().slice(0,10) : new Date().toISOString().slice(0,10)}"
                            ${disabled ? 'disabled' : ''}>
                    </div>

                </div>

                ${submitText ? `<div class="mt-3 text-end"><button type="submit" class="btn btn-primary">${submitText}</button></div>` : ''}
            </form>
        `;

        $('#offcanvas-body-content').html(html);
    });

    // --------- Delete ---------
    $(document).on('click', '.delete-record-btn', async function () {
        let dataJson = $(this).data('json');

        $('#customModalTitle').text('Confirm Delete');
        $('#customModalBody').html(`<p>Are you sure you want to delete <strong>${dataJson?.name}</strong>?</p>`);

        $('#customModalSubmitButton')
            .text('Delete')
            .removeClass('btn-primary')
            .addClass('btn-danger')
            .off('click')
            .on('click', async function () {
                let formData = await callAjax({
                    formUrl: "{{ route('admin.accounts.delete') }}",
                    method: 'POST',
                    content_Type: false,
                    process_Data: false,
                    formData: jsonToFormData({ 'id': dataJson?.id }),
                    notification: { beforeSend: 'Please wait...', success: '-1' },
                    trigger: 'form:success'
                });
                if (formData.status) $('#customModal').modal('hide');
            });

        $('#customModal').modal('show');
    });

    // --------- Listing Function ---------
    function appendListing(response) {
        let rows = '';

        if (response.status && response.data.length > 0) {
            $.each(response.data, function (index, item) {
                rows += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${item.name}</td>
                        <td>${item.phone ?? '-'}</td>
                        <td>${item.website ?? '-'}</td>
                        <td>${item.contacts_count ?? 0}</td>
                        <td>${item.deals_count ?? 0}</td>
                        <td>${ConfigStatus[item.status] ?? 'N/A'}</td>
                        <td>${new Date(item.created_at).toLocaleString('en-IN', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true })}</td>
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
        $('#myTable').DataTable({ pageLength: 10, lengthChange: true, searching: true, destroy: true });
    }

    // --------- Reload Listing After Form Success ---------
    $(document).on('form:success', async function () {
        const listingData = await callAjax({
            formUrl: "{{ route('admin.accounts.list') }}",
            content_Type: false,
            process_Data: false,
        });
        appendListing(listingData);
    });
});
</script>

@endsection

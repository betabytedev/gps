@extends('layouts.app')
@section('title', 'Product Category')

@section('content')

<style>
    div.dt-container .dt-paging .dt-paging-button.current,
    div.dt-container .dt-paging .dt-paging-button.current:hover {
        color: #fff !important;
        background: #132A56 !important;
        font-weight: 700 !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        right: 30px;
    }
</style>

<!-- Main content -->
<div class="row">
    <main class="col-md-10 ms-sm-auto main-main">

        <div class="container-fluid main-dash">

            <div class="d-flex flex-wrap justify-content-between align-items-center my-3">
                <h2 class="Add-heding">Product Category</h2>
                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"
                    aria-controls="offcanvasRight" id="add-new-record-btn">Add</button>
            </div>

            <div class="table-responsive">
                <table id="myTable" class="display">
                    <thead>
                        <tr>
                            <th>Sr no.</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Created On</th>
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
<div class="offcanvas offcanvas-end offcanvas-size " tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel"   aria-labelledby="offcanvasRightLabel"
     data-bs-backdrop="static"
     data-bs-keyboard="false">
    <div class="offcanvas-header">
        <h5 class="Add-heding" id="offcanvas-body-heading">Product Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body" id="offcanvas-body-content">
        <form id="categoryForm" method="POST" action="">
            @csrf
            <input type="hidden" name="id" id="category_id">

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="category_name">Category Name</label>
                        <input type="text" class="form-control" id="category_name" name="name" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="category_parent_id"> Parent Category</label>
                        <select id="category_parent_id" name="parent_id" class="form-control select2-local"></select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="category_status">Status</label>
                        <select id="category_status" name="status" class="form-control select2-local"></select>
                    </div>
                </div>
            </div>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-primary" id="submit_button">Add</button>
            </div>
        </form>
    </div>
</div>

<!-- Custom Modal for Delete -->
<div class="modal fade" id="customModal" tabindex="-1" aria-labelledby="customModalTitle" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="customModalTitle">Confirm</h5>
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

<script>
$(document).ready(async function() {
    const ConfigStatus = AdminConfig.product.category.status;
    console.log(ConfigStatus)
    let formData = await callAjax({ formUrl: "{{ route('Products.Category.FormData') }}" });
    let listingData = await callAjax({ formUrl: "{{ route('Products.Category.List') }}" });
    appendListing(listingData);

    // --- Add New ---
    $(document).on('click', '#add-new-record-btn', function() {
        $('#categoryForm')[0].reset();
        $('#category_id').val('');
        $('#submit_button').text('Add');
        $('#categoryForm').attr('action', "{{ route('Products.Category.Add') }}");
        $('#offcanvas-body-heading').text('Add Category');
        $('#categoryForm input, #categoryForm select').prop('disabled', false);
        populateSelects(formData);
    });

    // --- Edit ---
    $(document).on('click', '.update-existing-record-btn', function() {
        const data = $(this).data('json');
        $('#offcanvas-body-heading').text('Edit Category');
        $('#submit_button').text('Update');
        $('#categoryForm').attr('action', "{{ route('Products.Category.Edit') }}");
        fillForm(data);
        populateSelects(formData, data);
        $('#categoryForm input, #categoryForm select').prop('disabled', false);
    });

    // --- View ---
    $(document).on('click', '.view-existing-record-btn', function() {
        const data = $(this).data('json');
        $('#offcanvas-body-heading').text('View Category');
        $('#categoryForm')[0].reset();
        fillForm(data);
        populateSelects(formData, data);
        $('#categoryForm input, #categoryForm select').prop('disabled', true);
        $('#submit_button').addClass('d-none');
    });

    // --- Submit Form ---
    $('#categoryForm').on('submit', async function(e) {
        e.preventDefault();
        const formUrl = $(this).attr('action');
        let response = await callAjax({
            formUrl: formUrl,
            method: 'POST',
            formData: new FormData(this),
            notification: { beforeSend: "Please wait...", success: "-1" },
            trigger: "form:success"
        });
    });

    // --- Delete ---
    $(document).on('click', '.delete-record-btn', function() {
        const data = $(this).data('json');
        $('#customModalTitle').text('Confirm Delete');
        $('#customModalBody').html(`<p>Are you sure you want to delete <strong>${data.name}</strong>?</p>`);
        $('#customModalSubmitButton')
            .text('Delete')
            .removeClass('btn-primary')
            .addClass('btn-danger')
            .off('click')
            .on('click', async function() {
                let response = await callAjax({
                    formUrl: "{{ route('Products.Category.Delete') }}",
                    method: 'POST',
                    formData: jsonToFormData({ id: data.id }),
                    notification: { beforeSend: "Please wait...", success: "-1" },
                    trigger: "form:success"
                });
                if (response.status) $('#customModal').modal('hide');
            });
        $('#customModal').modal('show');
    });

    // --- Refresh list after success ---
    $(document).on('form:success', async function(e, response) {
        listingData = await callAjax({ formUrl: "{{ route('Products.Category.List') }}" });
        appendListing(listingData);
        formData = await callAjax({ formUrl: "{{ route('Products.Category.FormData') }}" });
           const offcanvasEl = document.getElementById('offcanvasRight');
            const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvasEl) || new bootstrap.Offcanvas(offcanvasEl);
            offcanvasInstance.hide();

            offcanvasEl.addEventListener('hidden.bs.offcanvas', function () {
                // Cleanup (in case Bootstrap fails to remove)
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
                $('.offcanvas-backdrop').remove();
            }, { once: true });
    });

    // --- Helpers ---
    function appendListing(response) {
        let rows = '';
        if (response.status && response.data.length > 0) {
            $.each(response.data, function(index, item) {
                rows += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${item.new_name}</td>
                        <td>${ConfigStatus[item.status] ?? 'Invalid'}</td>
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
        $('#myTable').DataTable({ pageLength: 10, searching: true });
    }

    function populateSelects(formData, data = {}) {
        let categoryOptions = TreeOptionsJson({ treedata: formData.data.category, is_selected_id: data.parent_id, keyname: 'new_name' });
        let statusOptions = ConstantsTreeOptionsJson({ treedata: ConfigStatus, is_selected_id: data.status });
        $('#category_parent_id').html(categoryOptions);
        $('#category_status').html(statusOptions);
        initializeSelect2Local();
    }

    function fillForm(data) {
        $('#category_id').val(data.id || '');
        $('#category_name').val(data.name || '');
    }
});
</script>

@endsection

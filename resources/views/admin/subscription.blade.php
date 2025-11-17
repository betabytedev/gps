@extends('layouts.app')
@section('title', 'Subscription Plans')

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
                <h2 class="Add-heding mb-2 mb-md-0">Subscription Plans</h2>
                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" id="add-new-record-btn">Add</button>
            </div>

            <div class="table-responsive">
                <table id="myTable" class="display">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Duration (days)</th>
                            <th>Currency</th>
                            <th>Status</th>
                            <th>Updated On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="list"></tbody>
                </table>
            </div>

            {{-- ✅ Offcanvas --}}
            <div class="offcanvas offcanvas-end offcanvas-size " tabindex="-1" id="offcanvasRight"
                data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="offcanvas-header">
                    <h5 class="Add-heding" id="offcanvas-body-heading">Subscription Plan</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <form id="planForm" method="POST" action="{{ route('add.subscription') }}">
                        @csrf
                        <input type="hidden" name="id" id="id">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name">Plan Name</label>
                                <input type="text" name="name" id="name" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="price">Price</label>
                                <input type="number" step="0.01" name="price" id="price" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="duration">Duration (days)</label>
                                <input type="number" name="duration" id="duration" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="currency">Currency</label>
                                <input type="text" name="currency" id="currency" value="USD" class="form-control">
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="description">Description</label>
                                <textarea name="description" id="description" class="form-control"></textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="bottom-btn text-right mt-3">
                            <button type="submit" class="btn btn-primary" id="submit_button">Submit</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- ✅ Delete Confirmation Modal --}}
            <div class="modal fade" id="customModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Confirm Delete</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body" id="customModalBody"></div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-danger" id="customModalSubmitButton">Delete</button>
                        </div>
                    </div>
                </div>
            </div>

        {{-- </div>
    </main>
</div> --}}

<script>
$(document).ready(async function () {
    await loadListing();

    // Load Listing
    async function loadListing() {
        let res = await callAjax({ formUrl: "{{ route('list.subscription') }}" });
        appendListing(res);
    }

    // Append Table Rows
    function appendListing(response) {
        let rows = '';
        if (response.status && response.data.length > 0) {
            $.each(response.data, function (i, plan) {
                rows += `<tr>
                    <td>${i + 1}</td>
                    <td>${plan.name}</td>
                    <td>${plan.price}</td>
                    <td>${plan.duration}</td>
                    <td>${plan.currency}</td>
                    <td><span class="badge ${plan.status ? 'bg-success' : 'bg-secondary'}">${plan.status ? 'Active' : 'Inactive'}</span></td>
                    <td>${new Date(plan.updated_at).toLocaleString('en-IN')}</td>
                    <td>
                        <i class="fa fa-edit me-3 update-existing-record-btn" data-json='${JSON.stringify(plan)}' data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"></i>
                        <i class="fa fa-eye me-3 view-existing-record-btn" data-json='${JSON.stringify(plan)}' data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"></i>
                        <i class="fa fa-trash delete-record-btn" data-json='${JSON.stringify(plan)}'></i>
                    </td>
                </tr>`;
            });
        } else {
            rows = `<tr><td colspan="8" class="text-center">No plans found</td></tr>`;
        }

        if ($.fn.DataTable.isDataTable('#myTable')) $('#myTable').DataTable().destroy();
        $('#list').html(rows);
        $('#myTable').DataTable({ pageLength: 10 });
    }

    // Add / Edit / View
    $(document).on('click', '#add-new-record-btn, .update-existing-record-btn, .view-existing-record-btn', function () {
        let mode = 'add', data = {};
        $('#planForm')[0].reset();
        $('#id').val('');
        $('#submit_button').text('Submit').show();
        $('#planForm').attr('action', "{{ route('add.subscription') }}");
        $('#offcanvas-body-heading').text('Add Subscription Plan');

        if ($(this).is('.update-existing-record-btn')) {
            mode = 'edit';
            data = $(this).data('json');
            $('#planForm').attr('action', "{{ route('edit.subscription') }}");
            $('#offcanvas-body-heading').text('Edit Subscription Plan');
            $('#submit_button').text('Update');
        }

        if ($(this).is('.view-existing-record-btn')) {
            mode = 'view';
            data = $(this).data('json');
            $('#offcanvas-body-heading').text('View Subscription Plan');
            $('#submit_button').hide();
        }

        for (const [key, val] of Object.entries(data)) $(`#${key}`).val(val);
        $('#planForm input, #planForm select, #planForm textarea').prop('disabled', mode === 'view');
    });

    // Form Submit (Add/Edit)
    $('#planForm').on('submit', async function (e) {
        e.preventDefault();
        let res = await callAjax({
            formUrl: $(this).attr('action'),
            method: "POST",
            formData: new FormData(this),
            trigger: 'form:success'
        });

        if (res.status) {
            toastr.success(res.message);
            const offcanvasEl = document.getElementById('offcanvasRight');
            const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvasEl) || new bootstrap.Offcanvas(offcanvasEl);
            offcanvasInstance.hide();

            offcanvasEl.addEventListener('hidden.bs.offcanvas', function () {
                // Cleanup (in case Bootstrap fails to remove)
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
                $('.offcanvas-backdrop').remove();
            }, { once: true });
            loadListing();
        } else {
            toastr.error(res.message || 'Validation failed');
        }
    });

    // Delete Record
    $(document).on('click', '.delete-record-btn', function () {
        let data = $(this).data('json');
        $('#customModalBody').html(`<p>Are you sure you want to delete <b>${data.name}</b>?</p>`);
        $('#customModalSubmitButton').off('click').on('click', async function () {
            let res = await callAjax({
                formUrl: "{{ route('delete.subscription') }}",
                method: "POST",
                formData: jsonToFormData({ id: data.id })
            });
            if (res.status) {
                $('#customModal').modal('hide');
                toastr.success(res.message);
                loadListing();
            } else {
                toastr.error(res.message);
            }
        });
        $('#customModal').modal('show');
    });
});
</script>
@endsection

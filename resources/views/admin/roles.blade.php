@extends('layouts.app')
@section('title', 'Roles Management')

@section('content')
<div class="row">
    <main class="col-md-10 ms-sm-auto main-main">
        <div class="container-fluid main-dash">
            <div class="d-flex flex-wrap justify-content-between align-items-center my-3">
                <h2 class="Add-heding mb-2 mb-md-0">Roles</h2>
                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" id="add-new-record-btn">Add</button>

                </div>
                  <div class="d-flex flex-wrap justify-content-between align-items-center my-3">
                   <a href="{{ route('permissions.index') }}" class="btn btn-secondary">
                    Back to Permissions
                   </a>
                  </div>


            <div class="table-responsive">
                <table id="myTable" class="display">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Role Name</th>
                            <th>Created On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="list"></tbody>
                </table>
            </div>

            {{-- Offcanvas Form --}}
            <div class="offcanvas offcanvas-end offcanvas-size" tabindex="-1" id="offcanvasRight"
                data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="offcanvas-header">
                    <h5 id="offcanvas-body-heading">Add Role</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    <form id="roleForm" method="POST" action="{{ route('add.role') }}">
                        @csrf
                        <input type="hidden" name="id" id="id">

                        <div class="mb-3">
                            <label for="name">Role Name</label>
                            <input type="text" name="name" id="name" class="form-control">
                        </div>

                        <div class="bottom-btn text-right mt-3">
                            <button type="submit" class="btn btn-primary" id="submit_button">Submit</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Delete Modal --}}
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

    async function loadListing() {
        let res = await callAjax({ formUrl: "{{ route('list.role') }}" });
        appendListing(res);
    }

    function appendListing(response) {
        let rows = '';
        if (response.status && response.data.length > 0) {
            $.each(response.data, function (i, role) {
                rows += `<tr>
                    <td>${i+1}</td>
                    <td>${role.name}</td>
                    <td>${new Date(role.created_at).toLocaleString('en-IN')}</td>
                    <td>
                        <i class="fa fa-edit me-3 update-existing-record-btn" data-json='${JSON.stringify(role)}' data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"></i>
                        <i class="fa fa-trash delete-record-btn" data-json='${JSON.stringify(role)}'></i>
                    </td>
                </tr>`;
            });
        } else {
            rows = `<tr><td colspan="4" class="text-center">No roles found</td></tr>`;
        }

        if ($.fn.DataTable.isDataTable('#myTable')) $('#myTable').DataTable().destroy();
        $('#list').html(rows);
        $('#myTable').DataTable({ pageLength: 10 });
    }

    $(document).on('click', '#add-new-record-btn, .update-existing-record-btn', function () {
        let mode = 'add', data = {};
        $('#roleForm')[0].reset();
        $('#id').val('');
        $('#submit_button').text('Submit').show();
        $('#roleForm').attr('action', "{{ route('add.role') }}");
        $('#offcanvas-body-heading').text('Add Role');

        if ($(this).is('.update-existing-record-btn')) {
            mode = 'edit';
            data = $(this).data('json');
            $('#roleForm').attr('action', "{{ route('edit.role') }}");
            $('#offcanvas-body-heading').text('Edit Role');
            $('#submit_button').text('Update');
        }

        for (const [key, val] of Object.entries(data)) $(`#${key}`).val(val);
        $('#roleForm input').prop('disabled', false);
    });

    $('#roleForm').on('submit', async function (e) {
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

    $(document).on('click', '.delete-record-btn', function () {
        let data = $(this).data('json');
        $('#customModalBody').html(`<p>Are you sure you want to delete <b>${data.name}</b>?</p>`);
        $('#customModalSubmitButton').off('click').on('click', async function () {
            let res = await callAjax({
                formUrl: "{{ route('delete.role') }}",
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

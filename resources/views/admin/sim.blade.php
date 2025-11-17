@extends('layouts.app')
@section('title', 'SIM Master')

@section('content')

{{-- ✅ Toastr CSS --}}
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>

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
                <h2 class="Add-heding mb-2 mb-md-0">SIM Master</h2>
                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" id="add-new-record-btn">Add SIM</button>
            </div>

            <div class="table-responsive">
                <table id="myTable" class="display">
                    <thead>
                        <tr>
                            <th>Sr No.</th>
                            <th>SIM Number</th>
                            <th>Operator Name</th>
                            <th>IMEI Number</th>
                            <th>Activation Date</th>
                            <th>Expiry Date</th>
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

{{-- Offcanvas Form --}}
<div class="offcanvas offcanvas-end offcanvas-size " tabindex="-1" id="offcanvasRight"  data-bs-backdrop="static"
     data-bs-keyboard="false">
    <div class="offcanvas-header">
        <h5 class="Add-heding" id="offcanvas-body-heading">Add SIM</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <form id="simForm" method="POST" action="{{ route('Sim.Add') }}">
            <input type="hidden" id="id" name="id">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="sim_number" class="form-label">SIM Number</label>
                    <input type="text" class="form-control" id="sim_number" name="sim_number" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="operator_name" class="form-label">Operator Name</label>
                    <select class="form-control" id="operator_name" name="operator_name" required></select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="imei_number" class="form-label">IMEI Number</label>
                    <input type="text" class="form-control" id="imei_number" name="imei_number" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="activation_date" class="form-label">Activation Date</label>
                    <input type="date" class="form-control" id="activation_date" name="activation_date" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="expiry_date" class="form-label">Expiry Date</label>
                    <input type="date" class="form-control" id="expiry_date" name="expiry_date" required>
                </div>



                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-control" id="status" name="status" required></select>
                </div>
            </div>

            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-primary" id="submit_button">Submit</button>
            </div>
        </form>
    </div>
</div>

{{-- Toastr --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
$(document).ready(async function() {
    toastr.options = { closeButton: true, progressBar: true, timeOut: 2000, positionClass: 'toast-top-right' };

    // Populate Operator & Status dropdowns from AdminConfig
    function populateSelect(id, data, selected = null) {
        const select = $(id);
        select.empty();
        $.each(data, function(key, value) {
            select.append(`<option value="${key}" ${selected==key?'selected':''}>${value}</option>`);
        });
    }

    populateSelect('#operator_name', AdminConfig.sim.type);
    populateSelect('#status', AdminConfig.sim.status);

    // Load SIM Listing
    async function loadListing() {
        const res = await $.ajax({ url: "{{ route('Sim.List') }}", method: 'GET', dataType: 'json' });

        let rows = '';
        if (res.status && res.data.length > 0) {
            $.each(res.data, function(i, item) {
                rows += `
                    <tr>
                        <td>${i+1}</td>
                        <td>${item.sim_number}</td>
                        <td>${item.operator_name}</td>
                        <td>${item.imei_number}</td>
                        <td>${item.activation_date}</td>
                        <td>${item.expiry_date}</td>
                        <td>${item.status}</td>
                        <td>${item.updated_at}</td>
                        <td>
                            <i class="fa fa-edit me-3 update-existing-record-btn" data-json='${JSON.stringify(item)}' data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"></i>
                            <i class="fa fa-trash delete-record-btn" data-json='${JSON.stringify(item)}'></i>
                        </td>
                    </tr>`;
            });
        }
        // Destroy old DataTable if exists
        if ($.fn.DataTable.isDataTable('#myTable')) {
            $('#myTable').DataTable().destroy();
        }

        $('#list').html(rows);

        // Reinitialize DataTable
        $('#myTable').DataTable({ pageLength: 10, lengthChange: true });
    }


    await loadListing();

    // Add SIM
    $('#add-new-record-btn').click(function() {
        $('#simForm')[0].reset();
        $('#id').val('');
        $('#offcanvas-body-heading').text('Add SIM');
        $('#submit_button').text('Submit');
        $('#simForm').attr('action', "{{ route('Sim.Add') }}");

    });

    // Edit SIM
    $(document).on('click', '.update-existing-record-btn', function() {
        const data = $(this).data('json');
        $('#id').val(data.id);
        $('#sim_number').val(data.sim_number);
        $('#operator_name').val(data.operator_name);
        $('#imei_number').val(data.imei_number);
        $('#activation_date').val(data.activation_date);
        $('#expiry_date').val(data.expiry_date);
        $('#status').val(data.status);
        $('#offcanvas-body-heading').text('Edit SIM');
        $('#submit_button').text('Update');
        $('#simForm').attr('action', "{{ route('Sim.Edit') }}");

    });

    // Delete SIM
    $(document).on('click', '.delete-record-btn', function() {
        const data = $(this).data('json');
        if (confirm(`Are you sure to delete SIM ${data.sim_number}?`)) {
            $.post("{{ route('Sim.Delete') }}", { id: data.id, _token: "{{ csrf_token() }}" }, function(res) {
                if(res.status) toastr.success(res.message);
                else toastr.error(res.message);
                loadListing();
            });
        }
    });

    // Submit Form
    $('#simForm').submit(function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if(res.status) {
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
                } else toastr.error(res.message);
            },
            error: function() { toastr.error('Something went wrong!'); }
        });
    });
});
</script>

@endsection

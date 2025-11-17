@extends('layouts.app')
@section('title', 'Vehicle')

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
                <h2 class="Add-heding mb-2 mb-md-0">Vehicle</h2>
                <!-- Add Button -->
                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"
                        aria-controls="offcanvasRight" id="add-new-record-btn">Add</button>
            </div>

            <div class="table-responsive">
                <table id="myTable" class="display">
                    <thead>
                        <tr>
                            <th>Sr no.</th>
                            <th>Vehicle Number</th>
                            <th>Vehicle Type</th>
                            <th>RC Number</th>
                            <th>Insurance Expiry Date</th>
                            <th>Fuel Type</th>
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
<div class="offcanvas offcanvas-end offcanvas-size " tabindex="-1" id="offcanvasRight"  data-bs-backdrop="static"
     data-bs-keyboard="false" aria-labelledby="offcanvasRightLabel">
    <div class="offcanvas-header">
        <h5 class="Add-heding" id="offcanvas-body-heading"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form id="vehicle-form" method="POST" action="">
            @csrf
            <input type="hidden" name="vehicle[id]" id="vehicle_id">

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="vehicle_number">Vehicle Number</label>
                        <input type="text" name="vehicle[vehicle_number]" id="vehicle_number" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="route_area">Route Area</label>
                        <input type="text" name="vehicle[route_area]" id="route_area" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="rc_number">RC Number</label>
                        <input type="text" name="vehicle[rc_number]" id="rc_number" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="vehicle_type">Vehicle Type</label>
                        <select name="vehicle[vehicle_type]" id="vehicle_type" class="form-control select2-local" required></select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="vehicle_fuel_type">Fuel Type</label>
                        <select name="vehicle[fuel_type]" id="vehicle_fuel_type" class="form-control select2-local" required></select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="billing_date">Billing Date</label>
                        <input type="date" name="vehicle[billing_date]" id="billing_date" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="insurance_expiry">Insurance Expiry Date</label>
                        <input type="date" name="vehicle[insurance_expiry]" id="insurance_expiry" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="vehicle_status">Status</label>
                        <select name="vehicle[status]" id="vehicle_status" class="form-control select2-local" required></select>
                    </div>
                </div>
            </div>

            <div class="mt-3 text-end">
                <button type="submit" id="submit_button" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
</div>
<script>
$(document).ready(async function() {

    // Populate dropdowns from JS AdminConfig
    function populateDropdown(selectId, options, selectedValue = null) {
        const $select = $(`#${selectId}`);
        $select.empty();
        $.each(options, function(key, value) {
            const selected = (key == selectedValue) ? 'selected' : '';
            $select.append(`<option value="${key}" ${selected}>${value}</option>`);
        });
    }

    // Load vehicle data
    async function loadVehicleData() {
        const listingData = await callAjax({
            formUrl: "{{ route('Vehicle.List') }}",
            content_Type: false,
            process_Data: false,
        });
        appendListing(listingData);
    }

    // Open Add Vehicle Form
    $(document).on('click', '#add-new-record-btn', function() {
        $('#vehicle-form').trigger('reset');
        $('#vehicle_id').val('');
        $('#submit_button').text('Submit').show();
        $('#vehicle-form input, #vehicle-form select').prop('disabled', false);
        $('#offcanvas-body-heading').text('Add Vehicle');

        populateDropdown('vehicle_type', AdminConfig.vehicle.type);
        populateDropdown('vehicle_fuel_type', AdminConfig.vehicle.fuel_type);
        populateDropdown('vehicle_status', AdminConfig.vehicle.status);
    });

    // Open Update Vehicle Form
    $(document).on('click', '.update-existing-record-btn', function() {
        let data = $(this).data('json');
        $('#vehicle_id').val(data.id);
        $('#vehicle_number').val(data.vehicle_number);
        $('#route_area').val(data.route_area);
        $('#rc_number').val(data.rc_number);
        $('#billing_date').val(data.billing_date);
        $('#insurance_expiry').val(data.insurance_expiry);
        $('#submit_button').text('Update').show();
        $('#vehicle-form input, #vehicle-form select').prop('disabled', false);
        $('#offcanvas-body-heading').text('Update Vehicle');

        populateDropdown('vehicle_type', AdminConfig.vehicle.type, data.vehicle_type);
        populateDropdown('vehicle_fuel_type', AdminConfig.vehicle.fuel_type, data.fuel_type);
        populateDropdown('vehicle_status', AdminConfig.vehicle.status, data.status);
    });

    // View Vehicle
    $(document).on('click', '.view-existing-record-btn', function() {
        let data = $(this).data('json');
        $('#vehicle_id').val(data.id);
        $('#vehicle_number').val(data.vehicle_number);
        $('#route_area').val(data.route_area);
        $('#rc_number').val(data.rc_number);
        $('#billing_date').val(data.billing_date);
        $('#insurance_expiry').val(data.insurance_expiry);
        $('#submit_button').hide();
        $('#vehicle-form input, #vehicle-form select').prop('disabled', true);
        $('#offcanvas-body-heading').text('View Vehicle');

        populateDropdown('vehicle_type', AdminConfig.vehicle.type, data.vehicle_type);
        populateDropdown('vehicle_fuel_type', AdminConfig.vehicle.fuel_type, data.fuel_type);
        populateDropdown('vehicle_status', AdminConfig.vehicle.status, data.status);
    });

    // Delete Vehicle
    $(document).on('click', '.delete-record-btn', async function () {
        let data = $(this).data('json');
        $('#customModalTitle').text('Confirm Delete');
        $('#customModalBody').html(`<p>Are you sure you want to delete this vehicle?</p>`);
        $('#customModalSubmitButton').text('Delete').removeClass('btn-primary').addClass('btn-danger')
            .off('click')
            .on('click', async function () {
                let response = await callAjax({
                    formUrl: "{{ route('Vehicle.Delete') }}",
                    method: 'POST',
                    content_Type: false,
                    process_Data: false,
                    formData: jsonToFormData({'vehicle[id]': data.id}),
                    notification: { beforeSend: 'Please wait...', success: '-1' },
                    trigger: 'form:success'
                });
                if(response.status) $('#customModal').modal('hide');
            });
        $('#customModal').modal('show');
    });

    // Handle Add/Update via AJAX
    $('#vehicle-form').submit(async function(e) {
        e.preventDefault(); // Prevent normal form submit

        let vehicleId = $('#vehicle_id').val();
        let actionUrl = vehicleId ? "{{ route('Vehicle.Edit') }}" : "{{ route('Vehicle.Add') }}";

        let formData = new FormData(this);

        let response = await callAjax({
            formUrl: actionUrl,
            method: 'POST',
            formData: formData,
            content_Type: false,
            process_Data: false,
            notification: { beforeSend: 'Please wait...', success: 'Vehicle saved successfully!' },
            trigger: 'form:success'
        });

        if(response.status) {
             const offcanvasEl = document.getElementById('offcanvasRight');
            const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvasEl) || new bootstrap.Offcanvas(offcanvasEl);
            offcanvasInstance.hide();

            offcanvasEl.addEventListener('hidden.bs.offcanvas', function () {
                // Cleanup (in case Bootstrap fails to remove)
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
                $('.offcanvas-backdrop').remove();
            }, { once: true });
            loadVehicleData();
        }
    });

    // Append listing
    async function appendListing(response) {
        let rows = '';
        if(response.status && response.data.length > 0) {
            $.each(response.data, function(index, item) {
                rows += `<tr>
                    <td>${index + 1}</td>
                    <td>${item.vehicle_number}</td>
                    <td>${AdminConfig.vehicle.type[item.vehicle_type]}</td>
                    <td>${item.rc_number}</td>
                    <td>${item.insurance_expiry}</td>
                    <td>${AdminConfig.vehicle.fuel_type[item.fuel_type]}</td>
                    <td>${AdminConfig.vehicle.status[item.status] ?? 'Invalid'}</td>
                    <td>${new Date(item.updated_at).toLocaleString('en-IN', {
                        day: '2-digit', month: 'short', year: 'numeric',
                        hour: '2-digit', minute: '2-digit', hour12: true
                    })}</td>
                    <td>
                        <i class="fa fa-edit me-3 update-existing-record-btn" data-json='${JSON.stringify(item)}' data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"></i>
                        <i class="fa fa-eye me-3 view-existing-record-btn" data-json='${JSON.stringify(item)}' data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"></i>
                        <i class="fa fa-trash delete-record-btn" data-json='${JSON.stringify(item)}'></i>
                    </td>
                </tr>`;
            });
        }

        if($.fn.DataTable.isDataTable('#myTable')) $('#myTable').DataTable().destroy();
        $('#list').html(rows);
        $('#myTable').DataTable({ pageLength: 10, lengthChange: true, searching: true, destroy: true });
    }

    // Initial load
    loadVehicleData();

});
</script>


@endsection

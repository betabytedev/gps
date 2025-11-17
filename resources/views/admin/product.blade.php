@extends('layouts.app')
@section('title', 'Product')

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
                <h2 class="Add-heding mb-2 mb-md-0">Product</h2>
                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"
                        aria-controls="offcanvasRight" id="add-new-record-btn">Add</button>
            </div>

            <div class="table-responsive">
                <table id="myTable" class="display">
                    <thead>
                        <tr>
                            <th>Sr no.</th>
                            <th>Name</th>
                            <th>HSM</th>
                            <th>Price</th>
                            <th>Tax (%)</th>
                            <th>Discount (%)</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Updated On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="list"></tbody>
                </table>
            </div>


<!-- Offcanvas Form -->
<div class="offcanvas offcanvas-end offcanvas-size" tabindex="-1" id="offcanvasRight"  data-bs-backdrop="static"
     data-bs-keyboard="false">
    <div class="offcanvas-header">
        <h5 class="Add-heding" id="offcanvas-body-heading">Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <form id="product-form">
            @csrf
            <input type="hidden" name="id" id="product_id">

            <div class="row">
                <div class="col-md-6">
                    <label>Name</label>
                    <input type="text" name="name" id="product_name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label>HSM Number</label>
                    <input type="text" name="code" id="product_code" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label>Category</label>
                    <select name="category_id" id="product_category" class="form-control" required></select>
                </div>
                <div class="col-md-4">
                    <label>Price</label>
                    <input type="number" step="0.01" name="price" id="product_price" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label>Tax (%)</label>
                    <input type="number" step="0.01" name="tax" id="product_tax" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label>Discount (%)</label>
                    <input type="number" step="0.01" name="discount" id="product_discount" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label>Status</label>
                    <select name="status" id="product_status" class="form-control" required>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="mt-3 text-end">
                <button type="submit" id="submit_button" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {

    let formDataCache = null;

    // Load Customer, Vehicle, Category, SIM options
    async function loadFormData() {
        try {
            if(formDataCache) return formDataCache; // cache for repeated calls
            let response = await fetch("{{ route('Product.formdata') }}");
            let res = await response.json();
            if(res.status) {
                formDataCache = res.data;
                return res.data;
            }
            return null;
        } catch (err) {
            console.error("Failed to fetch form data", err);
            return null;
        }
    }

    function populateSelect(selectId, data, valueField, textField, selectedValue = null) {
        const $select = document.getElementById(selectId);
        $select.innerHTML = '<option value="">Select</option>';
        data.forEach(item => {
            const option = document.createElement('option');
            option.value = item[valueField];
            option.text = item[textField];
            if(selectedValue && selectedValue == item[valueField]) option.selected = true;
            $select.appendChild(option);
        });
    }

    async function fillDropdowns(selected = {}) {
        let data = await loadFormData();
        if(!data) return;
        // populateSelect('product_customer', data.customers, 'id', 'name', selected.customer_id);
        // populateSelect('product_vehicle', data.vehicles, 'id', 'vehicle_number', selected.vehicle_id);
        console.log(data.categories);
        populateSelect('product_category', data.categories, 'id', 'name', selected.category_id);
        // populateSelect('product_sim', data.sims, 'id', 'imei_number', selected.sim_id);
    }

    // Load Product list
    async function loadProductData() {
        let listingData = await callAjax({ formUrl: "{{ route('Product.List') }}", content_Type:false, process_Data:false });
        appendListing(listingData);
    }

    // Open Add form
    $('#add-new-record-btn').click(async function() {
        $('#product-form')[0].reset();
        $('#product_id').val('');
        $('#submit_button').text('Submit').show();
        $('#offcanvas-body-heading').text('Add Product');
        await fillDropdowns();
    });

    // Open Edit form
    $(document).on('click', '.update-existing-record-btn', async function() {
        let data = $(this).data('json');
        $('#product_id').val(data.id);
        $('#product_name').val(data.name);
        $('#product_code').val(data.code);
        $('#product_price').val(data.price);
        $('#product_tax').val(data.tax);
        $('#product_discount').val(data.discount);
        $('#submit_button').text('Update').show();
        $('#offcanvas-body-heading').text('Update Product');
        await fillDropdowns(data);
        $('#product_status').val(data.status);
    });

    // View Product
    $(document).on('click', '.view-existing-record-btn', async function() {
        let data = $(this).data('json');
        $('#product_id').val(data.id);
        $('#product_name').val(data.name);
        $('#product_code').val(data.code);
        $('#product_price').val(data.price);
        $('#product_tax').val(data.tax);
        $('#product_discount').val(data.discount);
        $('#submit_button').hide();
        $('#offcanvas-body-heading').text('View Product');
        await fillDropdowns(data);
        $('#product_status').val(data.status);
        $('#product-form input, #product-form select').prop('disabled', true);
    });

    // Delete Product
    $(document).on('click', '.delete-record-btn', async function() {
        let data = $(this).data('json');
        $('#customModalTitle').text('Confirm Delete');
        $('#customModalBody').html(`<p>Are you sure you want to delete this product?</p>`);
        $('#customModalSubmitButton').text('Delete').removeClass('btn-primary').addClass('btn-danger')
            .off('click')
            .on('click', async function() {
                let response = await callAjax({
                    formUrl: "{{ route('Product.Delete') }}",
                    method: 'POST',
                    formData: jsonToFormData({id: data.id}),
                    content_Type: false,
                    process_Data: false
                });
                if(response.status) $('#customModal').modal('hide');
                loadProductData();
            });
        $('#customModal').modal('show');
    });

    // Submit Add/Edit
    $('#product-form').submit(async function(e) {
        e.preventDefault();
        let productId = $('#product_id').val();
        let actionUrl = productId ? "{{ route('Product.Edit') }}" : "{{ route('Product.Add') }}";
        let formData = new FormData(this);

        let response = await callAjax({
            formUrl: actionUrl,
            method: 'POST',
            formData: formData,
            content_Type: false,
            process_Data: false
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
            loadProductData();
        }
    });

    // Append listing
    async function appendListing(response) {
        let rows = '';
        if(response.status && response.data.length > 0) {
            $.each(response.data, function(index, item) {
                rows += `<tr>
                    <td>${index+1}</td>
                    <td>${item.name}</td>
                    <td>${item.code}</td>
                    <td>${item.price ?? '-'}</td>
                    <td>${item.tax ?? '-'}</td>
                    <td>${item.discount ?? '-'}</td>
                    <td>${item.category?.name ?? '-'}</td>
                    <td>${item.status}</td>
                    <td>${new Date(item.updated_at).toLocaleString()}</td>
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
        $('#myTable').DataTable({ pageLength: 10, lengthChange:true, searching:true, destroy:true });
    }

    // Initial load
    loadProductData();

});
</script>

@endsection

@extends('layouts.app')
@section('title', 'Stock Report')

@section('content')
<style>
.modal-header.bg-primary.text-white {
    background-color: #193b79 !important;
}
div.dt-container .dt-paging .dt-paging-button.current, div.dt-container .dt-paging .dt-paging-button.current:hover {
    color: white !important;

}
</style>

<div class="row">
    <main class="col-md-10 ms-sm-auto main-main">
        <div class="container-fluid main-dash">

            <div class="d-flex flex-wrap justify-content-between align-items-center my-3">
                <h2 class="Add-heding">Stock Report</h2>
            </div>

            <table class="table table-bordered" id="stock-report-table">
                <thead>
                    <tr>
                        <th>Sr. No.</th>
                        <th>Invoice No</th>
                        <th>Item Name</th>
                        <th>Date</th>
                        <th>P_qty</th>
                        <th>S_qty</th>
                        <th>Balance Stock</th>
                    </tr>
                </thead>
                <tbody id="stock-report-body"></tbody>
                <tfoot id="stock-report-summary"></tfoot>
            </table>

<script>
$(document).ready(async function () {
    let response = await callAjax({
        formUrl: "{{ route('Report.Item_Report.List') }}",
        content_Type: false, process_Data: false,
    });
    console.log(response)
    appendListing(response);


});
function appendListing(response) {
    let rows = '';

    // ✅ Check if data exists
    if (response.status && response.data.length > 0) {
        let totalP = 0, totalS = 0, lastBalance = 0;

        $.each(response.data, function(index, row) {
            rows += `
                <tr ${row.srno === 'Total' ? 'class="table-secondary fw-bold"' : ''}>
                    <td>${row.srno}</td>
                    <td>${row.invoice_no ?? ''}</td>
                    <td>${row.item_name ?? ''}</td>
                    <td>${row.date ?? ''}</td>
                    <td>${row.P_qty}</td>
                    <td>${row.S_qty}</td>
                    <td>${row.balance_stock}</td>
                </tr>`;

            if (row.srno !== 'Total') {
                totalP += parseFloat(row.P_qty);
                totalS += parseFloat(row.S_qty);
                lastBalance = row.balance_stock;
            }
        });

        $('#stock-report-body').html(rows);
    } else {
        // ✅ Let DataTables display "No data found"
        $('#stock-report-body').empty();
    }

    // ✅ Destroy any existing DataTable instance before re-initializing
    if ($.fn.DataTable.isDataTable('#stock-report-table')) {
        $('#stock-report-table').DataTable().destroy();
    }

    // ✅ Initialize DataTable
    $('#stock-report-table').DataTable({
        pageLength: 10,
        lengthChange: true,
        searching: true,
        destroy: true,
        language: {
            emptyTable: "No data found"
        }
    });

    // ✅ Add custom filter section (only once)
    const $layoutRow = $('.dt-layout-row');
    const $lengthCell = $layoutRow.find('.dt-layout-cell.dt-layout-start').first();

    if ($layoutRow.length && $lengthCell.length && $('#filterContainer').length === 0) {
        const filterCell = `
            <div class="dt-layout-cell">
                <div id="filterContainer" class="d-flex gap-2" data-url="{{ route('Report.Item_Report.List') }}">

                    <!-- Date From -->
                    <div class="form-group">
                        <label for="date_from">Date From</label>
                        <input type="date" name="date_from" id="date_from" class="form-control" value="">
                    </div>

                    <!-- Date To -->
                    <div class="form-group">
                        <label for="date_to">Date To</label>
                        <input type="date" name="date_to" id="date_to" class="form-control" value="">
                    </div>

                    <!-- Category -->
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select name="category" id="category" class="form-control select2-local">
                            <option value="">Select Product</option>
                            <option value="1">Model-2234</option>
                            <option value="2">Model-2234</option>
                        </select>
                    </div>

                    <!-- Model -->
                    <div class="form-group">
                        <label for="model">Model</label>
                        <select name="model" id="model" class="form-control select2-local">
                            <option value="">Select Product</option>
                            <option value="1">Model-2234</option>
                            <option value="2">Model-2234</option>
                        </select>
                    </div>

                </div>
            </div>
        `;
        $lengthCell.after(filterCell);
    }
}

</script>
@endsection

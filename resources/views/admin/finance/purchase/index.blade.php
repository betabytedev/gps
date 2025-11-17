@extends('layouts.app')
@section('title', 'Purchase')

@section('content')
<style>
.hide {
  opacity: 0;
  max-height: 0;
  overflow: hidden;
  transition: all 0.4s ease-in-out;
}

/* Shown state */
.show {
  opacity: 1;
  max-height: 100%; /* adjust depending on your content height */
  transition: all 0.4s ease-in-out;
}
div.dt-container .dt-paging .dt-paging-button.current, div.dt-container .dt-paging .dt-paging-button.current:hover {
    color: white !important;
}
table .form-control {
    padding: 0 !important;
    margin: 0 !important;
    border: none !important;
}
table .form-control:focus{
    box-shadow: none !important;
}
</style>
<div class="row">
    <main class="col-md-10 ms-sm-auto main-main">
        <div class="container-fluid main-dash">
            <div class="d-flex flex-wrap justify-content-between align-items-center my-3">
                <h2 class="Add-heding">Purchase</h2>
                <button class="btn btn-primary" type="button"  id="add-purchase-form-btn">Add</button>
            </div>

            <form id="purchaseForm" class="hide">
                <!-- Supplier + Invoice -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Supplier (Branch)</label>
                        <select name="purchase[company_id]" class="form-control select2-local" id="companySelect" required>
                            <option value="">-- Select Supplier --</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label>Invoice No</label>
                        <input type="text" name="purchase[invoice_no]" id="invoice_no" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label>Purchase Date</label>
                        <input type="date" name="purchase[purchase_date]" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>
                </div>

                <!-- Purchase Items Table -->
                <h5>Purchase Items</h5>
                <table class="table table-bordered" id="itemsTable">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th width="100">Code</th>
                            <th width="100">Qty</th>
                            <th width="120">Rate</th>
                            <th width="80">Tax %</th>
                            <th width="100">Discount</th>
                            <th width="120">Total</th>
                            <th width="50">#</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="items[0][product_id]" class="form-control product-select" id="ProductSelect">
                                     <option value="">-- Select Product --</option>
                                </select>
                            </td>
                            <td><input type="text" name="items[0][code]" class="form-control code" readonly></td>
                            <td><input type="text" name="items[0][quantity]" class="form-control qty" value="1" min="1"></td>
                            <td><input type="text" name="items[0][price]" class="form-control price" value="0"></td>
                            <td><input type="text" name="items[0][tax_percent]" class="form-control tax" value="0"></td>
                            <td><input type="text" name="items[0][discount_percent]" class="form-control discount" value="0"></td>
                            <td><input type="text" name="items[0][line_total]" class="form-control lineTotal" readonly></td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm removeRow">X</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <button type="button" id="addRow" class="btn btn-success btn-sm">+ Add Item</button>

                <!-- Charges & Round Off -->
           <table class="table table-bordered mt-3" id="totalTable">
            <thead>
                <tr>
                    <th>Subtotal</th>
                    <th>Tax</th>
                    <th>Discount</th>
                    <th>Other Charges</th>
                    <th>Round Off</th>
                    <th>Grand Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <input type="text" name="purchase[subtotal]" id="subtotal" class="form-control" readonly>
                    </td>
                    <td>
                        <input type="text" name="purchase[tax_amount]" id="taxAmount" class="form-control" readonly>
                    </td>
                    <td>
                        <input type="text" name="purchase[discount_amount]" id="discountAmount" class="form-control" readonly>
                    </td>
                    <td>
                        <input type="number" name="purchase[other_charges]" id="otherCharges" class="form-control" value="0">
                    </td>
                    <td>
                        <input type="number" name="purchase[round_off]" id="roundOff" class="form-control" value="0">
                    </td>
                    <td class="table-success">
                        <input type="text" name="purchase[grand_total]" id="grandTotal" class="form-control fw-bold" readonly>
                    </td>
                </tr>
            </tbody>
           </table>



                <!-- Payments -->
                <h5>Payments</h5>
                <table class="table table-bordered" id="paymentTable">
                    <thead>
                        <tr>
                            <th>Ledger</th>
                            <th>Amount</th>
                            <th>Ref No</th>
                            <th>#</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="payments[0][method]" class="form-control">
                                <option value="">Select Ledger</option>
                                @foreach($groups as $group)
                                    <option value="{{ $group->groupCode }}">{{ $group->name }}

                                    </option>
                                @endforeach
                                </select>
                            </td>
                            <td><input type="number" name="payments[0][amount]" class="form-control paymentAmount" value="0"></td>
                            <td><input type="text" name="payments[0][reference_no]" class="form-control"></td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm removeRow">X</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <button type="button" id="addPayment" class="btn btn-success btn-sm">+ Add Payment</button>

                <!-- Final Paid / Due -->
                <div class="row mt-3">
                    <div class="col-md-4 offset-md-8">
                        <table class="table">
                            <tr>
                                <th>Paid Amount</th>
                                <td><input type="text" name="purchase[paid_amount]" id="paidAmount" class="form-control" ></td>
                            </tr>
                            <tr class="table-danger">
                                <th>Due Amount</th>
                                <td><input type="text" name="purchase[due_amount]" id="dueAmount" class="form-control" readonly></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Save -->
                <button type="submit" class="btn btn-primary btn-lg">Save Purchase</button>
            </form>



                 <div class="table-responsive">
                    <table id="myTable" class="display">
                        <thead>
                            <tr>
                                <th scope="col">Sr no.</th>
                                <th scope="col">Invoice No.</th>
                                <th scope="col">Customer Name</th>
                                <th scope="col">Branch</th>
                                <th scope="col">Tax</th>
                                <th scope="col">Total</th>
                                <th scope="col">Paid Amount</th>
                                <th scope="col">Due Amount</th>
                                <th scope="col">Updated Date</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody id="list">


                        </tbody>
                    </table>
                </div>

<script>
$(document).ready(async function() {
 let listingData = await callAjax({
        formUrl: "{{ route('Finance.Purchase.List') }}",
        content_Type: false, // ✅ do not override content-type
        process_Data: false, // ✅ prevent jQuery from processing data
    })
    appendListing(listingData);
    $("#add-purchase-form-btn").click(function() {
        $("#purchaseForm").toggleClass("show").toggleClass("hide");
    });
   // Update button: open form editable
    $(".update-existing-record-btn").click(function() {
        $("#purchaseForm").removeClass("hide").addClass("show");

        // Optional: clear form or load existing record
        const dataJson = $(this).attr("data-json");
        const data = JSON.parse(dataJson);
        // Populate form and make fields read-only
        populateForm(data, false);
        $("#purchaseForm input, #purchaseForm select, #purchaseForm textarea,#purchaseForm button").prop("disabled", false);
    });

    // View button: open form read-only
    $(".view-existing-record-btn").click(function() {
        const dataJson = $(this).attr("data-json");
        const data = JSON.parse(dataJson);

        // Populate form and make fields read-only
        populateForm(data, true);
    });



    let rowIndex = 1;

    // Fetch Companies & Products
    let CompanyData = await callAjax({ formUrl: "{{ route('list.company') }}", content_Type: false, process_Data: false });
    let ProductData = await callAjax({ formUrl: "{{ route('Product.List') }}", content_Type: false, process_Data: false });
console.log(ProductData)
    const CompanyBox = document.getElementById("companySelect");
    const ProductBox = document.getElementById("ProductSelect");

    // Populate Companies
    CompanyData.data.filter(item => item.status == 1).forEach(item => {
        console.log(item)
        let option = document.createElement("option");
        option.value = item.id;
        option.textContent = item.name;

        CompanyBox.appendChild(option);
    });

    // Populate Products
    ProductData.data.filter(item => item.status == 1).forEach(item => {
        console.log(item)
        let option = document.createElement("option");
        option.value = item.id;
        option.textContent = item.name;
        option.dataset.json = JSON.stringify(item);
        ProductBox.appendChild(option);
    });

    // Initialize select2
    $('.select2-local').each(function () {
        const $select = $(this);
        if (!$select.hasClass('select2-hidden-accessible')) {
            $select.select2({ placeholder: 'Select or Search', allowClear: true, dropdownParent: $select.closest('form'), width: '100%' });
        }
    });

    // Add Row
    $('#addRow').on('click', function() {
        let newRow = $('#itemsTable tbody tr:first').clone();
        newRow.find('select, input').each(function() {
            let name = $(this).attr('name');
            if (name) $(this).attr('name', name.replace(/\[\d+\]/, `[${rowIndex}]`));

            if ($(this).hasClass('qty')) $(this).val(1);
            else if ($(this).hasClass('price, .tax, .discount, .lineTotal')) $(this).val(0);
            else if ($(this).hasClass('code')) $(this).val('');
            else $(this).val('');
        });
        $('#itemsTable tbody').append(newRow);
        rowIndex++;
        calculateGrandTotal();
    });

    // Remove Row
    $(document).on('click', '.removeRow', function() {
        let rowCount = $('#itemsTable tbody tr').length;
        if (rowCount > 1) $(this).closest('tr').remove();
        else alert('Cannot delete the first row!');
        calculateGrandTotal();
    });

    // On product select
    $(document).on('change', '.product-select', function() {
        let selectedOption = $(this).find('option:selected');
        if (!selectedOption.attr('data-json')) return;
        let itemData = JSON.parse(selectedOption.attr('data-json'));
        let row = $(this).closest('tr');
        row.find('.code').val(itemData.code);
        row.find('.price').val(itemData.price);
        row.find('.tax').val(itemData.tax);
        row.find('.qty').val(1);
        calculateLineTotal(row);
        calculateGrandTotal();
    });

    // On qty/price/tax/discount change
    $(document).on('input', '.qty, .price, .tax, .discount', function() {
        let row = $(this).closest('tr');
        calculateLineTotal(row);
        calculateGrandTotal();
    });

    // Other charges / round off
    $('#otherCharges, #roundOff').on('input', calculateGrandTotal);

    function calculateLineTotal(row) {
        let qty = parseFloat(row.find('.qty').val()) || 0;
        let price = parseFloat(row.find('.price').val()) || 0;
        let tax = parseFloat(row.find('.tax').val()) || 0;
        let discount = parseFloat(row.find('.discount').val()) || 0;
        let total = qty * price * (1 + tax / 100);
        total -= total * (discount / 100);
        row.find('.lineTotal').val(total.toFixed(2));
    }
    function calculateGrandTotal() {
        let subtotal = 0, totalTax = 0, totalDiscount = 0;
        $('#itemsTable tbody tr').each(function() {
            let price = parseFloat($(this).find('.price').val()) || 0;
            let qty = parseFloat($(this).find('.qty').val()) || 0;
            let tax = parseFloat($(this).find('.tax').val()) || 0;
            let discount = parseFloat($(this).find('.discount').val()) || 0;

            let lineTotal = qty * price;
            totalTax += lineTotal * (tax / 100);
            totalDiscount += lineTotal * (discount / 100);
            subtotal += lineTotal;
        });

        $('#subtotal').val(subtotal);
        $('#taxAmount').val(totalTax);
        $('#discountAmount').val(totalDiscount);

        let otherCharges = parseFloat($('#otherCharges').val()) || 0;
        let roundOff = parseFloat($('#roundOff').val()) || 0;
        let grandTotal = subtotal + totalTax - totalDiscount + otherCharges + roundOff;

        $('#grandTotal').val(grandTotal);
        let paidAmount = parseFloat($('#paidAmount').val()) || 0;
    }
    function calculatePayments() {
        let total = 0;
        let grandTotal = $('#grandTotal').val();
        $(".paymentAmount").each(function () {
            let val = parseFloat($(this).val()) || 0; total += val;
        }); // prevent exceeding grand total
        if (total > grandTotal)
        {
            alert("Total payments cannot exceed Grand Total!");
            total = grandTotal;
        }
        $("#paidAmount").val(total);
        $('#dueAmount').val((grandTotal - total));
    }

    // Add new payment row
        $("#addPayment").click(function() {
            let newRow = `<tr> <td> <select name = "payments[${rowIndex}][method]"
            class = "form-control" > < option value = "cash" > Cash < /option> <option value="bank">Bank</option > < option value = "upi" > UPI < /option> <option value="credit">Credit</option > < /select> </td > < td > < input type = "number"
            name = "payments[${rowIndex}][amount]"
            class = "form-control paymentAmount"
            value = "0" > < /td> <td><input type="text" name="payments[${rowIndex}][reference_no]" class="form-control"></td > < td > < button type = "button"
            class = "btn btn-danger btn-sm removeRow" > X < /button> </td > < /tr> `;
            $("#paymentTable tbody").append(newRow);
            rowIndex++;
        });
        $(document).on("input", ".paymentAmount", function() {
            calculatePayments();
        });

    // Remove payment row
    $(document).on("click", ".removeRow", function () {
        $(this).closest("tr").remove();
        let total = 0;
        $(".paymentAmount").each(function() { total += parseFloat($(this).val()) || 0; });
        $("#paidAmount").val(total.toFixed(2));
        calculateGrandTotal();
    });
});

// Form submit
$('#purchaseForm').on('submit', function (e) {
    e.preventDefault();

    // Add selected group_code and ledger_code to hidden fields
    $('#paymentTable tbody tr').each(function(index){
        let select = $(this).find('select');
        let option = select.find('option:selected');
        $(this).find('input[name^="payments"][name$="[group_code]"]').remove();
        $(this).find('input[name^="payments"][name$="[ledger_code]"]').remove();
        $(this).append('<input type="hidden" name="payments['+index+'][group_code]" value="'+option.data('group')+'">');
        $(this).append('<input type="hidden" name="payments['+index+'][ledger_code]" value="'+option.data('ledger-code')+'">');
    });

    let formData = $(this).serialize();

    $.ajax({
        url: "{{ route('Finance.Purchase.Add') }}",
        type: "POST",
        data: formData,
        dataType: "json",
        success: function (res) {
            if (res.status) {
                alert(res.message);
                location.reload();
            } else {
                alert(res.message);
            }
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", error);
            alert("Something went wrong, please try again.");
        }
    });

});
function appendListing(response) {
    console.log(`under appendListing response: `,response)
            let rows = '';

            if (response.status && response.data.length > 0) {
                console.log('-----------------------------response.data--------------------',response.data)
                $.each(response.data, function (index, item) {
                    let tds = '';
                    // Serial number
                    tds += `<td>${index + 1}</td>`;
                    tds += `<td>${item.invoice_no}</td>`;
                    tds += `<td>${item.customer}</td>`;
                    tds += `<td>${item.branch}</td>`;
                    tds += `<td>${item.tax_amount}</td>`;
                    tds += `<td>${item.grand_total}</td>`;
                    tds += `<td>${item.paid_amount}</td>`;
                    tds += `<td>${item.due_amount}</td>`;
                    tds += `<td>${new Date(item.updated_at).toLocaleString('en-IN', {
                                day: '2-digit', month: 'short', year: 'numeric',
                                hour: '2-digit', minute: '2-digit', hour12: true
                            })}</td>`;
                    tds += `<td>
                                <i class="fa fa-edit me-3 update-existing-record-btn" data-json='${JSON.stringify(item)}'></i>
                                <i class="fa fa-eye me-3 view-existing-record-btn" data-json='${JSON.stringify(item)}'></i>
                                <i class="fa fa-trash delete-record-btn" data-json='${JSON.stringify(item)}'></i>
                            </td>`;
                    rows += `<tr>${tds}</tr>`;
                });
            }
            // Reset DataTable if already initialized
            if ($.fn.DataTable.isDataTable('#myTable')) {
                $('#myTable').DataTable().destroy();
            }

            // Render and reinitialize table
            // setTimeout(function () {
                $('#list').empty().append(rows);
            // }, 150);

            // setTimeout(function () {
                $('#myTable').DataTable({
                    pageLength: 10,
                    lengthChange: true,
                    searching: true,
                    destroy: true,

                });
}
    // Function to populate the form
async function populateForm(purchaseData, readOnly = false) {


    const data = purchaseData; // take first purchase record

    // Fill purchase form fields (except items)
    for (const key in data) {
        if (data.hasOwnProperty(key) && key !== "items") {
            const $field = $("#purchaseForm [name='purchase[" + key + "]']");
            if ($field.length) {
                if ($field.is("select")) {
                    $field.val(data[key]).trigger("change");
                } else {
                    $field.val(data[key]);
                }
            }
        }
    }

    // Handle items array
    if (Array.isArray(data.items)) {
        const $tbody = $("#itemsTable tbody");
        let ProductData = await callAjax({ formUrl: "{{ route('Product.List') }}", content_Type: false, process_Data: false });

        $tbody.empty();

        data.items.forEach((item, index) => {
            // build product select
            let productSelect = document.createElement("select");
            productSelect.name = `items[${index}][product_id]`;
            productSelect.className = "form-control product-select";

            // default option
            let defaultOption = document.createElement("option");
            defaultOption.value = "";
            defaultOption.textContent = "-- Select Product --";
            productSelect.appendChild(defaultOption);

            // populate from ProductData
            ProductData.data
                .filter(p => p.status === 1)
                .forEach(p => {
                    let option = document.createElement("option");
                    option.value = p.id;
                    option.textContent = p.name;
                    option.dataset.json = JSON.stringify(p);

                        if (parseInt(item.product_id) == parseInt(p.id)) {
                            option.setAttribute("selected", "selected"); // ✅ mark as selected
                        }

                    productSelect.appendChild(option);
                });

            const row = `
                <tr>
                    <td>${productSelect.outerHTML}</td>
                    <td><input type="text" name="items[${index}][code]" class="form-control code" value="${item.code || ""}" readonly></td>
                    <td><input type="number" name="items[${index}][quantity]" class="form-control qty" value="${item.quantity || 1}" min="1"></td>
                    <td><input type="text" name="items[${index}][price]" class="form-control price" value="${item.price || 0}"></td>
                    <td><input type="text" name="items[${index}][tax_percent]" class="form-control tax" value="${item.tax_percent || 0}"></td>
                    <td><input type="text" name="items[${index}][discount_percent]" class="form-control discount" value="${item.discount_percent || 0}"></td>
                    <td><input type="text" name="items[${index}][line_total]" class="form-control lineTotal" value="${item.line_total || 0}" readonly></td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm removeRow">X</button>
                    </td>
                </tr>
            `;
            $tbody.append(row);
        });
    }

    // Enable/disable all fields
    $("#purchaseForm input, #purchaseForm select, #purchaseForm textarea, #purchaseForm button").prop("disabled", readOnly);

    // Show the form
    $("#purchaseForm").removeClass("hide").addClass("show");
}






</script>
@endsection

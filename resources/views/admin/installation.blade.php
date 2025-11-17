@extends('layouts.app')
@section('title', 'Installation Assignments')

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
            <div class="container mt-4">

                <div class="d-flex flex-wrap justify-content-between align-items-center my-3">
                    <h2 class="Add-heding">Installation Assignments</h2>
                    <button id="showFormBtn" class="btn btn-primary mb-3">Add Assignment</button>
                </div>

                {{-- Assignment Form (hidden by default) --}}
                <form id="addAssignmentForm" style="display:none;">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label>Customer</label>
                            <select name="customer_id" id="customer_id" class="form-control">
                                <option value="">Select Customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label>Product</label>
                            <select name="product_id" id="product_id" class="form-control">
                                <option value="">Select Product</option>
                            </select>
                        </div>
                               <div class="col-md-4">
                            <label>Technician</label>
                            <select name="technician_id" class="form-control">
                                @foreach($technicians as $tech)
                                    <option value="{{ $tech->id }}">{{ $tech->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">


                        <div class="col-md-4">
                            <label>Schedule Date</label>
                            <input type="date" name="scheduled_at" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="active">Active</option>
                                <option value="completed">Completed</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Notes</label>
                        <textarea name="notes" class="form-control"></textarea>
                    </div>

                    <button type="submit" class="btn btn-success">Add Assignment</button>
                    <button type="button" id="cancelFormBtn" class="btn btn-secondary">Cancel</button>
                </form>

                {{-- Assignments Table --}}
                <div class="table-responsive mt-4">
                    <table id="myTable" class="display">
                        <thead>
                            <tr>
                                <th>Job No</th>
                                <th>Customer</th>
                                <th>Technician</th>
                                <th>Product</th>
                                <th>Status</th>
                                <th>Scheduled</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

            </div>


<script>
$(document).ready(function() {

    // Show Assignment Form
    $('#showFormBtn').click(function(){
        $('#addAssignmentForm').slideDown();
        $(this).hide();
    });

    // Cancel Form
    $('#cancelFormBtn').click(function(){
        $('#addAssignmentForm').slideUp();
        $('#showFormBtn').show();
        $('#addAssignmentForm')[0].reset();
        $('#vehicle_id, #sim_id, #product_id').html('<option value="">Select</option>');
    });

    // Populate dependent dropdowns on Customer change
    $('#customer_id').change(function() {
        var customerId = $(this).val();
        if(customerId) {
            $.ajax({
                url: "{{ route('admin.installations.customerData') }}",
                method: "POST",
                data: { customer_id: customerId },
                success: function(response){

                    //Products
                    let productOptions = '<option value="">Select Product</option>';
                    response.products.forEach(function(p){
                        productOptions += `<option value="${p.id}">${p.name}</option>`;
                    });
                    $('#product_id').html(productOptions);
                },
                error: function(){
                    toastr.error('Error fetching customer data');
                }
            });
        } else {
            $('#vehicle_id, #sim_id, #product_id').html('<option value="">Select</option>');
        }
    });

    // Load all assignments
    function loadAssignments() {
        $.ajax({
            url: "{{ route('admin.installations.formdata') }}",
            method: "GET",
            success: function(response) {
                if(response.success) {
                    let rows = '';
                    $.each(response.data, function(index, item) {
                        rows += `<tr>
                            <td>${item.job_number}</td>
                            <td>${item.customer?.name ?? 'N/A'}</td>
                            <td>${item.employee?.name ?? 'N/A'}</td>
                            <td>${item.product?.name ?? 'N/A'}</td>
                            <td>${item.status}</td>
                            <td>${item.scheduled_at ?? '-'}</td>
                            <td>
                                <button class="btn btn-danger btn-sm delete-btn" data-id="${item.id}">Delete</button>
                            </td>
                        </tr>`;
                    });
                    $('#myTable').DataTable().destroy();
                    $('#myTable tbody').html(rows);
                    $('#myTable').DataTable();
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(){
                toastr.error('Error loading data');
            }
        });
    }
    loadAssignments();

    // Add Assignment (AJAX)
    $('#addAssignmentForm').submit(function(e){
        e.preventDefault();
        $.ajax({
            url: "{{ route('admin.installations.store') }}",
            method: "POST",
            data: $(this).serialize(),
            success: function(response){
                if(response.success){
                    toastr.success(response.message);
                    $('#addAssignmentForm')[0].reset();
                    $('#addAssignmentForm').slideUp();
                    $('#showFormBtn').show();
                    loadAssignments();
                    $('#vehicle_id, #sim_id, #product_id').html('<option value="">Select</option>');
                } else {
                    toastr.error(response.message);
                }
            },
            error: function(){
                toastr.error('Something went wrong.');
            }
        });
    });

    // Delete Assignment
    $(document).on('click', '.delete-btn', function(){
        let id = $(this).data('id');
        if(confirm('Are you sure?')){
            $.ajax({
                url: `/admin/installations/${id}/delete`,
                method: "DELETE",
                data: {_token: "{{ csrf_token() }}"},
                success: function(response){
                    if(response.success){
                        toastr.success(response.message);
                        loadAssignments();
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(){
                    toastr.error('Error deleting assignment');
                }
            });
        }
    });

});
</script>
@endsection

@extends('layouts.app')
@section('title', 'Appraisals')

@section('content')
<div class="row">
    <main class="col-md-10 ms-sm-auto main-main">
        <div class="container-fluid main-dash">

            <div class="d-flex flex-wrap justify-content-between align-items-center my-3">
                <h2 class="Add-heding">Appraisals</h2>
                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight">Add Appraisal</button>
            </div>

            <div class="table-responsive">
                <table id="myTable" class="display">
                    <thead>
                        <tr>
                            <th>Sr No.</th>
                            <th>Employee</th>
                            <th>Title</th>
                            <th>Rating</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="appraisal-list"></tbody>
                </table>
            </div>

        </div>
    </main>
</div>

<!-- Offcanvas Form -->
<div class="offcanvas offcanvas-end offcanvas-size" tabindex="-1" id="offcanvasRight">
    <div class="offcanvas-header">
        <h5 class="Add-heding">Appraisal</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <form id="appraisalForm">
            @csrf
            <input type="hidden" name="appraisal_id" id="appraisal_id">

            <div class="mb-3">
                <label>Employee</label>
                <select name="employee_id" id="employee_id" class="form-control" required>
                    <option value="">Select Employee</option>
                    @foreach(\App\Models\Employee::all() as $employee)
                        <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Notes</label>
                <textarea name="notes" id="notes" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label>Rating</label>
                <select name="rating" id="rating" class="form-control">
                    <option value="">Select Rating</option>
                    @foreach(['Excellent','Good','Average','Poor'] as $rating)
                        <option value="{{ $rating }}">{{ $rating }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Appraisal Date</label>
                <input type="date" name="appraisal_date" id="appraisal_date" class="form-control" required>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-success" id="saveBtn">Save Appraisal</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {

    // Setup CSRF for all AJAX
    $.ajaxSetup({
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
    });

    async function loadAppraisals() {
        let res = await $.getJSON("{{ route('hr.appraisals.formdata') }}");
        let rows = '';
        $.each(res.data, function(i, item){
            rows += `<tr>
                <td>${i+1}</td>
                <td>${item.employee?.name || ''}</td>
                <td>${item.title}</td>
                <td>${item.rating || ''}</td>
                <td>${item.appraisal_date}</td>
                <td>
                    <i class="fa fa-edit text-primary edit-appraisal-btn" data-id="${item.id}" style="cursor:pointer;"></i>
                    &nbsp;
                    <i class="fa fa-trash text-danger delete-appraisal-btn" data-id="${item.id}" style="cursor:pointer;"></i>
                </td>
            </tr>`;
        });

        if($.fn.DataTable.isDataTable('#myTable')) $('#myTable').DataTable().destroy();
        $('#appraisal-list').html(rows);
        $('#myTable').DataTable();
    }

    loadAppraisals();

    // Open Edit Form
    $(document).on('click', '.edit-appraisal-btn', async function(){
        let id = $(this).data('id');
        let res = await $.getJSON(`{{ url('hr/appraisals') }}/${id}/edit`);
        if(res.status === 'success') {
            let data = res.data;
            $('#appraisal_id').val(data.id);
            $('#employee_id').val(data.employee_id);
            $('#title').val(data.title);
            $('#notes').val(data.notes);
            $('#rating').val(data.rating);
            $('#appraisal_date').val(data.appraisal_date);
            new bootstrap.Offcanvas(document.getElementById('offcanvasRight')).show();
        } else {
            toastr.error(res.message);
        }
    });

    // Submit Form
    $(document).on('submit', '#appraisalForm', function(e){
        e.preventDefault();
        let id = $('#appraisal_id').val();
        let url = id ? `{{ url('hr/appraisals/') }}/${id}` : `{{ url('hr/appraisals') }}`;
        let method = id ? 'POST' : 'POST'; // always POST, use _method for PUT

        let data = $(this).serializeArray();
        if(id) data.push({name: '_method', value: 'PUT'});

        $.ajax({
            url: url,
            method: method,
            data: $.param(data),
            success: function(res){
                toastr.success(res.message);
                $('#appraisalForm')[0].reset();
                $('#appraisal_id').val('');
                loadAppraisals();
                bootstrap.Offcanvas.getInstance(document.getElementById('offcanvasRight')).hide();
            },
            error: function(err){
                if(err.responseJSON?.errors){
                    $.each(err.responseJSON.errors, function(key, val){ toastr.error(val[0]); });
                } else toastr.error(err.responseJSON?.message || 'Something went wrong');
            }
        });
    });

    // Delete Appraisal
    $(document).on('click', '.delete-appraisal-btn', function(){
        if(!confirm('Are you sure?')) return;
        let id = $(this).data('id');

        $.ajax({
            url: `{{ url('hr/appraisals') }}/${id}`,
            method: 'POST',
            data: {_token: '{{ csrf_token() }}', _method: 'DELETE'},
            success: function(res){
                toastr.success(res.message);
                loadAppraisals();
            },
            error: function(err){
                toastr.error(err.responseJSON?.message || 'Something went wrong');
            }
        });
    });

});
</script>
@endsection

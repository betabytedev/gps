@extends('layouts.app')
@section('title', 'WhatsApp Templates')

@section('content')
<div class="row">
    <main class="col-md-10 ms-sm-auto main-main">
        <div class="container-fluid main-dash">
            <div class="d-flex flex-wrap justify-content-between align-items-center my-3">
                <h2 class="Add-heding mb-2 mb-md-0">WhatsApp Templates</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#whatsappModal" id="add-whatsapp-btn">Add</button>
            </div>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Active</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($templates as $t)
                        <tr data-id="{{ $t->id }}"
                            data-name="{{ $t->name }}"
                            data-body='@php echo htmlspecialchars($t->body, ENT_QUOTES); @endphp'
                            data-is_active="{{ (int)$t->is_active }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $t->name }}</td>
                            <td>{{ $t->is_active ? 'Yes' : 'No' }}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary edit-whatsapp">Edit</button>
                                <button class="btn btn-sm btn-outline-danger delete-whatsapp">Delete</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="alert alert-info mt-3">
                You can use placeholders in Body: @{{name}}, @{{company}}
            </div>

            <div class="modal fade" id="whatsappModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <form id="whatsapp-form">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Add Template</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="id" id="whatsapp_id" />
                                <div class="mb-2">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name" id="wa_name" required />
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Body</label>
                                    <textarea class="form-control" rows="8" name="body" id="wa_body" required></textarea>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" id="wa_is_active" name="is_active" checked>
                                    <label class="form-check-label" for="wa_is_active">Active</label>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" id="save-whatsapp-btn">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script>
                $(function(){
                    $('#add-whatsapp-btn').on('click', function(){ resetForm(); $('#whatsappModal .modal-title').text('Add Template'); });
                    $(document).on('click', '.edit-whatsapp', function(){
                        const tr = $(this).closest('tr');
                        $('#whatsapp_id').val(tr.data('id'));
                        $('#wa_name').val(tr.data('name'));
                        $('#wa_body').val(tr.data('body'));
                        $('#wa_is_active').prop('checked', tr.data('is_active') === 1);
                        $('#whatsappModal .modal-title').text('Edit Template');
                        $('#whatsappModal').modal('show');
                    });
                    $(document).on('click', '.delete-whatsapp', function(){
                        if(!confirm('Delete this template?')) return;
                        const id = $(this).closest('tr').data('id');
                        $.post("{{ route('CRM.WhatsApp_Templates.Delete') }}", {_token: "{{ csrf_token() }}", id}, function(r){ if(r.success){ location.reload(); }} );
                    });
                    $('#whatsapp-form').on('submit', function(e){
                        e.preventDefault();
                        const hasId = $('#whatsapp_id').val() !== '';
                        const url = hasId ? "{{ route('CRM.WhatsApp_Templates.Update') }}" : "{{ route('CRM.WhatsApp_Templates.Store') }}";
                        $.post(url, $(this).serialize(), function(r){ if(r.success){ $('#whatsappModal').modal('hide'); location.reload(); }}).fail(function(){ alert('Validation failed'); });
                    });
                    function resetForm(){ $('#whatsapp-form')[0].reset(); $('#whatsapp_id').val(''); $('#wa_is_active').prop('checked', true); }
                });
            </script>

        </div>
    </main>
</div>
@endsection

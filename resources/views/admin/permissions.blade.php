@extends('layouts.app')

@section('title', 'Manage Permissions')

@section('content')
<div class="row">
    <main class="col-md-10 ms-sm-auto main-main">
        <div class="container-fluid main-dash">
            <div class="container">
                <h2 class="mb-4">Manage Permissions</h2>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <button class="btn btn-primary" type="button" onclick="window.location='{{ route('index.role') }}'">
                        Add Role
                    </button>
                </div>

                <form id="permissionsForm">
                    @csrf
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Permission</th>
                                @foreach($roles as $role)
                                    <th>{{ $role->name }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($permissions as $permission)
                                <tr>
                                    <td>
                                        {{ $permission->label }}
                                        @if($permission->url)
                                            <br><small class="text-muted">{{ $permission->url }}</small>
                                        @endif
                                    </td>
                                    @foreach($roles as $role)
                                        @php
                                            // Convert role_ids JSON string to array safely
                                            $roleIds = json_decode($permission->role_ids, true) ?? [];
                                        @endphp
                                        <td class="text-center">
                                            <input type="checkbox"
                                                   name="roles_{{ $permission->id }}[]"
                                                   value="{{ $role->id }}"
                                                   {{ in_array($role->id, $roleIds) ? 'checked' : '' }}>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <button type="submit" class="btn btn-primary mt-3">Update Permissions</button>
                </form>
            </div>
        </div>
    </main>
</div>

{{-- Toastr CSS --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

{{-- jQuery --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

{{-- Toastr JS --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
$(document).ready(function() {
    $('#permissionsForm').on('submit', function(e) {
        e.preventDefault(); // prevent normal form submission

        let form = $(this);
        let url = "{{ route('permissions.updateRoles') }}";
        let formData = form.serialize();

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            success: function(response) {
                toastr.success('Permissions updated successfully!');
            },
            error: function(xhr) {
                let errors = xhr.responseJSON?.errors || {'error': 'Something went wrong'};
                $.each(errors, function(key, value) {
                    toastr.error(value);
                });
            }
        });
    });
});
</script>
@endsection

@extends('layouts.app')
@section('title', 'Contacts')

@section('content')

<div class="row">
    <main class="col-md-10 ms-sm-auto main-main">
        <div class="container-fluid main-dash">
            <div class="d-flex flex-wrap justify-content-between align-items-center my-3">
                <h2 class="Add-heding mb-2 mb-md-0">Contacts</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Account</th></tr></thead>
                    <tbody>
                        @foreach($contacts as $c)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ trim(($c->first_name ? $c->first_name.' ' : '').$c->last_name) }}</td>
                            <td>{{ $c->email }}</td>
                            <td>{{ $c->phone }}</td>
                            <td>{{ $c->account->name ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
}

@endsection




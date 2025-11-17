@extends('layouts.app')
@section('title', 'Ticket Resolution KPIs')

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
<div class="container-fluid mt-4">
    <h3 class="Add-heding mb-2 mb-md-0">Ticket Resolution KPIs</h3>

    {{-- ===== Summary Cards ===== --}}
    <div class="row mt-3">
        <div class="col-md-3">
            <div class="card text-center shadow-sm p-3">
                <h5>Total Tickets</h5>
                <h2>{{ $totalTickets }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm p-3">
                <h5>Resolved Tickets</h5>
                <h2>{{ $resolvedTickets }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm p-3">
                <h5>Avg Resolve Time (hrs)</h5>
                <h2>{{ $avgResolutionTime ? number_format($avgResolutionTime, 2) : '—' }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm p-3">
                <h5>Avg Closure Time (hrs)</h5>
                <h2>{{ $avgClosureTime ? number_format($avgClosureTime, 2) : '—' }}</h2>
            </div>
        </div>
    </div>

    {{-- ===== Breakdown Lists ===== --}}
    {{-- <div class="row mt-4">
        <div class="col-md-6">
            <h5>Status Breakdown</h5>
            <ul>
                @foreach($statusCounts as $status => $count)
                    <li>{{ ucfirst($status) }}: {{ $count }}</li>
                @endforeach
            </ul>
        </div>
        <div class="col-md-6">
            <h5>Priority Breakdown</h5>
            <ul>
                @foreach($priorityCounts as $priority => $count)
                    <li>{{ ucfirst($priority) }}: {{ $count }}</li>
                @endforeach
            </ul>
        </div>
    </div> --}}

    {{-- ===== Individual Ticket Table ===== --}}
    <div class="row mt-5">
        <div class="col-md-12">
            <h4 class="Add-heding mb-2 mb-md-0">Ticket-wise Resolution Details</h4>
                 <div class="table-responsive">
                <table id="myTable" class="display">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Ticket Number</th>
                            <th>Subject</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Resolved At</th>
                            <th>Closed At</th>
                            <th>Resolution Time (hrs)</th>
                            <th>Closure Time (hrs)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tickets as $ticket)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $ticket->ticket_number }}</td>
                                <td>{{ $ticket->subject }}</td>
                                <td><span class="badge bg-{{ $ticket->priority == 'high' ? 'danger' : ($ticket->priority == 'medium' ? 'warning' : 'success') }}">{{ ucfirst($ticket->priority) }}</span></td>
                                <td>{{ ucfirst(str_replace('_',' ', $ticket->status)) }}</td>
                                <td>{{ $ticket->created_at?->format('d M Y H:i') }}</td>
                                <td>{{ $ticket->resolved_at?->format('d M Y H:i') ?? '—' }}</td>
                                <td>{{ $ticket->closed_at?->format('d M Y H:i') ?? '—' }}</td>
                                <td>{{ $ticket->resolution_time ?? '—' }}</td>
                                <td>{{ $ticket->closure_time ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted">No tickets found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection


@extends('layouts.app')
@section('title', 'Pending Payments')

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
                <h3 class="Add-heding"> Pending Sales Payments</h3>
              <div class="table-responsive">
                <table id="myTable" class="display">
                    <thead>
                        <tr>
                            <th>Invoice No</th>
                            <th>Company</th>
                <th>Sale Date</th>
                <th>Grand Total</th>
                <th>Paid Amount</th>
                <th>Due Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendingPayments as $sale)
                <tr>
                    <td>{{ $sale->invoice_no }}</td>
                    <td>{{ $sale->company->name ?? 'N/A' }}</td>
                    <td>{{ $sale->sale_date }}</td>
                    <td>{{ number_format($sale->grand_total, 2) }}</td>
                    <td>{{ number_format($sale->paid_amount, 2) }}</td>
                    <td>{{ number_format($sale->due_amount, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">No pending payments</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>
@endsection

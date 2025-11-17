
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
                <h3 class="Add-heding"> Pending Purchase Payments</h3>
              <div class="table-responsive">
                <table id="myTable" class="display">
                    <thead>
                        <tr>
                            <th>Invoice No</th>
                            <th>Company</th>
                <th>Purchase Date</th>
                <th>Grand Total</th>
                <th>Paid Amount</th>
                <th>Due Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendingPayments as $purchase)
                <tr>
                    <td>{{ $purchase->invoice_no }}</td>
                    <td>{{ $purchase->company->name ?? 'N/A' }}</td>
                    <td>{{ $purchase->purchase_date }}</td>
                    <td>{{ number_format($purchase->grand_total, 2) }}</td>
                    <td>{{ number_format($purchase->paid_amount, 2) }}</td>
                    <td>{{ number_format($purchase->due_amount, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">No pending payments</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>
@endsection

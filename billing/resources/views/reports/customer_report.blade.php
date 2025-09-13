@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h3>📑 Customer Report ({{ $from }} to {{ $to }})</h3>

    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>Invoice No</th>
                <th>Bill Date</th>
                <th>Customer ID</th>
                <th>Customer Name</th>
                <th>Customer GST</th>
                <th>Subtotal</th>
                <th>Total GST</th>
                <th>Discount</th>
                <th>Other Charges</th>
                <th>Grand Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bills as $bill)
                <tr>
                    <td>{{ $bill->invoice_no }}</td>
                    <td>{{ \Carbon\Carbon::parse($bill->bill_date)->format('d-m-Y h:i A') }}</td>
                    <td>{{ $bill->customer_id }}</td>
                    <td>{{ $bill->customer->name ?? 'N/A' }}</td>
                    <td>{{ $bill->customer_gst }}</td>
                    <td>{{ number_format($bill->subtotal, 2) }}</td>
                    <td>{{ number_format($bill->total_gst, 2) }}</td>
                    <td>{{ number_format($bill->discount_amount, 2) }}</td>
                    <td>{{ number_format($bill->other_charges, 2) }}</td>
                    <td>{{ number_format($bill->grand_total, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">No records found</td>
                </tr>
            @endforelse
        </tbody>

        @if($bills->count() > 0)
        <tfoot class="table-secondary">
            <tr>
                <th colspan="5" class="text-end">Totals:</th>
                <th>{{ number_format($totalSubtotal, 2) }}</th>
                <th>{{ number_format($totalGST, 2) }}</th>
                <th>{{ number_format($totalDiscount, 2) }}</th>
                <th>{{ number_format($totalOtherCharges, 2) }}</th>
                <th><b>{{ number_format($totalGrand, 2) }}</b></th>
            </tr>
        </tfoot>
        @endif
    </table>

    <a href="{{ route('reports.customer.pdf', ['from' => $from, 'to' => $to]) }}" class="btn btn-success">⬇ Download PDF</a>
    <a href="{{ route('reports.customer.excel', ['from' => $from, 'to' => $to]) }}" class="btn btn-success">⬇ Download Excel</a>

    <a href="{{ route('reports.customer') }}" class="btn btn-secondary">⬅ Back</a>
    <a href="{{ url('/') }}" class="btn btn-success">🏠 Home</a>
</div>
@endsection

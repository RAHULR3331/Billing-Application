@extends('layouts.app')

@section('title', 'Item Sales Report')

@section('content')
<div class="container mt-5">
    <h3>📑 Item Report ({{ $from }} to {{ $to }})</h3>

    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>Invoice ID</th>
                <th>Bill Date</th>
                <th>Item ID</th>
                <th>HSN Code</th>
                <th>Item Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>GST %</th>
                <th>GST Amount</th>
                <th>Total</th>
                <th>Customer ID</th>
                <th>Customer Name</th>
                <th>Customer GST</th>
                <th>Created At</th>
                <th>Updated At</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
            <tr>
                <td>{{ $item->invoice_id }}</td>
                <td>{{ \Carbon\Carbon::parse($item->bill_date)->format('d-m-Y h:i A') }}</td>
                <td>{{ $item->item_id }}</td>
                <td>{{ $item->hsn_code }}</td>
                <td>{{ $item->item_name }}</td>
                <td>{{ number_format($item->price, 2) }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->gst_percentage }}</td>
                <td>{{ number_format($item->gst_amount, 2) }}</td>
                <td>{{ number_format($item->total, 2) }}</td>
                <td>{{ $item->customer_id }}</td>
                <td>{{ $item->customer_name }}</td>
                <td>{{ $item->customer_gst }}</td>
                <td>{{ $item->created_at }}</td>
                <td>{{ $item->updated_at }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="15" class="text-center">No records found</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($items->count() > 0)
        <a href="{{ route('reports.item.pdf', ['from' => $from, 'to' => $to]) }}" class="btn btn-success">⬇ Download PDF</a>
        <a href="{{ route('reports.item.excel', ['from' => $from, 'to' => $to]) }}" class="btn btn-success">⬇ Download Excel</a>
    @endif
    <a href="{{ route('reports.item') }}" class="btn btn-secondary">⬅ Back</a>
    <a href="{{ url('/') }}" class="btn btn-success">🏠 Home</a>
</div>
@endsection

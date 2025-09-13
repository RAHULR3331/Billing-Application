<!DOCTYPE html>
<html>
<head>
    <title>Item Report ({{ $from }} to {{ $to }})</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2, h3 { text-align: center; }
    </style>
</head>
<body>
    <h2>🏷 Item Sales Report</h2>
    <h3>From: {{ $from }} To: {{ $to }}</h3>

    <table>
        <thead>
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
                <td colspan="15" style="text-align:center;">No records found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

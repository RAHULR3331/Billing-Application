<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Invoice {{ $bill->invoice_no }}</title>
<style>
body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 12px;
    color: #333;
    margin: 0;
    padding: 0;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.company {
    text-align: left;
}

.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.table th, .table td {
    border: 1px solid #aaa;
    padding: 6px;
    word-wrap: break-word; /* Ensures long words break */
}

.right {
    text-align: right;
}

footer {
    display: flex;
    justify-content: flex-end;
}

footer table {
    border-collapse: collapse;
    margin-left: auto;
    min-width: 250px;
}

@media print {
    footer {
        page-break-after: always; /* Ensure footer is on a new page if needed */
    }
}
</style>
</head>
<body>
<div class="header">
    <div class="company">
        <h2>META SOFT</h2>
        <div>Address line 1</div>
        <div>Phone: XXXXXX</div>
        <div>GSTIN: XXXXX</div>
    </div>
    <div class="invoice-meta">
        <h3>Invoice</h3>
        <div><strong>No:</strong> {{ $bill->invoice_no }}</div>
        <div><strong>Date:</strong> {{ $bill->bill_date->format('d-m-Y') }}</div>
        <div><strong>Customer:</strong> {{ $bill->customer->name }}</div>
        <div>{{ $bill->customer->address }}</div>
        <div>{{ $bill->customer->phone_number }}</div>
        <div><strong>Customer GST:</strong> {{ $bill->customer_gst }}</div>
    </div>
</div>

<table class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>HSN Code</th>
            <th>Item</th>
            <th class="right">Price</th>
            <th class="right">Qty</th>
            <th class="right">GST %</th>
            <th class="right">GST Amt</th>
            <th class="right">Total</th>
        </tr>
    </thead>
    <tbody>
        @php $i=1; @endphp
        @foreach($bill->items as $it)
        <tr>
            <td>{{ $i++ }}</td>
            <td>{{ $it->hsn_code }}</td>
            <td>{{ $it->item_name }}</td>
            <td class="right">{{ number_format($it->price,2) }}</td>
            <td class="right">{{ $it->quantity }}</td>
            <td class="right">{{ rtrim(rtrim(number_format($it->gst_percentage,2), '0'), '.') }}%</td>
            <td class="right">{{ number_format($it->gst_amount,2) }}</td>
            <td class="right">{{ number_format($it->total,2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<footer>
    <table>
        <tr><td>Subtotal</td><td class="right">{{ number_format($bill->subtotal,2) }}</td></tr>
        <tr><td>Total GST</td><td class="right">{{ number_format($bill->total_gst,2) }}</td></tr>
        <tr><td>Discount</td><td class="right">- {{ number_format($bill->discount_amount,2) }}</td></tr>
        <tr><td>Other charges</td><td class="right">{{ number_format($bill->other_charges,2) }}</td></tr>
        <tr><td><strong>Grand Total</strong></td><td class="right"><strong>{{ number_format($bill->grand_total,2) }}</strong></td></tr>
    </table>
</footer>

</body>
</html>
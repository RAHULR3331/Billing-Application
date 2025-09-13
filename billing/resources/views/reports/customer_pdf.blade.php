<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Customer Report PDF</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px; /* Further reduced font size */
            margin: 10mm; /* Added margins */
            padding: 0;
        }
        table {
            width: 100%;
            max-width: 100%; /* Ensures it fits within the page */
            border-collapse: collapse;
            table-layout: fixed; /* Fixed layout */
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #000;
            padding: 4px; /* Reduced padding */
            text-align: left;
            word-wrap: break-word; /* Ensures long words break */
        }
        th {
            background: #ddd;
        }
        /* Column width adjustments */
        th:nth-child(1), td:nth-child(1) { width: 10%; } /* Invoice No */
        th:nth-child(2), td:nth-child(2) { width: 15%; } /* Bill Date */
        th:nth-child(3), td:nth-child(3) { width: 10%; } /* Customer ID */
        th:nth-child(4), td:nth-child(4) { width: 20%; } /* Customer Name */
        th:nth-child(5), td:nth-child(5) { width: 15%; } /* Customer GST */
        th:nth-child(6), td:nth-child(6) { width: 10%; } /* Subtotal */
        th:nth-child(7), td:nth-child(7) { width: 10%; } /* Total GST */
        th:nth-child(8), td:nth-child(8) { width: 10%; } /* Discount */
        th:nth-child(9), td:nth-child(9) { width: 10%; } /* Other Charges */
        th:nth-child(10), td:nth-child(10) { width: 10%; } /* Grand Total */

        @media print {
            table {
                page-break-inside: auto; /* Prevents breaking the table across pages */
            }
            tr {
                page-break-inside: avoid; /* Prevents breaking rows */
                page-break-after: auto; /* Allows breaks after rows if needed */
            }
        }
    </style>
</head>
<body>
    <h2>Customer Sales Report</h2>
    <p><b>Period:</b> {{ $from }} to {{ $to }}</p>

    <table>
        <thead>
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
            @foreach($bills as $bill)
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
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" style="text-align: right;">Totals:</th>
                <th>{{ number_format($totalSubtotal, 2) }}</th>
                <th>{{ number_format($totalGST, 2) }}</th>
                <th>{{ number_format($totalDiscount, 2) }}</th>
                <th>{{ number_format($totalOtherCharges, 2) }}</th>
                <th><b>{{ number_format($totalGrand, 2) }}</b></th>
            </tr>
        </tfoot>
    </table>
</body>
</html>
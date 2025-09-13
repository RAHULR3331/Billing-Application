@extends('layouts.app')

@section('title', 'Create Bill')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">🧾 Create Bill</h2>

    <form action="{{ route('bills.store') }}" method="POST">
        @csrf

        <!-- Invoice Info -->
        <div class="row mb-3">
            <div class="col-md-4">
    <label>Invoice Number</label>
    <input type="text" name="invoice_no" class="form-control" 
           value="{{ $invoice_no }}" readonly>
</div>

            <div class="col-md-4">
                <label>Bill Date</label>
                <input type="date" name="bill_date" class="form-control" value="{{ date('Y-m-d') }}">
            </div>
            <div class="col-md-4">
                <label>Customer</label>
                <!-- ADDED id="customer_select" -->
                <select name="customer_id" id="customer_select" class="form-control" required>
                    <option value="">-- Select Customer --</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->gst_number }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Item Table -->
        <h5 class="mt-4">Add Items</h5>
        <table class="table table-bordered" id="items_table">
            <thead class="table-dark">
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>GST %</th>
                    <th>GST Amt</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <select name="items[0][item_id]" class="form-control item-select" required>
                            <option value="">-- Select Item --</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}" data-price="{{ $item->price }}" data-gst="{{ $item->gst_percentage }}">
                                    {{ $item->item_name }} ({{ $item->hsn_code }})
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="number" name="items[0][price]" class="form-control price" step="0.01" required></td>
                    <td><input type="number" name="items[0][qty]" class="form-control qty" value="1" min="1" required></td>
                    <td><input type="number" name="items[0][gst]" class="form-control gst" readonly></td>
                    <td><input type="number" name="items[0][gst_amount]" class="form-control gst_amount" readonly></td>
                    <td><input type="number" name="items[0][total]" class="form-control total" readonly></td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-row">✖</button></td>
                </tr>
            </tbody>
        </table>
        <button type="button" id="add_row" class="btn btn-success btn-sm">➕ Add Row</button>

        <!-- Discount & Charges -->
        <div class="row mt-4">
            <div class="col-md-4">
                <label>Discount Amount</label>
                <input type="number" name="discount_amount" class="form-control" value="0" step="0.01">
            </div>
            <div class="col-md-4">
                <label>Other Charges</label>
                <input type="number" name="other_charges" class="form-control" value="0" step="0.01">
            </div>
        </div>

        <!-- Totals -->
        <div class="mt-4 p-3 bg-light border rounded">
            <p><b>Total GST:</b> <span id="total_gst">0</span></p>
            <p><b>Grand Total:</b> <span id="grand_total">0</span></p>
        </div>

        <!-- Hidden Inputs for submission -->
        <input type="hidden" name="total_gst" id="total_gst_input">
        <input type="hidden" name="grand_total" id="grand_total_input">

        <!-- Buttons -->
        <div class="text-center mt-3">
            <button type="submit" class="btn btn-primary">🖨 Print & Save Bill</button>
            <a href="{{ url('/') }}" class="btn btn-secondary">⬅ Back</a>
        </div>
    </form>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Select2 JS for searchable dropdown -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
let rowCount = 1;

$("#add_row").click(function () {
    let newRow = $("#items_table tbody tr:first").clone();
    newRow.find("input, select").each(function () {
        let name = $(this).attr("name");
        if (name) {
            let newName = name.replace(/\d+/, rowCount);
            $(this).attr("name", newName).val("");
        }
    });
    newRow.find(".price, .qty").val(1);
    $("#items_table tbody").append(newRow);
    rowCount++;
});

// Item selection auto-fill
$(document).on("change", ".item-select", function () {
    let price = $(this).find(":selected").data("price");
    let gst = $(this).find(":selected").data("gst");
    let row = $(this).closest("tr");
    row.find(".price").val(price);
    row.find(".gst").val(gst);
    row.find(".qty").val(1).trigger("input");
});

// Qty or price change
$(document).on("input", ".qty, .price", function () {
    let row = $(this).closest("tr");
    let price = parseFloat(row.find(".price").val()) || 0;
    let qty = parseInt(row.find(".qty").val()) || 0;
    let gstPercent = parseFloat(row.find(".gst").val()) || 0;

    let total = price * qty;
    let gstAmt = total * gstPercent / 100;

    row.find(".gst_amount").val(gstAmt.toFixed(2));
    row.find(".total").val((total + gstAmt).toFixed(2));

    calculateTotals();
});

// Remove row
$(document).on("click", ".remove-row", function () {
    if ($("#items_table tbody tr").length > 1) {
        $(this).closest("tr").remove();
        calculateTotals();
    }
});

// Calculate totals
function calculateTotals() {
    let totalGST = 0, subtotal = 0;

    $("#items_table tbody tr").each(function () {
        let gstAmt = parseFloat($(this).find(".gst_amount").val()) || 0;
        let rowTotal = parseFloat($(this).find(".total").val()) || 0;

        totalGST += gstAmt;
        subtotal += rowTotal;
    });

    let discount = parseFloat($("input[name='discount_amount']").val()) || 0;
    let otherCharges = parseFloat($("input[name='other_charges']").val()) || 0;

    let grandTotal = subtotal - discount + otherCharges;

    $("#total_gst").text(totalGST.toFixed(2));
    $("#grand_total").text(grandTotal.toFixed(2));

    // Update hidden inputs for submission
    $("#total_gst_input").val(totalGST.toFixed(2));
    $("#grand_total_input").val(grandTotal.toFixed(2));
}

// Trigger calculation on discount/other charges change
$("input[name='discount_amount'], input[name='other_charges']").on("input", function () {
    calculateTotals();
});

$(document).ready(function() {
    calculateTotals();

    // Enable Select2 for customer dropdown
    $('#customer_select').select2({
        placeholder: "-- Select Customer --",
        allowClear: true,
        width: '100%'
    });
});
</script>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
let rowCount = 1;

$("#add_row").click(function () {
    let newRow = $("#items_table tbody tr:first").clone();
    newRow.find("input, select").each(function () {
        let name = $(this).attr("name");
        if (name) {
            let newName = name.replace(/\d+/, rowCount);
            $(this).attr("name", newName).val("");
        }
    });
    newRow.find(".price, .qty").val(1);
    $("#items_table tbody").append(newRow);
    rowCount++;
});

$(document).on("change", ".item-select", function () {
    let price = $(this).find(":selected").data("price");
    let gst = $(this).find(":selected").data("gst");
    let row = $(this).closest("tr");
    row.find(".price").val(price);
    row.find(".gst").val(gst);
    row.find(".qty").val(1).trigger("input");
});

$(document).on("input", ".qty, .price", function () {
    let row = $(this).closest("tr");
    let price = parseFloat(row.find(".price").val()) || 0;
    let qty = parseInt(row.find(".qty").val()) || 0;
    let gstPercent = parseFloat(row.find(".gst").val()) || 0;

    let total = price * qty;
    let gstAmt = total * gstPercent / 100;

    row.find(".gst_amount").val(gstAmt.toFixed(2));
    row.find(".total").val((total + gstAmt).toFixed(2));

    calculateTotals();
});

$(document).on("click", ".remove-row", function () {
    if ($("#items_table tbody tr").length > 1) {
        $(this).closest("tr").remove();
        calculateTotals();
    }
});

function calculateTotals() {
    let totalGST = 0, subtotal = 0;

    $("#items_table tbody tr").each(function () {
        let gstAmt = parseFloat($(this).find(".gst_amount").val()) || 0;
        let rowTotal = parseFloat($(this).find(".total").val()) || 0;

        totalGST += gstAmt;
        subtotal += rowTotal;
    });

    let discount = parseFloat($("input[name='discount_amount']").val()) || 0;
    let otherCharges = parseFloat($("input[name='other_charges']").val()) || 0;

    let grandTotal = subtotal - discount + otherCharges;

    $("#total_gst").text(totalGST.toFixed(2));
    $("#grand_total").text(grandTotal.toFixed(2));

    $("#total_gst_input").val(totalGST.toFixed(2));
    $("#grand_total_input").val(grandTotal.toFixed(2));
}

$("input[name='discount_amount'], input[name='other_charges']").on("input", function () {
    calculateTotals();
});

$(document).ready(function() {
    calculateTotals();
    $('#customer_select').select2({
        placeholder: "-- Select Customer --",
        allowClear: true,
        width: '100%'
    });
});
</script>
@endsection

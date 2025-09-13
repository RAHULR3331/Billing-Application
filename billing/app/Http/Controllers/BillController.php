<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Bill;
use App\Models\BillItem;
use App\Models\Customer;
use App\Models\Item;

class BillController extends Controller
{
    // Show create form with auto-generated invoice number
    public function create()
    {
        $customers = Customer::all();
        $items = Item::all();

        // Get last invoice number
        $lastBill = Bill::orderBy('id', 'desc')->first();
        if ($lastBill) {
            $lastNumber = intval(substr($lastBill->invoice_no, 3));
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $invoice_no = "INV" . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return view('bill.create', compact('customers', 'items', 'invoice_no'));
    }

    // Save bill and return PDF download
    public function store(Request $request)
    {
        $request->validate([
            'bill_date'   => 'required|date',
            'customer_id' => 'required|exists:customers,id',
            'items'       => 'required|array|min:1',
            'items.*.item_id' => 'nullable|exists:items,id',
            'items.*.price'   => 'required|numeric',
            'items.*.qty'     => 'required|integer|min:1',
            'items.*.gst'     => 'required|numeric',
            'discount_amount' => 'nullable|numeric|min:0',
            'other_charges'   => 'nullable|numeric|min:0',
        ]);

        $itemsInput = $request->input('items');
        $subtotal = 0;
        $totalGst = 0;
        $grandTotal = 0;

        foreach ($itemsInput as $row) {
            $price = (float)$row['price'];
            $qty   = (int)$row['qty'];
            $gst   = (float)$row['gst'];

            $lineSubtotal = $price * $qty;
            $lineGst = round($lineSubtotal * $gst / 100, 2);
            $lineTotal = round($lineSubtotal + $lineGst, 2);

            $subtotal += $lineSubtotal;
            $totalGst += $lineGst;
            $grandTotal += $lineTotal;
        }

        $discount = (float) ($request->input('discount_amount') ?? 0);
        $otherCharges = (float) ($request->input('other_charges') ?? 0);
        $finalGrand = round($grandTotal - $discount + $otherCharges, 2);

        DB::transaction(function () use ($request, $itemsInput, $subtotal, $totalGst, $discount, $otherCharges, $finalGrand, &$bill) {
            $customer = Customer::findOrFail($request->customer_id);

            $lastBill = Bill::lockForUpdate()->orderBy('id', 'desc')->first();
            if ($lastBill) {
                $lastNumber = intval(substr($lastBill->invoice_no, 3));
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }
            $invoice_no = "INV" . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            $bill = Bill::create([
                'invoice_no'      => $invoice_no,
                'bill_date'       => $request->bill_date,
                'customer_id'     => $customer->id,
                'customer_gst'    => $customer->gst_number,
                'subtotal'        => $subtotal,
                'total_gst'       => $totalGst,
                'discount_amount' => $discount,
                'other_charges'   => $otherCharges,
                'grand_total'     => $finalGrand,
            ]);

            foreach ($itemsInput as $row) {
                $itemModel = !empty($row['item_id']) ? Item::find($row['item_id']) : null;

                $price = (float)$row['price'];
                $qty = (int)$row['qty'];
                $gst = (float)$row['gst'];
                $lineSubtotal = $price * $qty;
                $gstAmt = round($lineSubtotal * $gst / 100, 2);
                $lineTotal = round($lineSubtotal + $gstAmt, 2);

                BillItem::create([
                    'bill_id'       => $bill->id,
                    'item_id'       => $itemModel?->id,
                    'hsn_code'      => $itemModel?->hsn_code ?? ($row['hsn_code'] ?? null),
                    'item_name'     => $itemModel?->item_name ?? ($row['item_name'] ?? 'Unknown'),
                    'price'         => $price,
                    'quantity'      => $qty,
                    'gst_percentage'=> $gst,
                    'gst_amount'    => $gstAmt,
                    'total'         => $lineTotal,
                ]);
            }
        });

        $bill->load('items', 'customer');
        $pdf = \PDF::loadView('bill.invoice', compact('bill'));
        $filename = "Invoice-{$bill->invoice_no}.pdf";

        return $pdf->download($filename);
    }

    public function index()
    {
        $bills = Bill::with('customer')->orderBy('created_at','desc')->paginate(20);
        return view('bill.index', compact('bills'));
    }

    public function show(Bill $bill)
    {
        $bill->load('items','customer');
        return view('bill.show', compact('bill'));
    }

    public function pdf(Bill $bill)
    {
        $bill->load('items','customer');
        $pdf = \PDF::loadView('bill.invoice', compact('bill'));
        return $pdf->download("Invoice-{$bill->invoice_no}.pdf");
    }

    // ✅ Export bills as CSV (openable in Excel)
    public function exportCsv()
    {
        $bills = Bill::with('customer')->get();

        $filename = "bills_" . date('Y-m-d_H-i-s') . ".csv";

        $handle = fopen('php://output', 'w');
        fputcsv($handle, [
            'Invoice No', 'Bill Date', 'Customer Name', 'Customer GST',
            'Subtotal', 'Total GST', 'Discount', 'Other Charges', 'Grand Total'
        ]);

        foreach ($bills as $bill) {
            fputcsv($handle, [
                $bill->invoice_no,
                $bill->bill_date,
                $bill->customer?->name,
                $bill->customer?->gst_number,
                $bill->subtotal,
                $bill->total_gst,
                $bill->discount_amount,
                $bill->other_charges,
                $bill->grand_total,
            ]);
        }

        fclose($handle);

        return Response::make('', 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}

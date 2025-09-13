<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer; 
use App\Models\Bill;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    // Show customer report form
    public function customerReportForm()
    {
        $customers = Customer::all();
        $bills = collect(); // empty collection
        $from = null;
        $to   = null;

        return view('reports.customer_form', compact('customers', 'bills', 'from', 'to'));
    }

    // Handle POST request to generate report
    public function customerReport(Request $request)
    {
        $request->validate([
            'from' => 'required|date',
            'to' => 'required|date',
        ]);

        $from = $request->from;
        $to = $request->to;

        $bills = Bill::with('customer')
            ->whereBetween('bill_date', [$from, $to])
            ->orderBy('bill_date', 'desc')
            ->get();

        $totalSubtotal     = $bills->sum('subtotal');
        $totalGST          = $bills->sum('total_gst');
        $totalDiscount     = $bills->sum('discount_amount');
        $totalOtherCharges = $bills->sum('other_charges');
        $totalGrand        = $bills->sum('grand_total');

        return view('reports.customer_report', compact(
            'bills', 'from', 'to', 
            'totalSubtotal', 'totalGST', 'totalDiscount', 'totalOtherCharges', 'totalGrand'
        ));
    }

    // Download PDF
    public function customerReportPdf(Request $request)
    {
        $from = $request->query('from');
        $to   = $request->query('to');

        $bills = Bill::with('customer')
            ->whereBetween('bill_date', [$from, $to])
            ->orderBy('bill_date', 'desc')
            ->get();

        $totalSubtotal     = $bills->sum('subtotal');
        $totalGST          = $bills->sum('total_gst');
        $totalDiscount     = $bills->sum('discount_amount');
        $totalOtherCharges = $bills->sum('other_charges');
        $totalGrand        = $bills->sum('grand_total');

        $pdf = \PDF::loadView('reports.customer_pdf', compact(
            'bills', 'from', 'to',
            'totalSubtotal', 'totalGST', 'totalDiscount', 'totalOtherCharges', 'totalGrand'
        ));

        $filename = "Customer-Report-{$from}-to-{$to}.pdf";

        return $pdf->download($filename);
    }

    // Download Excel/CSV
    public function customerExcel(Request $request)
    {
        $from = $request->query('from');
        $to   = $request->query('to');

        $bills = DB::table('bills')
            ->join('customers', 'bills.customer_id', '=', 'customers.id')
            ->select(
                'bills.invoice_no',
                'bills.bill_date',
                'bills.customer_id',
                'customers.name as customer_name',
                'bills.customer_gst',
                'bills.subtotal',
                'bills.total_gst',
                'bills.discount_amount',
                'bills.other_charges',
                'bills.grand_total'
            )
            ->whereBetween('bills.bill_date', [$from, $to])
            ->orderBy('bills.bill_date', 'desc')
            ->get();

        $filename = "customer-report-{$from}-to-{$to}.csv";

        $response = new StreamedResponse(function () use ($bills) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Invoice No',
                'Bill Date',
                'Customer ID',
                'Customer Name',
                'Customer GST',
                'Subtotal',
                'Total GST',
                'Discount',
                'Other Charges',
                'Grand Total'
            ]);

            foreach ($bills as $bill) {
                fputcsv($handle, [
                    $bill->invoice_no,
                    $bill->bill_date,
                    $bill->customer_id,
                    $bill->customer_name,
                    $bill->customer_gst,
                    number_format($bill->subtotal, 2),
                    number_format($bill->total_gst, 2),
                    number_format($bill->discount_amount, 2),
                    number_format($bill->other_charges, 2),
                    number_format($bill->grand_total, 2),
                ]);
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', "attachment; filename={$filename}");

        return $response;
    }
    // Show item report form
public function itemReportForm()
{
    return view('reports.item_form', [
        'from' => null,
        'to' => null,
        'items' => collect(),
    ]);
}

// Generate item report
public function itemReportGenerate(Request $request)
{
    $request->validate([
        'from' => 'required|date',
        'to' => 'required|date',
    ]);

    $from = $request->from;
    $to = $request->to;

    $items = DB::table('bill_items')
        ->join('bills', 'bill_items.bill_id', '=', 'bills.id')
        ->join('customers', 'bills.customer_id', '=', 'customers.id')
        ->join('items', 'bill_items.item_id', '=', 'items.id')
        ->select(
            'bills.id as invoice_id',
            'bills.bill_date',
            'bill_items.item_id',
            'items.hsn_code',
            'items.item_name',
            'items.price',
            'bill_items.quantity',
            'items.gst_percentage',
            'bill_items.gst_amount',
            'bill_items.total',
            'bills.customer_id',
            'customers.name as customer_name',
            'customers.gst_number as customer_gst',
            'bill_items.created_at',
            'bill_items.updated_at'
        )
        ->whereBetween('bills.bill_date', [$from, $to])
        ->orderBy('bills.bill_date', 'desc')
        ->get();

    return view('reports.item_report', compact('items', 'from', 'to'));
}

// Download PDF
public function itemReportPdf(Request $request)
{
    $from = $request->query('from');
    $to = $request->query('to');

    $items = DB::table('bill_items')
        ->join('bills', 'bill_items.bill_id', '=', 'bills.id')
        ->join('customers', 'bills.customer_id', '=', 'customers.id')
        ->join('items', 'bill_items.item_id', '=', 'items.id')
        ->select(
            'bills.id as invoice_id',
            'bills.bill_date',
            'bill_items.item_id',
            'items.hsn_code',
            'items.item_name',
            'items.price',
            'bill_items.quantity',
            'items.gst_percentage',
            'bill_items.gst_amount',
            'bill_items.total',
            'bills.customer_id',
            'customers.name as customer_name',
            'customers.gst_number as customer_gst',
            'bill_items.created_at',
            'bill_items.updated_at'
        )
        ->whereBetween('bills.bill_date', [$from, $to])
        ->orderBy('bills.bill_date', 'desc')
        ->get();

    $pdf = \PDF::loadView('reports.item_pdf', compact('items', 'from', 'to'));
    $filename = "Item-Report-{$from}-to-{$to}.pdf";

    return $pdf->download($filename);
}

// Download Excel/CSV
public function itemReportExcel(Request $request)
{
    $from = $request->query('from');
    $to = $request->query('to');

    $items = DB::table('bill_items')
        ->join('bills', 'bill_items.bill_id', '=', 'bills.id')
        ->join('customers', 'bills.customer_id', '=', 'customers.id')
        ->join('items', 'bill_items.item_id', '=', 'items.id')
        ->select(
            'bills.id as invoice_id',
            'bills.bill_date',
            'bill_items.item_id',
            'items.hsn_code',
            'items.item_name',
            'items.price',
            'bill_items.quantity',
            'items.gst_percentage',
            'bill_items.gst_amount',
            'bill_items.total',
            'bills.customer_id',
            'customers.name as customer_name',
            'customers.gst_number as customer_gst',
            'bill_items.created_at',
            'bill_items.updated_at'
        )
        ->whereBetween('bills.bill_date', [$from, $to])
        ->orderBy('bills.bill_date', 'desc')
        ->get();

    $filename = "item-report-{$from}-to-{$to}.csv";

    $response = new StreamedResponse(function () use ($items) {
        $handle = fopen('php://output', 'w');

        fputcsv($handle, [
            'Invoice ID', 'Bill Date', 'Item ID', 'Hsn Code', 'Item Name', 'Price', 
            'Quantity', 'GST %', 'GST Amount', 'Total', 'Customer ID', 'Customer Name', 
            'Customer GST', 'Created At', 'Updated At'
        ]);

        foreach ($items as $item) {
            fputcsv($handle, [
                $item->invoice_id,
                $item->bill_date,
                $item->item_id,
                $item->hsn_code,
                $item->item_name,
                number_format($item->price, 2),
                $item->quantity,
                $item->gst_percentage,
                number_format($item->gst_amount, 2),
                number_format($item->total, 2),
                $item->customer_id,
                $item->customer_name,
                $item->customer_gst,
                $item->created_at,
                $item->updated_at
            ]);
        }

        fclose($handle);
    });

    $response->headers->set('Content-Type', 'text/csv');
    $response->headers->set('Content-Disposition', "attachment; filename={$filename}");

    return $response;
}

}

<?php

namespace App\Exports;

use App\Models\Bill;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CustomerReportExport implements FromCollection, WithHeadings
{
    protected $from;
    protected $to;

    public function __construct($from, $to)
    {
        $this->from = $from;
        $this->to = $to;
    }

    public function collection()
    {
        return Bill::with('customer')
            ->whereBetween('bill_date', [$this->from, $this->to])
            ->get()
            ->map(function ($bill) {
                return [
                    $bill->invoice_no,
                    $bill->bill_date->format('d-m-Y H:i'),
                    $bill->customer_id,
                    $bill->customer->name ?? 'N/A',
                    $bill->customer_gst,
                    number_format($bill->subtotal, 2),
                    number_format($bill->total_gst, 2),
                    number_format($bill->discount_amount, 2),
                    number_format($bill->other_charges, 2),
                    number_format($bill->grand_total, 2),
                ];
            });
    }

    public function headings(): array
    {
        return [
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
        ];
    }
}

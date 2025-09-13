<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillItem extends Model
{
    protected $fillable = [
        'bill_id',
        'item_id',
        'hsn_code',
        'item_name',
        'price',
        'quantity',
        'gst_percentage',
        'gst_amount',
        'total'
    ];

    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }
}

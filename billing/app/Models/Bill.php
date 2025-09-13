<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = [
        'invoice_no',
        'bill_date',
        'customer_id',
        'customer_gst',
        'subtotal',
        'total_gst',
        'discount_amount',
        'other_charges',
        'grand_total'
    ];

    // 👇 This will make sure bill_date is always a Carbon instance
    protected $casts = [
        'bill_date' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(BillItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['hsn_code', 'item_name', 'price', 'gst_percentage'];
    public function billItems()
    {
        return $this->hasMany(\App\Models\BillItem::class, 'item_id');
    }

}

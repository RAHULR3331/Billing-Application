<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['name', 'email', 'phone_number','address','gst_number'];

    public function bills()
    {
      return $this->hasMany(\App\Models\Bill::class, 'customer_id');
    }

}

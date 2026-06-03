<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    //

    // العلاقة: هذا العنصر تابع لطلب واحد
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // العلاقة: هذا العنصر يشير لمنتج معين
    public function product()
    {
        return $this->belongsTo(Product::class);
    }


    protected $fillable = [
    'order_id', 
    'product_id', 
    'quantity', 
    'price'
];
}

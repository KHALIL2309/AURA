<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //

    // العلاقة: الطلب تابع لمستخدم (زبون) واحد
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // العلاقة: الطلب يحتوي على عدة عناصر (منتجات مطلوبة)
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }


    protected $fillable = [
    'user_id', 
    'total_amount', 
    'payment_method', 
    'city', 
    'address_line', 
    'status', 
    'phone'
];


}

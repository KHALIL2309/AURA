<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //

    
    public function products() {
    return $this->hasMany(Product::class);
}


 // السماح بالكتابة في هذا الحقل فقط
    protected $fillable = ['name'];



    
}

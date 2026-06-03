<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;   // من اجل البيانات العشوائية 

class Product extends Model
{
    //
    use HasFactory; // من اجل البيانات العشوائية 
    
    public function category() {
    return $this->belongsTo(Category::class);
    }

    public function images() {
        return $this->hasMany(ProductImage::class);
    }

    protected $fillable = ['category_id', 'name', 'description', 'price', 'stock'];
    


    // ----------------------------للحصول على صورة افتراضية في حالة عدم وجود صورة-------------------

    // دالة ذكية لجلب الصورة الأولى أو صورة افتراضية
    public function getFirstImagePath()
    {
        $firstImage = $this->images->first();
        
        if ($firstImage) {
            return asset($firstImage->image_path);
        }



       return "https://picsum.photos/seed/" . $this->id . "/800/800";
        // هنا نضع رابط لصورة افتراضية فخمة تليق بهوية AURA
        // يمكنك وضع صورة محليا في public/images/default-product.jpg
        // return "https://placehold.co/600x600/001f3f/C0C0C0?text=AURA+Premium";
    }

    // --------------------------------------------------------------------------------
}

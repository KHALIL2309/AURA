<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    //

    // أضفنا (Request $request) داخل القوسين لكي يستقبل المتحكم أي بيانات قادمة من الرابط
    public function index(Request $request)
    {

        // 1. نبدأ بتجهيز استعلام جلب المنتجات (دون تنفيذه فوراً)
        $query = Product::latest();


    // 1. منطق البحث: إذا كتب المستخدم شيئاً في خانة البحث
    if ($request->has('search') && $request->search != '') {
        $search = $request->get('search');
        $query->where(function($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%");
        });
    }

        // 2. نتحقق: هل الزبون ضغط على قسم معين في الرابط؟
        if ($request->has('category_id') && $request->category_id != '') {
            // إذا كان هناك قسم، نضيف شرطاً للاستعلام لجلب منتجات هذا القسم فقط
            $query->where('category_id', $request->category_id);
        }


         // withQueryString() تضمن بقاء الفلتر عند الانتقال بين الصفحات 1، 2، 3...
            $products = $query->paginate(12)->withQueryString();

        // إرسال البيانات إلى ملف واجهة (Blade) سنقوم بإنشائه لاحقاً
         return view('products.index', compact('products'));
    
        }

        public function show($id)
        {
            // جلب المنتج مع الصور والقسم المرتبط به
            $product = Product::with(['category', 'images'])->findOrFail($id);
            
            return view('products.show', compact('product'));
        }


}

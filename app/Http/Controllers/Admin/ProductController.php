<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // للتعامل مع حذف ورفع الملفات

class ProductController extends Controller
{
    // 1. عرض قائمة المنتجات مع خاصية البحث اللحظي
    public function index(Request $request)
    {
        // نبدأ الاستعلام مع جلب اسم التصنيف المرتبط
        $query = Product::with('category');

        // التحقق من وجود كلمة بحث وتطبيق الفلترة
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            
            $query->where(function($q) use ($search) {
                // البحث في اسم المنتج
                $q->where('name', 'LIKE', "%{$search}%")
                  // البحث في وصف المنتج
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  // البحث داخل اسم التصنيف المرتبط
                  ->orWhereHas('category', function($categoryQuery) use ($search) {
                      $categoryQuery->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        // جلب النتائج مرتبة من الأحدث
        $products = $query->latest()->get();
        
        return view('admin.products.index', compact('products'));
    }

    // 2. عرض صفحة إضافة منتج جديد
    public function create()
    {
        // نحتاج لجلب التصنيفات لعرضها كقائمة منسدلة (Select) ليختار منها المدير
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    // 3. حفظ المنتج والصور في قاعدة البيانات
    public function store(Request $request)
    {
        // التحقق من صحة البيانات المدخلة
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048' // التحقق من أن المرفقات عبارة عن صور فقط
        ]);

        // إنشاء المنتج الأساسي
        $product = Product::create($request->only(['name', 'category_id', 'price', 'stock', 'description']));

        // معالجة الصور المتعددة إذا تم رفعها
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                // تخزين الصورة في مجلد products داخل الـ public disk
                $path = $image->store('products', 'public');
                
                // حفظ مسار الصورة في جدول product_images
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'storage/' . $path
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'تم إضافة المنتج بنجاح!');
    }

    
    // 3. عرض صفحة تعديل المنتج
    public function edit(Product $product)
    {
        // نجلب التصنيفات لعرضها في القائمة المنسدلة
        $categories = Category::all();
        // نمرر المنتج المراد تعديله مع التصنيفات للواجهة
        return view('admin.products.edit', compact('product', 'categories'));
    }

    // 4. تحديث بيانات المنتج والصور
    public function update(Request $request, Product $product)
    {
        // 1. التحقق من البيانات
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048' // صور جديدة إن وجدت
        ]);

        // 2. تحديث البيانات الأساسية للمنتج
        $product->update($request->only(['name', 'category_id', 'price', 'stock', 'description']));

        // 3. معالجة حذف الصور القديمة (إذا حدد المدير صوراً لحذفها)
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $image = ProductImage::find($imageId);
                if ($image) {
                    // حذف الملف الفيزيائي من الخادم
                    $path = str_replace('storage/', '', $image->image_path);
                    Storage::disk('public')->delete($path);
                    // حذف السجل من قاعدة البيانات
                    $image->delete();
                }
            }
        }


        
        // 4. إضافة صور جديدة (إذا قام المدير برفعها)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'storage/' . $path
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'تم تحديث المنتج بنجاح!');
    }



    // 4. حذف المنتج نهائياً مع صوره من الخادم
    public function destroy(Product $product)
    {
        // خطوة هندسية احترافية: حذف الملفات الفيزيائية للصور من الخادم لتوفير المساحة
        foreach ($product->images as $image) {
            $path = str_replace('storage/', '', $image->image_path);
            Storage::disk('public')->delete($path);
        }

        // الحذف من قاعدة البيانات (علاقة Cascade ستحذف السجلات المرتبطة تلقائياً)
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'تم حذف المنتج والصور المرتبطة به بنجاح!');
    }
}
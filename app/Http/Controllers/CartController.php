<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;


class CartController extends Controller
{
    //

    // عرض محتويات السلة
    public function index()
    {
        // نجلب السلة من الجلسة، وإذا لم تكن موجودة نعيد مصفوفة فارغة
        $cart = session()->get('cart', []);

        // http://aura.test/cart هذا السطر سيوقف الموقع ويطبع لك محتويات السلة فوراً عند الدهاب الى 
        // dd($cart);
        
        // نرسل السلة إلى صفحة العرض (التي سنقوم بإنشائها في الخطوة القادمة)
        return view('cart.index', compact('cart'));
    }

    // إضافة منتج إلى السلة
    public function add(Request $request, $id)
    {
        
    
    // ___________________________________________________________________________
    
        // 1. جلب المنتج من قاعدة البيانات للتأكد من وجوده وجلب سعره واسمه وصورته
        $product = Product::with('images')->findOrFail($id);
        
        // 2. استدعاء السلة الحالية من الجلسة (إذا كانت فارغة، ننشئ مصفوفة جديدة [])
        $cart = session()->get('cart', []);

       

        // جلب الكمية المطلوبة من الـ Request، وإذا لم تكن موجودة نعتبرها 1 افتراضياً
        $requestedQuantity = $request->input('quantity', 1);

        if(isset($cart[$id])) {
            // إذا كان موجوداً، نضيف الكمية المطلوبة فوق الكمية السابقة
            $cart[$id]['quantity'] += $requestedQuantity;
        } else {
            // إذا لم يكن موجوداً، نضيفه مع الكمية المطلوبة
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => $requestedQuantity,
                "price" => $product->price,
                "image" => $product->getFirstImagePath()
            ];
        }


        // . حفظ المصفوفة المحدثة داخل الجلسة (Session) مرة أخرى
        session()->put('cart', $cart);


        // -- هنا السحر الجديد الخاص بـ AJAX --
        // إذا كان الطلب قادماً عبر جافاسكربت (AJAX)، نرد عليه ببيانات JSON بدون تحديث الصفحة
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'تم إضافة ' . $product->name . ' إلى السلة',
                'cart_count' => count($cart) // نرسل العدد الجديد لتحديث العداد في الواجهة
            ]);
        }


        // . إعادة المستخدم إلى نفس الصفحة مع رسالة نجاح
        return redirect()->back()->with('success', 'تم إضافة المنتج إلى السلة بنجاح.');
    
    
        }


        

        // حذف منتج من السلة
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        // إذا كان المنتج موجوداً في السلة، نقوم بمسحه
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        // نعود لصفحة السلة مع رسالة نجاح
        return redirect()->back()->with('success', 'تم حذف المنتج من السلة بنجاح');
    }


}

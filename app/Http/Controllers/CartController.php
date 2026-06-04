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






        // تحديث كمية المنتج في السلة (باستخدام AJAX)
    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $product = Product::findOrFail($id);
            $action = $request->input('action');

            if ($action === 'increase') {
                if ($cart[$id]['quantity'] < $product->stock) {
                    $cart[$id]['quantity']++;
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'عذراً، وصلنا للحد الأقصى من المخزون المتوفر.'
                    ]);
                }
            } elseif ($action === 'decrease') {
                if ($cart[$id]['quantity'] > 1) {
                    $cart[$id]['quantity']--;
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'لا يمكن تقليل الكمية عن 1.'
                    ]);
                }
            }

            // حفظ السلة بعد التحديث
            session()->put('cart', $cart);

            // حساب السعر الإجمالي لهذا المنتج
            $itemTotal = $cart[$id]['price'] * $cart[$id]['quantity'];
            
            // حساب السعر الإجمالي للسلة ككل
            $cartTotal = 0;
            foreach ($cart as $details) {
                $cartTotal += $details['price'] * $details['quantity'];
            }

            // إرسال البيانات الجديدة للواجهة لتحديثها بدون ريفريش
            return response()->json([
                'success' => true,
                'newQuantity' => $cart[$id]['quantity'],
                'itemTotal' => number_format($itemTotal, 2) . ' د.م.',
                'cartTotal' => number_format($cartTotal, 2) . ' د.م.'
            ]);
        }

        return response()->json(['success' => false]);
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

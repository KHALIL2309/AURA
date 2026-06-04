<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'سلتك فارغة!');
        }

        return view('checkout.index', compact('cart'));
    }

    public function store(Request $request)
    {
        // 1. التحقق من صحة البيانات المرسلة
        $request->validate([
            'phone' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
        ]);

        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $details) {
            $total += $details['price'] * $details['quantity'];
        }

        // 2. بدء المعاملة لضمان تنفيذ كل الخطوات أو التراجع في حال الخطأ
        DB::beginTransaction();

        try {
            // أ- حفظ الطلب الأساسي
            $order = Order::create([
                'user_id' => auth()->id(), //  الاعتماد كلياً على المستخدم الفعلي المسجل
                'total_amount' => $total,
                'payment_method' => 'cod', 
                'city' => $request->city,
                'address_line' => $request->address,
                'status' => 'pending', 
                'phone' => $request->phone,
            ]);

            // *** التحديث الذكي لبيانات المستخدم هنا ***
            if (Auth::check()) {
                $user = Auth::user();
                
                // ملء البيانات فقط إذا كانت فارغة في قاعدة البيانات
                if (empty($user->phone)) {
                    $user->phone = $request->phone;
                }
                
                if (empty($user->city)) {
                    $user->city = $request->city;
                }
                
                // الحفظ فقط في حال تم إدخال قيم جديدة
                if ($user->isDirty()) {
                    $user->save();
                }
            }

            // ب- حفظ المنتجات وتحديث المخزون
            foreach($cart as $id => $details) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price'],
                ]);

                // تحديث المخزون في جدول المنتجات
                $product = Product::find($id);
                if ($product->stock < $details['quantity']) {
                    throw new \Exception("عذراً، المخزون غير كافٍ للمنتج: " . $product->name);
                }
                $product->decrement('stock', $details['quantity']);
            }

            DB::commit(); // اعتماد التغييرات في قاعدة البيانات
            
            session()->forget('cart'); // تنظيف السلة

            return redirect()->route('home')->with('success', 'تم تسجيل طلبك بنجاح! رقم الطلب: #' . $order->id);

        } catch (\Exception $e) {
            DB::rollback(); // التراجع عن كل شيء في حال حدوث أي خطأ
            return redirect()->back()->with('error', 'حدث خطأ أثناء معالجة طلبك: ' . $e->getMessage());
        }
    }
}
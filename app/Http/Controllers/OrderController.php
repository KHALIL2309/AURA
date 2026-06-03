<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;


class OrderController extends Controller
{
    //
    // دالة لجلب كل طلبات المستخدم الحالي
    public function index()
    {
        // استخدام المستخدم التجريبي 1 مؤقتاً حتى نبرمج Auth
        $userId = auth()->id() ?? 1; 

        // جلب الطلبات وترتيبها من الأحدث للأقدم
        $orders = Order::where('user_id', $userId)->orderBy('created_at', 'desc')->get();

        return view('orders.index', compact('orders'));
    }

    // دالة لجلب تفاصيل طلب محدد
    public function show($id)
    {
        $userId = auth()->id() ?? 1;

        // لماذا استخدمنا firstOrFail؟
        // لكي نعرض صفحة 404 إذا حاول الزبون إدخال رقم طلب لا يخصه أو غير موجود
        // لماذا استخدمنا with('items.product')؟
        // هذه تقنية تسمى Eager Loading (التحميل المسبق)، وتمنع مشكلة N+1،
        // حيث نقوم بجلب الطلب، مع محتوياته (items)، ومع بيانات المنتج نفسه (product) في استعلام واحد سريع.
        $order = Order::with('items.product')
                      ->where('id', $id)
                      ->where('user_id', $userId)
                      ->firstOrFail();

        return view('orders.show', compact('order'));
    }
}

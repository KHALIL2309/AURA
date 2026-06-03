<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class OrderController extends Controller
{
    // 1. عرض جدول جميع الطلبات
    public function index()
    {
        // جلب الطلبات مع بيانات الزبون (user) وترتيبها من الأحدث للأقدم
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    // 2. عرض تفاصيل الفاتورة لطلب محدد
    public function show(Order $order)
    {
        // جلب تفاصيل الطلب مع الزبون، ومع المنتجات المرتبطة (Eager Loading متقدم)
        $order->load(['user', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }

    // 3. تحديث حالة الطلب فقط
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            // التحقق من أن الحالة المرسلة موجودة ضمن الحالات المسموحة في قاعدة البيانات
            'status' => 'required|in:pending,delivered,cancelled'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'تم تحديث حالة الطلب بنجاح!');
    }


    // 4. توليد وتحميل فاتورة PDF
    public function generateInvoice(Order $order)
    {
        $order->load(['user', 'items.product']);
        
        // ربط البيانات بصفحة العرض الخاصة بالفاتورة وتوليد الـ PDF
        $pdf = Pdf::loadView('admin.orders.invoice', compact('order'));
        
        // تحميل الملف باسم ديناميكي يحتوي على رقم الطلب
        return $pdf->download('AURA_Invoice_ORD-' . $order->id . '.pdf');
    }
}
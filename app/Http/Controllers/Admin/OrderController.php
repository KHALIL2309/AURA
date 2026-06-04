<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class OrderController extends Controller
{

    // 1. عرض جدول جميع الطلبات مع البحث اللحظي (يشمل الحالة)
    public function index(Request $request)
    {
        $query = Order::with('user');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            
            // 1. تنظيف رقم الطلب
            $searchId = str_ireplace(['#ORD-', 'ORD-'], '', $search);

            // 2. الذكاء الاصطناعي البسيط: تحويل الكلمة العربية للحالة الإنجليزية المطابقة
            $statusMapping = null;
            if (str_contains($search, 'انتظار') || stripos($search, 'pending') !== false) {
                $statusMapping = 'pending';
            } elseif (str_contains($search, 'توصيل') || stripos($search, 'delivered') !== false) {
                $statusMapping = 'delivered';
            } elseif (str_contains($search, 'لغى') || str_contains($search, 'ملغي') || stripos($search, 'cancelled') !== false) {
                $statusMapping = 'cancelled';
            }

            // 3. بناء الاستعلام
            $query->where(function($q) use ($search, $searchId, $statusMapping) {
                $q->where('id', 'LIKE', "%{$searchId}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'LIKE', "%{$search}%");
                  });

                // إذا تعرف النظام على حالة معينة من الكلمة، يضيفها للبحث
                if ($statusMapping) {
                    $q->orWhere('status', $statusMapping);
                }
            });
        }

        $orders = $query->latest()->get();
        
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
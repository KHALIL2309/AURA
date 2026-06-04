<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // عرض قائمة الزبائن مع خاصية البحث
    public function index(Request $request)
    {
        // 1. بدء الاستعلام الأساسي (الزبائن فقط + جلب عدد الطلبات)
        $query = User::where('role', '!=', 'admin')->withCount('orders');

        // 2. التحقق من وجود كلمة بحث
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            
            // نستخدم دالة مجمعة (Closure) لكي لا يتداخل البحث مع شرط (role != admin)
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        // 3. تنفيذ الاستعلام مع الترتيب والترقيم والحفاظ على كلمة البحث في الرابط
        $customers = $query->latest()->paginate(10)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    


    public function show(User $customer)
    {
        // جلب طلبات هذا الزبون بالتحديد مرتبة من الأحدث
        $orders = $customer->orders()->latest()->paginate(10);
        
        return view('admin.customers.show', compact('customer', 'orders'));
    }

    

    // حذف زبون
    public function destroy(User $customer)
    {
        // كإجراء أمني: نمنع حذف المدير بالخطأ
        if ($customer->role === 'admin') {
            return back()->with('error', 'لا يمكن حذف حساب المدير!');
        }

        $customer->delete();
        return back()->with('success', 'تم حذف حساب الزبون بنجاح.');
    }
}
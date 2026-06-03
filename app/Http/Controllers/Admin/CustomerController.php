<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // عرض قائمة الزبائن
    public function index()
    {
        // جلب جميع المستخدمين باستثناء المدراء، مع عدد طلباتهم، وترتيبهم من الأحدث
        $customers = User::where('role', '!=', 'admin')
                         ->withCount('orders')
                         ->latest()
                         ->paginate(10);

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
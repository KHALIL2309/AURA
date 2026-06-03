@extends('admin.layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">تفاصيل الطلب: <span class="text-indigo-600">#ORD-{{ $order->id }}</span></h2>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.invoice', $order->id) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-indigo-700 transition flex items-center gap-2">
                ↓ تحميل الفاتورة (PDF)
            </a>
            <a href="{{ route('admin.orders.index') }}" class="text-gray-500 hover:text-gray-800 font-medium transition">&larr;  العودة للقائمة</a>
        </div>
    </div>

   

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-150 h-fit lg:col-span-1">
            <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b border-gray-100">معلومات الزبون</h3>
            <div class="space-y-3 text-sm text-gray-700">
                <p><span class="font-semibold text-gray-900">الاسم:</span> {{ $order->user->name ?? 'غير معروف' }}</p>
                <p><span class="font-semibold text-gray-900">رقم الهاتف:</span> {{ $order->phone }}</p>
                <p><span class="font-semibold text-gray-900">المدينة:</span> {{ $order->city }}</p>
                <p><span class="font-semibold text-gray-900">العنوان:</span> {{ $order->address_line }}</p>
                <p><span class="font-semibold text-gray-900">طريقة الدفع:</span> {{ $order->payment_method === 'cod' ? 'الدفع عند الاستلام' : 'دفع إلكتروني' }}</p>
            </div>

            <div class="mt-8 pt-4 border-t border-gray-100">
                <h4 class="font-bold text-gray-800 mb-3">تحديث حالة الطلب</h4>
                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <select name="status" class="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-hidden">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>تم التوصيل</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>ملغى</option>
                    </select>
                    <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg font-medium hover:bg-indigo-700 transition">
                        تحديث الحالة
                    </button>
                </form>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-150 lg:col-span-2">
            <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b border-gray-100">عناصر الطلب</h3>
            
            <div class="overflow-x-auto">
                <table class="w-full text-right text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 border-b border-gray-150">
                            <th class="p-3 font-semibold">المنتج</th>
                            <th class="p-3 font-semibold">سعر الوحدة</th>
                            <th class="p-3 font-semibold">الكمية</th>
                            <th class="p-3 font-semibold">المجموع</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($order->items as $item)
                            <tr>
                                <td class="p-3 font-medium text-gray-900">{{ $item->product->name ?? 'منتج محذوف' }}</td>
                                <td class="p-3 text-gray-600">{{ number_format($item->price, 2) }} د.م.</td>
                                <td class="p-3 text-gray-600">{{ $item->quantity }}</td>
                                <td class="p-3 font-bold text-gray-900">{{ number_format($item->price * $item->quantity, 2) }} د.م.</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50 border-t border-gray-200">
                        <tr>
                            <td colspan="3" class="p-4 font-bold text-left text-gray-800">الإجمالي النهائي:</td>
                            <td class="p-4 font-bold text-xl text-indigo-600">{{ number_format($order->total_amount, 2) }} د.م.</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection
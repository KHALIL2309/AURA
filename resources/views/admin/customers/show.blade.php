@extends('admin.layouts.app')

@section('content')
<div class="container mx-auto space-y-6">
    
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">الملف الشخصي للزبون</h2>
        <a href="{{ route('admin.customers.index') }}" class="text-gray-500 hover:text-gray-800 font-medium transition">&larr; العودة للقائمة</a>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center gap-6">
        <div class="w-16 h-16 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-2xl font-bold">
            {{ Str::upper(substr($customer->name, 0, 1)) }}
        </div>
        <div>
            <h3 class="text-xl font-bold text-gray-900">{{ $customer->name }}</h3>
            <div class="text-sm text-gray-500 mt-1 flex gap-4">
                <span>📧 {{ $customer->email }}</span>
                <span>📱 {{ $customer->phone ?? 'غير متوفر' }}</span>
                <span>📍 {{ $customer->city ?? 'غير محددة' }}</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">سجل طلبات الزبون</h3>
        </div>

        @if($orders->isEmpty())
            <p class="text-gray-500 text-sm text-center py-8">لم يقم هذا الزبون بأي طلبات حتى الآن.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-right text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 font-semibold border-b border-gray-100">
                            <th class="p-4">رقم الطلب</th>
                            <th class="p-4">تاريخ الطلب</th>
                            <th class="p-4">الإجمالي</th>
                            <th class="p-4">الحالة</th>
                            <th class="p-4 text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($orders as $order)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-bold text-indigo-600">#ORD-{{ $order->id }}</td>
                                <td class="p-4 text-gray-600" dir="ltr">{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                <td class="p-4 font-bold text-gray-900">{{ number_format($order->total_amount, 2) }} د.م.</td>
                                <td class="p-4">
                                    @if($order->status === 'pending')
                                        <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-xs font-semibold">قيد الانتظار</span>
                                    @elseif($order->status === 'delivered')
                                        <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-semibold">تم التوصيل</span>
                                    @else
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">ملغى</span>
                                    @endif
                                </td>
                                <td class="p-4 text-center">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="text-indigo-600 hover:underline font-medium text-sm">
                                        عرض الفاتورة
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-gray-100">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
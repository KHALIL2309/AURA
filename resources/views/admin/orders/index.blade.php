@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">

    <h2 class="text-2xl font-bold text-gray-800">إدارة الطلبات</h2>

 

    <div class="bg-white rounded-xl shadow-xs border border-gray-150 overflow-hidden">
        @if($orders->isEmpty())
            <p class="text-gray-500 text-sm text-center py-12">لا توجد طلبات حتى الآن.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-right text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 font-semibold border-b border-gray-150">
                            <th class="p-4">رقم الطلب</th>
                            <th class="p-4">الزبون</th>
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
                                <td class="p-4 text-gray-900 font-medium">{{ $order->user->name ?? 'مستخدم محذوف' }}</td>
                                <td class="p-4 text-gray-600">{{ $order->created_at->format('Y-m-d H:i') }}</td>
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
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="text-indigo-600 hover:text-indigo-900 font-medium bg-indigo-50 px-4 py-2 rounded-lg inline-block">
                                        عرض التفاصيل
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 md:py-20 font-['Tajawal']">
    <h1 class="text-3xl font-extrabold text-navy mb-8 border-r-4 border-silver pr-4">سجل طلباتي</h1>

    {{-- @forelse تعمل مثل foreach لكنها تسمح لنا بوضع @empty في حال لم تكن هناك بيانات --}}
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        @forelse($orders as $order)
            <div class="flex flex-col md:flex-row items-center justify-between p-6 border-b border-gray-50 last:border-0 hover:bg-gray-50 transition-colors">
                
                <div class="flex flex-col gap-2 mb-4 md:mb-0">
                    <span class="text-gray-500 font-bold">طلب رقم: #{{ $order->id }}</span>
                    <span class="text-sm text-gray-400"><i class="fa-regular fa-calendar"></i> {{ $order->created_at->format('Y-m-d') }}</span>
                </div>

                <div class="font-black text-navy text-lg">
                    {{ number_format($order->total_amount, 2) }} د.م.
                </div>

                <div>
                    {{-- عرض حالة الطلب بألوان مختلفة بناءً على الـ Enum --}}
                    @if($order->status == 'pending')
                        <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700">قيد المعالجة</span>
                    @elseif($order->status == 'delivered')
                        <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-green-100 text-green-700">تم التوصيل</span>
                    @else
                        <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-red-100 text-red-700">ملغي</span>
                    @endif
                </div>

                <div class="mt-4 md:mt-0">
                    <a href="{{ route('orders.show', $order->id) }}" class="bg-navy text-white px-6 py-2 rounded-xl text-sm font-bold hover:bg-matte transition-all shadow-md">
                        عرض التفاصيل
                    </a>
                </div>

            </div>
        @empty
            <div class="p-12 text-center">
                <i class="fa-solid fa-box-open text-6xl text-gray-200 mb-4"></i>
                <h3 class="text-xl font-bold text-navy mb-2">ليس لديك أي طلبات سابقة</h3>
                <p class="text-gray-500 mb-6">ابدأ التسوق الآن لاكتشاف أحدث المنتجات.</p>
                <a href="{{ route('home') }}" class="bg-navy text-white px-8 py-3 rounded-xl font-bold hover:bg-matte transition-all shadow-md">تصفح المتجر</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
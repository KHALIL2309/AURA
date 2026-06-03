@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 md:py-20 font-['Tajawal']">
    
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-extrabold text-navy border-r-4 border-silver pr-4">تفاصيل الطلب #{{ $order->id }}</h1>
        <a href="{{ route('orders.index') }}" class="text-gray-500 hover:text-navy font-bold transition-colors">
            <i class="fa-solid fa-arrow-right"></i> عودة للطلبات
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- المنتجات المشتراة (يأخذ ثلثي المساحة) --}}
        <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-xl font-bold text-navy mb-6 border-b border-gray-100 pb-4">المنتجات</h2>
            
            @foreach($order->items as $item)
                <div class="flex items-center gap-6 py-4 border-b border-gray-50 last:border-0">
                    <div class="w-20 h-20 bg-gray-50 rounded-xl overflow-hidden flex-shrink-0">
                        {{-- نستدعي صورة المنتج من العلاقة التي جلبناها عبر Eager Loading --}}
                        <img src="{{ $item->product->getFirstImagePath() }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-grow">
                        <h3 class="font-bold text-navy mb-1">{{ $item->product->name }}</h3>
                        <p class="text-sm text-gray-500">الكمية: {{ $item->quantity }}</p>
                    </div>
                    <div class="font-black text-navy">
                        {{ number_format($item->price * $item->quantity, 2) }} د.م.
                    </div>
                </div>
            @endforeach
        </div>

        {{-- تفاصيل الشحن والملخص (يأخذ ثلث المساحة) --}}
        <div class="lg:col-span-1 space-y-6">
            
            <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100">
                <h3 class="font-bold text-navy mb-4"><i class="fa-solid fa-location-dot text-silver"></i> عنوان التوصيل</h3>
                <p class="text-sm text-gray-600 mb-2"><span class="font-bold">المدينة:</span> {{ $order->city }}</p>
                <p class="text-sm text-gray-600 mb-2"><span class="font-bold">العنوان:</span> {{ $order->address_line }}</p>
                <p class="text-sm text-gray-600"><span class="font-bold">الهاتف:</span> {{ $order->phone }}</p>
            </div>

            <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100">
                <h3 class="font-bold text-navy mb-4"><i class="fa-solid fa-receipt text-silver"></i> ملخص الدفع</h3>
                <div class="flex justify-between text-sm mb-2 text-gray-600">
                    <span>طريقة الدفع:</span>
                    <span>{{ $order->payment_method == 'cod' ? 'الدفع عند الاستلام' : 'دفع إلكتروني' }}</span>
                </div>
                <div class="flex justify-between font-black text-xl text-navy mt-4 pt-4 border-t border-gray-200">
                    <span>الإجمالي:</span>
                    <span>{{ number_format($order->total_amount, 2) }} د.م.</span>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 font-['Tajawal']">
    <h1 class="text-3xl font-black text-navy mb-10">إتمام الطلب</h1>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            
            {{-- قسم بيانات الشحن --}}
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h2 class="text-xl font-bold text-navy mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-truck text-silver"></i> معلومات الشحن
                </h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">رقم الهاتف</label>
                        {{-- سحب رقم الهاتف تلقائياً --}}
                        <input type="text" name="phone" value="{{ old('phone', Auth::check() ? Auth::user()->phone : '') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-navy focus:ring-0 outline-none transition-all">
                    </div>
                    
                    <div >
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">المدينة</label>
                            {{-- سحب المدينة تلقائياً --}}
                            <input type="text" name="city" value="{{ old('city', Auth::check() ? Auth::user()->city : '') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-navy focus:ring-0 outline-none transition-all">
                        </div>
                        
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">العنوان بالتفصيل</label>
                        <textarea name="address" rows="3" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-navy focus:ring-0 outline-none transition-all">{{ old('address') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- قسم ملخص الطلب --}}
            <div class="bg-gray-50 p-8 rounded-3xl border border-gray-100 h-fit">
                <h2 class="text-xl font-bold text-navy mb-6">ملخص الطلب</h2>
                
                <div class="space-y-4 mb-6">
                    @php $total = 0; @endphp
                    @foreach($cart as $details)
                        @php $total += $details['price'] * $details['quantity']; @endphp
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-600">{{ $details['name'] }} (x{{ $details['quantity'] }})</span>
                            <span class="font-bold text-navy">{{ number_format($details['price'] * $details['quantity'], 2) }} د.م.</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-gray-200 pt-6 mb-8">
                    <div class="flex justify-between text-2xl font-black text-navy">
                        <span>الإجمالي الكلي:</span>
                        <span>{{ number_format($total, 2) }} د.م.</span>
                    </div>
                    <p class="text-xs text-gray-400 mt-2">* الدفع سيكون نقداً عند الاستلام</p>
                </div>

                <button type="submit" class="w-full bg-navy text-white py-4 rounded-xl font-bold hover:bg-matte transition-all duration-300 shadow-xl shadow-navy/20 flex items-center justify-center gap-3">
                    <i class="fa-solid fa-check-double"></i>
                    تأكيد الطلب النهائي
                </button>
            </div>
        </div>
    </form>
</div>
@endsection




<!-- @extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 font-['Tajawal']">
    <h1 class="text-3xl font-black text-navy mb-10">إتمام الطلب</h1>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            
            {{-- قسم بيانات الشحن --}}
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h2 class="text-xl font-bold text-navy mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-truck text-silver"></i> معلومات الشحن
                </h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">رقم الهاتف</label>
                        <input type="text" name="phone" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-navy focus:ring-0 outline-none transition-all">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">المدينة</label>
                            <input type="text" name="city" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-navy focus:ring-0 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">الرمز البريدي</label>
                            <input type="text" name="zip" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-navy focus:ring-0 outline-none transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">العنوان بالتفصيل</label>
                        <textarea name="address" rows="3" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-navy focus:ring-0 outline-none transition-all"></textarea>
                    </div>
                </div>
            </div>

            {{-- قسم ملخص الطلب --}}
            <div class="bg-gray-50 p-8 rounded-3xl border border-gray-100 h-fit">
                <h2 class="text-xl font-bold text-navy mb-6">ملخص الطلب</h2>
                
                <div class="space-y-4 mb-6">
                    @php $total = 0; @endphp
                    @foreach($cart as $details)
                        @php $total += $details['price'] * $details['quantity']; @endphp
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-600">{{ $details['name'] }} (x{{ $details['quantity'] }})</span>
                            <span class="font-bold text-navy">{{ number_format($details['price'] * $details['quantity'], 2) }} د.م.</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-gray-200 pt-6 mb-8">
                    <div class="flex justify-between text-2xl font-black text-navy">
                        <span>الإجمالي الكلي:</span>
                        <span>{{ number_format($total, 2) }} د.م.</span>
                    </div>
                    <p class="text-xs text-gray-400 mt-2">* الدفع سيكون نقداً عند الاستلام</p>
                </div>

                <button type="submit" class="w-full bg-navy text-white py-4 rounded-xl font-bold hover:bg-matte transition-all duration-300 shadow-xl shadow-navy/20 flex items-center justify-center gap-3">
                    <i class="fa-solid fa-check-double"></i>
                    تأكيد الطلب النهائي
                </button>
            </div>
        </div>
    </form>
</div>
@endsection -->
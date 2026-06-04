@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 md:py-20 font-['Tajawal']">
    <h1 class="text-3xl md:text-4xl font-extrabold text-navy mb-8 border-r-4 border-silver pr-4">سلة المشتريات</h1>

    {{-- الشرط الأول: هل السلة موجودة وتحتوي على منتجات؟ --}}
    @if(session('cart') && count(session('cart')) > 0)
        
        <div class="flex flex-col lg:flex-row gap-8">
            
            {{-- القسم الأول: قائمة المنتجات (يأخذ ثلثي الشاشة) --}}
            <div class="w-full lg:w-2/3 bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                @php $total = 0; @endphp
                
                {{-- حلقة تكرار للمرور على كل منتج في السلة --}}
                @foreach(session('cart') as $id => $details)
                    @php $total += $details['price'] * $details['quantity']; @endphp
                    
                    <div class="flex flex-col sm:flex-row items-center justify-between border-b border-gray-50 py-6 last:border-0 group">
                        
                        <div class="flex items-center gap-6 w-full sm:w-auto mb-4 sm:mb-0">
                            <div class="w-24 h-24 rounded-2xl overflow-hidden bg-gray-50 flex-shrink-0 border border-gray-100">
                                <img src="{{ $details['image'] }}" alt="{{ $details['name'] }}" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h3 class="font-bold text-navy text-lg mb-1">{{ $details['name'] }}</h3>
                                <p class="text-gray-500 font-medium">{{ number_format($details['price'], 2) }} د.م.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-6">
                            <div class="flex items-center gap-1 bg-gray-50 p-1 rounded-xl border border-gray-100">
    
                                <button onclick="updateCartQuantity('{{ $id }}', 'increase')" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white text-navy hover:bg-gray-200 transition shadow-sm font-bold active:scale-95">
                                    +
                                </button>

                                <div id="qty-{{ $id }}" class="font-bold text-navy w-8 text-center">
                                    {{ $details['quantity'] }}
                                </div>

                                <button onclick="updateCartQuantity('{{ $id }}', 'decrease')" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white text-navy hover:bg-gray-200 transition shadow-sm font-bold active:scale-95">
                                    -
                                </button>
                                
                            </div>
                            
                            <div id="item-total-{{ $id }}" class="font-black text-navy text-lg w-24 text-center">
                                {{ number_format($details['price'] * $details['quantity'], 2) }}
                            </div>

                            <form action="{{ route('cart.remove', $id) }}" method="POST" class="inline m-0 p-0">
                                @csrf
                                <button type="submit" class="text-gray-300 hover:text-red-500 transition-colors duration-300 p-2" title="حذف المنتج">
                                    <i class="fa-solid fa-trash-can text-xl"></i>
                                </button>
                            </form>

                        </div>
                    </div>
                @endforeach
            </div>

            {{-- القسم الثاني: ملخص الطلب (يأخذ ثلث الشاشة) --}}
            <div class="w-full lg:w-1/3">
                <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100 sticky top-24 shadow-sm">
                    <h3 class="text-xl font-bold text-navy mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-receipt text-silver"></i> ملخص الطلب
                    </h3>
                    
                    <div class="space-y-4 mb-6 text-gray-600 font-medium">
                        <div class="flex justify-between">
                            <span>المجموع الفرعي:</span>
                            <span id="cart-subtotal">{{ number_format($total, 2) }} د.م.</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-200 pb-6">
                            <span>رسوم التوصيل:</span>
                            <span class="text-green-600 font-bold">مجاني</span>
                        </div>
                    </div>
                    
                    <div class="flex justify-between mb-8 text-2xl font-black text-navy">
                        <span>الإجمالي:</span>
                        <span id="cart-total">{{ number_format($total, 2) }} د.م.</span>
                    </div>
                    

                    @auth
                        <a href="{{ route('checkout.index') }}" class="w-full bg-navy text-white py-4 rounded-xl font-bold hover:bg-matte transition-all duration-300 shadow-lg shadow-navy/20 flex items-center justify-center space-x-reverse space-x-3 active:scale-95">
                            <span>متابعة الدفع</span>
                            <i class="fa-solid fa-arrow-left"></i>
                        </a>
                    @endauth

                    @guest
                        <button onclick="showGuestWarning()" class="w-full bg-navy text-white py-4 rounded-xl font-bold hover:bg-matte transition-all duration-300 shadow-lg shadow-navy/20 flex items-center justify-center space-x-reverse space-x-3 active:scale-95">
                            <span>متابعة الدفع</span>
                            <i class="fa-solid fa-arrow-left"></i>
                        </button>
                    @endguest
                    
                    
                </div>
            </div>

        </div>

    {{-- في حالة كانت السلة فارغة --}}
    @else
        <div class="text-center bg-white rounded-3xl shadow-sm border border-gray-100 py-20 flex flex-col items-center">
            <div class="w-32 h-32 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                <i class="fa-solid fa-cart-shopping text-6xl text-silver"></i>
            </div>
            <h2 class="text-2xl font-bold text-navy mb-3">سلتك فارغة حالياً!</h2>
            <p class="text-gray-500 mb-8 max-w-md">يبدو أنك لم تضف أي منتجات من تشكيلة AURA الفاخرة إلى سلتك بعد.</p>
            <a href="{{ route('home') }}" class="bg-navy text-white px-10 py-4 rounded-full font-bold hover:bg-matte transition-all duration-300 shadow-md flex items-center gap-2">
                <i class="fa-solid fa-store"></i> العودة للتسوق
            </a>
        </div>
    @endif

</div>








<script>
    // تطوير دالة التنبيه لتدعم الألوان المختلفة (خطأ أو تحذير)
    function showToast(message, type = 'error') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');

        // تحديد الألوان والأيقونات حسب نوع التنبيه
        let bgClass = 'bg-red-50 text-red-600 border-red-200';
        let icon = '<i class="fa-solid fa-circle-exclamation"></i>';
        
        if (type === 'warning') {
            bgClass = 'bg-amber-50 text-amber-600 border-amber-200';
            icon = '<i class="fa-solid fa-user-shield"></i>';
        }

        toast.className = `flex items-center gap-3 px-6 py-4 rounded-xl border shadow-lg transition-all duration-500 opacity-0 translate-y-[-1rem] ${bgClass}`;
        
        toast.innerHTML = `
            <div class="text-xl">${icon}</div>
            <div class="font-bold font-['Tajawal']">${message}</div>
        `;

        container.appendChild(toast);

        setTimeout(() => {
            toast.classList.remove('opacity-0', 'translate-y-[-1rem]');
            toast.classList.add('opacity-100', 'translate-y-0');
        }, 10);

        setTimeout(() => {
            toast.classList.remove('opacity-100', 'translate-y-0');
            toast.classList.add('opacity-0', 'translate-y-[-1rem]');
            setTimeout(() => toast.remove(), 500); 
        }, 3000);
    }

    // دالة خاصة بالزائر غير المسجل
    function showGuestWarning() {
        // إظهار تنبيه باللون الأصفر الأنيق
        showToast('عذراً، يجب عليك تسجيل الدخول أو إنشاء حساب أولاً لإتمام عملية الشراء.', 'warning');
        
        // تحويله لصفحة تسجيل الدخول تلقائياً بعد ثانيتين لمنحه وقتاً لقراءة الرسالة
        setTimeout(() => {
            window.location.href = "{{ route('login') }}";
        }, 2500);
    }

    // دالة تحديث السلة عبر AJAX المعتمدة سابقاً
    function updateCartQuantity(productId, action) {
        fetch(`/cart/update/${productId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ action: action })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById(`qty-${productId}`).innerText = data.newQuantity;
                document.getElementById(`item-total-${productId}`).innerText = data.itemTotal;
                document.getElementById('cart-subtotal').innerText = data.cartTotal;
                document.getElementById('cart-total').innerText = data.cartTotal;
            } else {
                showToast(data.message, 'error');
            }
        })
        .catch(error => console.error('Error:', error));
    }
</script>



<!-- حاوية التنبيهات الاحترافية (Toast Container) -->
<div id="toast-container" class="fixed top-24 left-1/2 transform -translate-x-1/2 z-50 flex flex-col gap-3 pointer-events-none"></div>


@endsection
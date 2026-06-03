@extends('layouts.app')

@section('content')
{{-- أضفنا max-w-6xl لضبط العرض الأقصى وتقليل py-20 إلى py-12 --}}
<div class="container mx-auto px-4 py-8 md:py-12 font-['Tajawal'] max-w-6xl">
    
    <nav class="flex mb-6 text-sm text-gray-500 font-medium">
        <a href="{{ route('home') }}" class="hover:text-navy transition-colors">الرئيسية</a>
        <span class="mx-3 text-silver">/</span>
        <a href="{{ route('home', ['category_id' => $product->category_id]) }}" class="hover:text-navy transition-colors">{{ $product->category->name }}</a>
        <span class="mx-3 text-silver">/</span>
        <span class="text-navy font-bold">{{ $product->name }}</span>
    </nav>

    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100 flex flex-col lg:flex-row">
        
        <div class="w-full lg:w-1/2 bg-gray-50/50 p-6 md:p-8 flex flex-col items-center justify-center border-b lg:border-b-0 lg:border-l border-gray-100">
            <div class="relative rounded-2xl overflow-hidden mb-6 bg-white shadow-sm w-full border border-gray-100">
                {{-- تقليص الارتفاع إلى 400px ليكون متناسقاً --}}
                <img id="mainImage" 
                     src="{{ $product->getFirstImagePath() }}" 
                     alt="{{ $product->name }}" 
                     class="w-full h-[300px] md:h-[400px] object-contain p-4 transition duration-700 hover:scale-105">
            </div>
            
            <div class="flex space-x-reverse space-x-4 overflow-x-auto py-2 w-full justify-center scrollbar-hide">
                @for ($i = 0; $i < 4; $i++)
                    @php
                        $image = $product->images->get($i);
                        $imagePath = $image ? asset($image->image_path) : "https://picsum.photos/seed/" . ($product->id + ($i * 100)) . "/800/800";
                        $imageClass = $image ? "opacity-80 hover:opacity-100" : "opacity-40 grayscale hover:grayscale-0";
                    @endphp
                    
                    {{-- تصغير حجم الصور المصغرة قليلاً إلى w-16 h-16 --}}
                    <div class="flex-shrink-0 w-16 h-16 rounded-xl border-2 border-transparent hover:border-navy overflow-hidden cursor-pointer transition-all duration-300 shadow-sm bg-white hover:shadow-md">
                        <img src="{{ $imagePath }}" 
                            onclick="document.getElementById('mainImage').src=this.src"
                            class="w-full h-full object-cover {{ $imageClass }}">
                    </div>
                @endfor
            </div>
        </div>

        {{-- تقليل الهوامش الداخلية إلى p-8 بدلاً من p-14 --}}
        <div class="w-full lg:w-1/2 p-8 md:p-10 flex flex-col">
            <div class="mb-4">
                <span class="bg-navy/10 text-navy px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest border border-navy/20">
                    {{ $product->category->name }}
                </span>
            </div>
            
            {{-- تصغير الخط قليلاً ليتناسب مع الحجم الجديد --}}
            <h1 class="text-2xl md:text-4xl font-black text-gray-900 mb-4 leading-tight">
                {{ $product->name }}
            </h1>
            
            <div class="text-3xl md:text-4xl font-black text-navy mb-6 flex items-baseline">
                {{ number_format($product->price, 2) }} <span class="text-sm font-bold text-gray-400 mr-2">د.م.</span>
            </div>

            <div class="prose prose-sm text-gray-600 mb-8 leading-relaxed border-r-4 border-navy/10 pr-4 italic">
                {{ $product->description }}
            </div>

            <div class="flex items-center mb-8 pb-8 border-b border-gray-100">
                @if($product->stock > 0)
                    <div class="flex items-center text-green-700 bg-green-50 px-4 py-2 rounded-xl border border-green-100">
                        <i class="fa-solid fa-circle-check ml-2 text-md"></i>
                        <span class="font-bold text-xs">متوفر ({{ $product->stock }} قطعة)</span>
                    </div>
                @else
                    <div class="flex items-center text-red-700 bg-red-50 px-4 py-2 rounded-xl border border-red-100">
                        <i class="fa-solid fa-circle-xmark ml-2 text-md"></i>
                        <span class="font-bold text-xs">نفدت الكمية</span>
                    </div>
                @endif
            </div>

            <form action="{{ route('cart.add', $product->id) }}" method="POST" onsubmit="addToCart(event, this)">
                @csrf
                



                <div class="flex items-center gap-4 mb-6">
                    <span class="text-gray-500 font-bold">الكمية:</span>
                    {{-- قمنا بزيادة عرض الحاوية إلى w-40 لتعطي مساحة أكبر --}}
                    <div class="flex items-center border-2 border-gray-100 rounded-xl overflow-hidden bg-white w-40">
                        
                        <button type="button" onclick="let input = document.getElementById('qty'); if(input.value > 1) input.value--;" class="w-12 h-10 flex items-center justify-center text-gray-500 hover:text-navy hover:bg-gray-50 transition-colors">
                            <i class="fa-solid fa-minus text-sm"></i>
                        </button>
                        
                        {{-- قمنا بتوسيع حقل الرقم إلى w-16 ليتسع للأرقام الكبيرة بوضوح --}}
                        <input type="number" name="quantity" id="qty" value="1" min="1" max="{{ $product->stock }}" class="w-16 h-10 text-center font-bold text-navy border-x-2 border-gray-100 focus:outline-none appearance-none bg-transparent m-0" style="-moz-appearance: textfield;">
                        
                        <button type="button" onclick="let input = document.getElementById('qty'); if(input.value < {{ $product->stock }}) input.value++;" class="w-12 h-10 flex items-center justify-center text-gray-500 hover:text-navy hover:bg-gray-50 transition-colors">
                            <i class="fa-solid fa-plus text-sm"></i>
                        </button>
                        
                    </div>
                    <span class="text-xs text-gray-400">متاح {{ $product->stock }} حبة</span>
                </div>
                <!-- <div class="flex items-center gap-4 mb-6">
                    <span class="text-gray-500 text-sm font-bold">الكمية:</span>
                    <div class="flex items-center border-2 border-gray-100 rounded-xl overflow-hidden bg-white w-28">
                        <button type="button" onclick="let input = document.getElementById('qty'); if(input.value > 1) input.value--;" class="w-40 h-10 flex items-center justify-center text-gray-500 hover:text-navy hover:bg-gray-50 transition-colors">
                            <i class="fa-solid fa-minus text-xs"></i>
                        </button>
                        
                        <input type="number" name="quantity" id="qty" value="1" min="1" max="{{ $product->stock }}" class="w-13 h-10 text-center font-bold text-navy border-x-2 border-gray-100 focus:outline-none appearance-none bg-transparent m-0" style="-moz-appearance: textfield;">
                        
                        <button type="button" onclick="let input = document.getElementById('qty'); if(input.value < {{ $product->stock }}) input.value++;" class="w-40 h-10 flex items-center justify-center text-gray-500 hover:text-navy hover:bg-gray-50 transition-colors">
                            <i class="fa-solid fa-plus text-xs"></i>
                        </button>
                    </div>
                </div> -->

                <button type="submit" {{ $product->stock == 0 ? 'disabled' : '' }} class="w-full bg-navy text-white py-3.5 rounded-xl font-bold flex items-center justify-center space-x-reverse space-x-3 hover:bg-matte transition-all duration-300 active:scale-95 shadow-lg shadow-navy/20 disabled:opacity-50 disabled:cursor-not-allowed group">
                    <i class="fa-solid fa-cart-plus text-lg group-hover:-translate-y-1 transition-transform"></i>
                    <span>{{ $product->stock > 0 ? 'إضافة إلى السلة' : 'المنتج غير متاح حالياً' }}</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection








<!-- @extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 md:py-20 font-['Tajawal']">
    
    <nav class="flex mb-8 text-sm text-gray-500 font-medium">
        <a href="{{ route('home') }}" class="hover:text-navy transition-colors">الرئيسية</a>
        <span class="mx-3 text-silver">/</span>
        <a href="{{ route('home', ['category_id' => $product->category_id]) }}" class="hover:text-navy transition-colors">{{ $product->category->name }}</a>
        <span class="mx-3 text-silver">/</span>
        <span class="text-navy font-bold">{{ $product->name }}</span>
    </nav>

    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100 flex flex-col lg:flex-row">
        
        <div class="w-full lg:w-1/2 bg-gray-50/50 p-8 flex flex-col items-center justify-center border-b lg:border-b-0 lg:border-l border-gray-100">
            <div class="relative rounded-2xl overflow-hidden mb-6 bg-white shadow-sm w-full border border-gray-100">
                <img id="mainImage" 
                     src="{{ $product->getFirstImagePath() }}" 
                     alt="{{ $product->name }}" 
                     class="w-full h-[400px] md:h-[550px] object-contain p-4 transition duration-700 hover:scale-105">
            </div>
            
            

                <div class="flex space-x-reverse space-x-4 overflow-x-auto py-2 w-full justify-center scrollbar-hide">
    
                    @for ($i = 0; $i < 4; $i++)
                        @php
                            // نتحقق: هل رفع مدير الموقع صورة حقيقية في هذا الترتيب؟
                            $image = $product->images->get($i);
                            
                            // تحديد الرابط: الصورة الحقيقية إن وجدت، أو صورة عشوائية (مختلفة لكل مربع)
                            $imagePath = $image 
                                ? asset($image->image_path) 
                                : "https://picsum.photos/seed/" . ($product->id + ($i * 100)) . "/800/800";
                            
                            // نحافظ على تصميمك: الصور الحقيقية ملونة بالكامل، والوهمية باهتة (Grayscale)
                            $imageClass = $image 
                                ? "opacity-80 hover:opacity-100" 
                                : "opacity-40 grayscale hover:grayscale-0";
                        @endphp
                        
                        <div class="flex-shrink-0 w-20 h-20 rounded-xl border-2 border-transparent hover:border-navy overflow-hidden cursor-pointer transition-all duration-300 shadow-sm bg-white hover:shadow-md">
                            <img src="{{ $imagePath }}" 
                                onclick="document.getElementById('mainImage').src=this.src"
                                class="w-full h-full object-cover {{ $imageClass }}">
                        </div>
                    @endfor

                </div>





        </div>

        <div class="w-full lg:w-1/2 p-8 md:p-14 flex flex-col">
            <div class="mb-4">
                <span class="bg-navy/10 text-navy px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest border border-navy/20">
                    {{ $product->category->name }}
                </span>
            </div>
            
            <h1 class="text-3xl md:text-5xl font-black text-gray-900 mb-4 leading-tight">
                {{ $product->name }}
            </h1>
            
            <div class="text-4xl md:text-5xl font-black text-navy mb-8 flex items-baseline">
                {{ number_format($product->price, 2) }} <span class="text-lg font-bold text-gray-400 mr-3">د.م.</span>
            </div>

            <div class="prose prose-sm md:prose-base text-gray-600 mb-10 leading-loose border-r-4 border-navy/10 pr-6 italic">
                {{ $product->description }}
            </div>

            <div class="flex items-center mb-10 pb-10 border-b border-gray-100">
                @if($product->stock > 0)
                    <div class="flex items-center text-green-700 bg-green-50 px-5 py-2.5 rounded-xl border border-green-100">
                        <i class="fa-solid fa-circle-check ml-2 text-lg"></i>
                        <span class="font-bold text-sm">متوفر ({{ $product->stock }} قطعة)</span>
                    </div>
                @else
                    <div class="flex items-center text-red-700 bg-red-50 px-5 py-2.5 rounded-xl border border-red-100">
                        <i class="fa-solid fa-circle-xmark ml-2 text-lg"></i>
                        <span class="font-bold text-sm">نفدت الكمية</span>
                    </div>
                @endif
            </div>


            <form action="{{ route('cart.add', $product->id) }}" method="POST" onsubmit="addToCart(event, this)">
                @csrf
                
                <div class="flex items-center gap-4 mb-6">
                    <span class="text-gray-500 font-bold">الكمية:</span>
                    <div class="flex items-center border-2 border-gray-100 rounded-xl overflow-hidden bg-white w-32">
                        <button type="button" onclick="let input = document.getElementById('qty'); if(input.value > 1) input.value--;" class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-navy hover:bg-gray-50 transition-colors">
                            <i class="fa-solid fa-minus text-sm"></i>
                        </button>
                        
                        <input type="number" name="quantity" id="qty" value="1" min="1" max="{{ $product->stock }}" class="w-12 h-10 text-center font-bold text-navy border-x-2 border-gray-100 focus:outline-none appearance-none bg-transparent m-0" style="-moz-appearance: textfield;">
                        
                        <button type="button" onclick="let input = document.getElementById('qty'); if(input.value < {{ $product->stock }}) input.value++;" class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-navy hover:bg-gray-50 transition-colors">
                            <i class="fa-solid fa-plus text-sm"></i>
                        </button>
                    </div>
                    <span class="text-xs text-gray-400">متاح {{ $product->stock }} حبة</span>
                </div>

                <button type="submit" {{ $product->stock == 0 ? 'disabled' : '' }} class="w-full bg-navy text-white py-4 rounded-xl font-bold flex items-center justify-center space-x-reverse space-x-3 hover:bg-matte transition-all duration-300 active:scale-95 shadow-xl shadow-navy/30 disabled:opacity-50 disabled:cursor-not-allowed group">
                    <i class="fa-solid fa-cart-plus text-xl group-hover:-translate-y-1 transition-transform"></i>
                    <span>{{ $product->stock > 0 ? 'إضافة إلى السلة' : 'المنتج غير متاح حالياً' }}</span>
                </button>
            </form>


            
        </div>
    </div>
</div>
@endsection -->



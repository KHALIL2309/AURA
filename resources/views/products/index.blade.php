

@extends('layouts.app')

@section('content')
    <div class="relative bg-navy rounded-3xl overflow-hidden mb-16 shadow-2xl">
        <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
        
        <div class="relative z-10 px-8 py-16 md:py-24 flex flex-col items-center text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 tracking-tight">
                هالة من <span class="text-silver">الأناقة</span> و <span class="text-silver">الابتكار</span>
            </h1>
            <p class="text-gray-300 text-lg md:text-xl max-w-2xl mb-10 leading-relaxed">
                في AURA، نجمع لك بين أرقى صيحات الموضة العالمية وأحدث ما توصلت إليه التكنولوجيا في مكان واحد.
            </p>
            <div class="flex space-x-reverse space-x-4">
                <a href="#products" class="bg-white text-navy px-8 py-3 rounded-full font-bold hover:bg-silver transition duration-300">
                    تسوق الآن
                </a>
                <a href="#" class="border-2 border-white text-white px-8 py-3 rounded-full font-bold hover:bg-white hover:text-navy transition duration-300">
                    اكتشف المزيد
                </a>
            </div>
        </div>
    </div>

    <div id="products" class="flex items-center justify-between mb-10">
        <h2 class="text-3xl font-bold text-navy">أحدث المنتجات</h2>
        <div class="h-1 flex-grow mr-6 bg-gradient-to-l from-navy/10 to-transparent"></div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        @foreach($products as $product)






        

    <div class="group relative bg-white rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-500 border border-gray-100 flex flex-col h-full">
        
        <a href="{{ route('products.show', $product->id) }}" class="flex flex-col h-full">
            
            

            <div class="relative block h-64 bg-gray-100 rounded-t-2xl overflow-hidden">
                
                <div class="relative h-72 overflow-hidden">
                    <img src="{{ $product->getFirstImagePath() }}" 
                        alt="{{ $product->name }}" 
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        loading="lazy"> 
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>

                <span class="absolute top-4 right-4 bg-navy/90 text-white text-[10px] px-3 py-1 rounded-full uppercase tracking-widest font-bold z-20">
                    {{ $product->category->name }}
                </span>
            </div>



            
            <div class="p-6 flex flex-col flex-grow">
                <h3 class="text-lg font-bold text-gray-800 mb-2 line-clamp-1 group-hover:text-navy transition-colors">
                    {{ $product->name }}
                </h3>
                <p class="text-sm text-gray-500 line-clamp-2 mb-4 flex-grow">
                    {{ $product->description }}
                </p>
                <div class="mt-auto pt-4 border-t border-gray-50 flex items-center justify-between mb-4">
                    <span class="text-2xl font-black text-navy">
                        {{ number_format($product->price, 2) }} <span class="text-xs font-normal">د.م.</span>
                    </span>
                </div>
            </div>
        </a>

        <div class="px-6 pb-6 relative z-10">
            <form action="{{ route('cart.add', $product->id) }}" method="POST" onsubmit="addToCart(event, this)">
                @csrf
                <button type="submit" class="w-full bg-navy text-white py-3 rounded-xl font-bold flex items-center justify-center space-x-reverse space-x-2 hover:bg-matte transition-all duration-300 active:scale-95 shadow-md shadow-navy/20">
                    <i class="fa-solid fa-cart-plus"></i>
                    <span>أضف إلى السلة</span>
                </button>
            </form>
        </div>

    </div>
@endforeach
    </div>

    <div class="mt-16 flex justify-center">
        {{ $products->links() }}
    </div>
@endsection
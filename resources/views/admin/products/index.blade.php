@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">

    

    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <!-- العنوان -->
        <div class="flex items-center gap-4 w-full md:w-auto">
            <h2 class="text-2xl font-bold text-gray-800">إدارة المنتجات</h2>
        </div>

        <!-- خانة البحث البارزة -->
        <form action="{{ route('admin.products.index') }}" method="GET" class="w-full md:w-1/2 relative group">
            <input type="text" 
                id="search-input"
                name="search" 
                value="{{ request('search') }}" 
                placeholder="ابحث باسم المنتج، الوصف، أو التصنيف..." 
                class="w-full pr-12 pl-4 py-3 bg-white border-2 border-gray-200 shadow-sm rounded-xl focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 text-gray-700 text-sm transition-all hover:border-gray-300 placeholder-gray-400"
                autocomplete="off">
            
            <!-- أيقونة البحث -->
            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-indigo-500 group-hover:text-indigo-600 transition-colors">
                <i class="fa-solid fa-magnifying-glass text-lg"></i>
            </div>

            <!-- زر تفريغ البحث -->
            @if(request('search'))
                <a href="{{ route('admin.products.index') }}" class="absolute inset-y-0 left-0 pl-4 flex items-center text-red-400 hover:text-red-600 transition-colors" title="إلغاء البحث">
                    <i class="fa-solid fa-circle-xmark text-lg"></i>
                </a>
            @endif
        </form>

        <!-- زر إضافة منتج جديد -->
        <a href="{{ route('admin.products.create') }}" class="w-full md:w-auto bg-indigo-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-indigo-700 transition flex items-center justify-center gap-2 whitespace-nowrap shadow-sm">
            <span>+</span> إضافة منتج جديد
        </a>
    </div>


 

    <div id="table-container" class="bg-white rounded-xl shadow-xs border border-gray-150 overflow-hidden">
        @if($products->isEmpty())
            <p class="text-gray-500 text-sm text-center py-12">لا توجد منتجات مضافة حتى الآن. ابدأ بإضافة منتجك الأول!</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-right text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 font-semibold border-b border-gray-150">
                            <th class="p-4">المنتج</th>
                            <th class="p-4">التصنيف</th>
                            <th class="p-4">السعر</th>
                            <th class="p-4">المخزون</th>
                            <th class="p-4 text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($products as $product)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-medium text-gray-900 flex items-center gap-3">
                                    <img src="{{ $product->getFirstImagePath() }}" alt="{{ $product->name }}" class="w-10 h-10 rounded-md object-cover border border-gray-200">
                                    {{ $product->name }}
                                </td>
                                <td class="p-4 text-gray-600">{{ $product->category->name ?? 'غير محدد' }}</td>
                                <td class="p-4 text-gray-900 font-semibold">{{ number_format($product->price, 2) }} د.م.</td>
                                <td class="p-4">
                                    @if($product->stock > 5)
                                        <span class="bg-green-100 text-green-700 px-2.5 py-1 rounded-full text-xs font-semibold">{{ $product->stock }} متوفر</span>
                                    @else
                                        <span class="bg-red-100 text-red-700 px-2.5 py-1 rounded-full text-xs font-semibold">{{ $product->stock }} قليل!</span>
                                    @endif
                                </td>
                                <td class="p-4 flex items-center justify-center gap-3">
    
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="text-indigo-600 hover:text-indigo-900 font-medium bg-indigo-50 px-3 py-1 rounded-md">
                                        تعديل
                                    </a>

                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 font-medium bg-red-50 px-3 py-1 rounded-md cursor-pointer">
                                            حذف
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>







<script>
    let searchTimeout = null;
    const searchInput = document.getElementById('search-input');
    const tableContainer = document.getElementById('table-container');

    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            // إلغاء الطلب القديم 
            clearTimeout(searchTimeout); 
            
            // تفعيل مؤقت (نصف ثانية)
            searchTimeout = setTimeout(() => {
                const query = e.target.value;
                const url = `{{ route('admin.products.index') }}?search=${encodeURIComponent(query)}`;

                // جلب النتائج في الخلفية
                fetch(url)
                    .then(response => response.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        
                        // استبدال الجدول الحالي بالجدول الجديد المفلتر
                        const newTableHTML = doc.getElementById('table-container').innerHTML;
                        tableContainer.innerHTML = newTableHTML;
                    })
                    .catch(error => console.error('حدث خطأ أثناء البحث:', error));
            }, 500); 
        });
    }
</script>






@endsection
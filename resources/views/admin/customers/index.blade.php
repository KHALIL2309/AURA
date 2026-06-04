@extends('admin.layouts.app')

@section('content')
<div class="container mx-auto">
    
    <div class="flex flex-col md:flex-row items-center justify-between mb-8 gap-4">
    
    <div class="flex items-center gap-4 w-full md:w-1/4">
        <h2 class="text-2xl font-bold text-gray-800 whitespace-nowrap">إدارة الزبائن</h2>
        <span class="bg-indigo-100 text-indigo-800 text-sm font-medium px-3 py-1 rounded-full whitespace-nowrap">
            إجمالي الزبائن: {{ $customers->total() }}
        </span>
    </div>

    <form action="{{ route('admin.customers.index') }}" method="GET" class="w-full md:w-1/2 relative group">
        <input type="text" 
               id="search-input"
               name="search" 
               value="{{ request('search') }}" 
               placeholder="ابحث بالاسم، البريد، أو الهاتف..." 
               class="w-full pr-12 pl-4 py-3 bg-white border-2 border-gray-200 shadow-sm rounded-xl focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 text-gray-700 text-sm transition-all hover:border-gray-300 placeholder-gray-400"
               autocomplete="off">
        
        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-indigo-500 group-hover:text-indigo-600 transition-colors">
            <i class="fa-solid fa-magnifying-glass text-lg"></i>
        </div>

        @if(request('search'))
            <a href="{{ route('admin.customers.index') }}" class="absolute inset-y-0 left-0 pl-4 flex items-center text-red-400 hover:text-red-600 transition-colors" title="إلغاء البحث">
                <i class="fa-solid fa-circle-xmark text-lg"></i>
            </a>
        @endif
    </form>

    <div class="hidden md:block md:w-1/4"></div>

</div>




    <div id="table-container" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-right text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-semibold">الزبون</th>
                        <th scope="col" class="px-6 py-4 font-semibold">التواصل</th>
                        <th scope="col" class="px-6 py-4 font-semibold">المدينة</th>
                        <th scope="col" class="px-6 py-4 font-semibold">تاريخ التسجيل</th>
                        <th scope="col" class="px-6 py-4 font-semibold text-center">الطلبات</th>
                        <th scope="col" class="px-6 py-4 font-semibold text-center">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $customer->name }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="text-gray-800">{{ $customer->phone ?? 'غير متوفر' }}</span>
                                    <span class="text-xs text-gray-400">{{ $customer->email }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ $customer->city ?? 'غير محددة' }}
                            </td>
                            <td class="px-6 py-4 text-gray-600" dir="ltr">
                                {{ $customer->created_at->format('Y-m-d') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('admin.customers.show', $customer->id) }}" class="inline-block bg-indigo-50 text-indigo-700 hover:bg-indigo-600 hover:text-white text-xs font-bold px-3 py-1.5 rounded-md transition-colors duration-300">
                                    {{ $customer->orders_count }} طلب - عرض السجل
                                </a>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <!-- زر الحذف المربوط بـ SweetAlert -->
                                <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST" class="delete-form inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-medium bg-red-50 hover:bg-red-100 px-3 py-1 rounded-md transition cursor-pointer">
                                        حذف الحساب
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                لا يوجد زبائن مسجلين حتى الآن.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- الترقيم (Pagination) -->
        <div class="p-4 border-t border-gray-100">
            {{ $customers->links() }}
        </div>
    </div>
</div>




<script>
    let searchTimeout = null;
    const searchInput = document.getElementById('search-input');
    const tableContainer = document.getElementById('table-container');

    searchInput.addEventListener('input', function(e) {
        // 1. إلغاء الطلب القديم إذا استمر المستخدم في الكتابة
        clearTimeout(searchTimeout); 
        
        // 2. تفعيل مؤقت جديد (Debouncing) لمدة نصف ثانية
        searchTimeout = setTimeout(() => {
            const query = e.target.value;
            // بناء الرابط مع تشفير الكلمة (لحماية الرابط)
            const url = `{{ route('admin.customers.index') }}?search=${encodeURIComponent(query)}`;

            // 3. إرسال الطلب في الخلفية بدون تحديث الصفحة
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    // تحويل النص القادم من السيرفر إلى صفحة ويب وهمية (DOM)
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    
                    // استخراج الجدول الجديد فقط من الصفحة الوهمية
                    const newTableHTML = doc.getElementById('table-container').innerHTML;
                    
                    // تعويض محتوى الجدول الحالي بالجدول الجديد المفلتر
                    tableContainer.innerHTML = newTableHTML;
                })
                .catch(error => console.error('Error fetching search results:', error));
        }, 500); // 500 ملي ثانية
    });
</script>






@endsection
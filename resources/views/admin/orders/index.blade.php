@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col md:flex-row items-center justify-between mb-8 gap-4">
    
        <div class="flex items-center gap-4 w-full md:w-1/4">
            <h2 class="text-2xl font-bold text-gray-800 whitespace-nowrap">إدارة الطلبات</h2>
        </div>

        <form action="{{ route('admin.orders.index') }}" method="GET" class="w-full md:w-1/2 relative group"> 
            <input type="text" 
                id="search-input"
                name="search" 
                value="{{ request('search') }}" 
                placeholder= "ابحث برقم الطلب ، حالة الطلب ، اسم الزبون أو الهاتف..."
                class="w-full pr-12 pl-4 py-3 bg-white border-2 border-gray-200 shadow-sm rounded-xl focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 text-gray-700 text-sm transition-all hover:border-gray-300 placeholder-gray-400"
                autocomplete="off">
            
            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-indigo-500 group-hover:text-indigo-600 transition-colors">
                <i class="fa-solid fa-magnifying-glass text-lg"></i>
            </div>

            @if(request('search'))
                <a href="{{ route('admin.orders.index') }}" class="absolute inset-y-0 left-0 pl-4 flex items-center text-red-400 hover:text-red-600 transition-colors" title="إلغاء البحث">
                    <i class="fa-solid fa-circle-xmark text-lg"></i>
                </a>
            @endif
        </form>

        <div class="hidden md:block md:w-1/4"></div>

    </div>

    
 

    <div id="table-container" class="bg-white rounded-xl shadow-xs border border-gray-150 overflow-hidden">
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




    <script>
        let searchTimeout = null;
        const searchInput = document.getElementById('search-input');
        const tableContainer = document.getElementById('table-container');

        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                clearTimeout(searchTimeout); 
                
                searchTimeout = setTimeout(() => {
                    const query = e.target.value;
                    const url = `{{ route('admin.orders.index') }}?search=${encodeURIComponent(query)}`;

                    fetch(url)
                        .then(response => response.text())
                        .then(html => {
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(html, 'text/html');
                            
                            const newTableHTML = doc.getElementById('table-container').innerHTML;
                            tableContainer.innerHTML = newTableHTML;
                        })
                        .catch(error => console.error('حدث خطأ أثناء البحث:', error));
                }, 500); 
            });
        }
    </script>





@endsection
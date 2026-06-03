@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-150 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase">إجمالي الأرباح</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($totalRevenue, 2) }} درهم</p>
            </div>
            <div class="p-3 rounded-full bg-emerald-100 text-emerald-600 text-xl font-bold">￥</div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-150 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">إجمالي المنتجات</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalProducts }} منتج</p>
            </div>
            <div class="p-3 rounded-full bg-blue-100 text-blue-600 text-xl font-bold">📦</div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-150 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">طلبات معلقة</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $pendingOrders }} طلب</p>
            </div>
            <div class="p-3 rounded-full bg-amber-100 text-amber-600 text-xl font-bold">🕒</div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-150 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">عدد الزبائن</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalCustomers }} مستخدم</p>
            </div>
            <div class="p-3 rounded-full bg-purple-100 text-purple-600 text-xl font-bold">👥</div>
        </div>

    </div>


            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                
                <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-150 lg:col-span-2">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">أرباح آخر 7 أيام</h3>
                    <div class="relative h-72 w-full">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-150 lg:col-span-1">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">توزيع حالات الطلبات</h3>
                    <div class="relative h-72 w-full flex justify-center">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>

            </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="bg-white rounded-xl shadow-xs border border-gray-150 p-6 lg:col-span-2">
            <div class="flex items-center justify-between border-b border-gray-150 pb-4 mb-4">
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <span class="text-indigo-500">🛒</span> أحدث الطلبات
                </h3>
                <a href="{{ route('admin.orders.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium transition">عرض الكل &larr;</a>
            </div>

            @if($recentOrders->isEmpty())
                <p class="text-gray-500 text-sm text-center py-4">لا توجد طلبات حديثة.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-right border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 uppercase font-semibold border-b border-gray-150">
                                <th class="p-3 font-bold">رقم الطلب</th>
                                <th class="p-3 font-bold">الزبون</th>
                                <th class="p-3 font-bold">القيمة</th>
                                <th class="p-3 font-bold">الحالة</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($recentOrders as $order)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="p-3 font-bold text-indigo-600">#ORD-{{ $order->id }}</td>
                                    <td class="p-3 font-medium text-gray-900">{{ $order->user->name ?? 'غير محدد' }}</td>
                                    <td class="p-3 font-bold text-gray-800">{{ number_format($order->total_amount, 2) }} د.م.</td>
                                    <td class="p-3">
                                        @if($order->status === 'pending')
                                            <span class="bg-amber-100 text-amber-700 px-2 py-1 rounded-md text-xs font-semibold">قيد الانتظار</span>
                                        @elseif($order->status === 'delivered')
                                            <span class="bg-emerald-100 text-emerald-700 px-2 py-1 rounded-md text-xs font-semibold">تم التوصيل</span>
                                        @else
                                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded-md text-xs font-semibold">ملغى</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow-xs border border-gray-150 p-6 lg:col-span-1 h-fit">
            <div class="border-b border-gray-150 pb-4 mb-4">
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <span class="text-red-500">⚠️</span> تحذير المخزون
                </h3>
            </div>

            @if($lowStockProducts->isEmpty())
                <p class="text-gray-500 text-sm text-center py-4">المخزون آمن.</p>
            @else
                <div class="space-y-4">
                    @foreach($lowStockProducts as $product)
                        <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg border border-red-100">
                            <div class="truncate pr-2">
                                <p class="text-sm font-bold text-gray-900 truncate" title="{{ $product->name }}">{{ $product->name }}</p>
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="text-xs text-indigo-600 hover:underline">تحديث الكمية</a>
                            </div>
                            <div class="flex-shrink-0">
                                <span class="bg-red-600 text-white px-2 py-1 rounded-md text-xs font-bold">{{ $product->stock }} قطع</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>


</div>






<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // --- 1. إعداد مبيان المبيعات (Line Chart) ---
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(salesCtx, {
            type: 'line',
            data: {
                // استقبال المصفوفات من PHP وتحويلها إلى JSON لتفهمها الجافاسكريبت
                labels: {!! json_encode($salesDates) !!}, 
                datasets: [{
                    label: 'إجمالي الأرباح (درهم)',
                    data: {!! json_encode($salesTotals) !!},
                    borderColor: '#4f46e5', // لون إنديجو متناسق مع التصميم
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4 // لجعل الخط منحنياً وسلساً
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        // --- 2. إعداد مبيان حالات الطلبات (Doughnut Chart) ---
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['قيد الانتظار', 'تم التوصيل', 'ملغى'],
                datasets: [{
                    data: {!! json_encode($statusData) !!},
                    backgroundColor: [
                        '#f59e0b', // لون برتقالي للانتظار
                        '#10b981', // أخضر للتوصيل
                        '#ef4444'  // أحمر للإلغاء
                    ],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>



@endsection
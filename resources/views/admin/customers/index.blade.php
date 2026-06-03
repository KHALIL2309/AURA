@extends('admin.layouts.app')

@section('content')
<div class="container mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">إدارة الزبائن</h2>
        <span class="bg-indigo-100 text-indigo-800 text-sm font-medium px-3 py-1 rounded-full">
            إجمالي الزبائن: {{ $customers->total() }}
        </span>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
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
@endsection
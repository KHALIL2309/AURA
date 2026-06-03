@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">

    

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-150 h-fit">
            <h3 class="text-lg font-bold text-gray-800 mb-4">إضافة تصنيف جديد</h3>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">اسم التصنيف</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-hidden @error('name') border-red-500 @else border-gray-300 @enderror" placeholder="مثال: إلكترونيات، ملابس...">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="w-full bg-indigo-600 text-white py-2.5 rounded-lg font-medium hover:bg-indigo-700 transition">
                    حفظ التصنيف
                </button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-150 lg:col-span-2">
            <h3 class="text-lg font-bold text-gray-800 mb-4">التصنيفات الحالية</h3>
            
            @if($categories->isEmpty())
                <p class="text-gray-500 text-sm text-center py-8">لا توجد أي تصنيفات مضافة حالياً.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-right border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 font-semibold border-b border-gray-150">
                                <th class="p-3 font-bold">#</th>
                                <th class="p-3 font-bold">اسم التصنيف</th>
                                <th class="p-3 font-bold">عدد المنتجات المرتبطة</th>
                                <th class="p-3 font-bold text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($categories as $index => $category)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="p-3 text-gray-500">{{ $index + 1 }}</td>
                                    <td class="p-3 font-medium text-gray-950">{{ $category->name }}</td>
                                    <td class="p-3 text-gray-600">
                                        <span class="bg-gray-100 px-2.5 py-1 rounded-full text-xs font-semibold">{{ $category->products_count }} منتج</span>
                                    </td>
                                    <td class="p-3 flex items-center justify-center gap-3">
                                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">تعديل</a>
                                        
                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-medium cursor-pointer">حذف</button>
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
</div>
@endsection
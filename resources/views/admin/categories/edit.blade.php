@extends('admin.layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">تعديل التصنيف: <span class="text-indigo-600">{{ $category->name }}</span></h2>
        <a href="{{ route('admin.categories.index') }}" class="text-gray-500 hover:text-gray-800 font-medium transition flex items-center gap-1">
            العودة للقائمة &larr;
        </a>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-150">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-4">
            @csrf
            
            @method('PUT')
            
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">اسم التصنيف</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-hidden @error('name') border-red-500 @else border-gray-300 @enderror">
                
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2.5 rounded-lg font-medium hover:bg-indigo-700 transition">
                    حفظ التعديلات
                </button>
                <a href="{{ route('admin.categories.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-lg font-medium hover:bg-gray-200 transition">
                    إلغاء
                </a>
            </div>
        </form>
    </div>

</div>
@endsection
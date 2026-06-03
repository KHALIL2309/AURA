@extends('admin.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">إضافة منتج جديد</h2>
        <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-800 font-medium transition">&larr; العودة للقائمة</a>
    </div>

    <div class="bg-white p-6 md:p-8 rounded-xl shadow-xs border border-gray-150">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">اسم المنتج *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-hidden border-gray-300" required>
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">التصنيف *</label>
                    <select id="category_id" name="category_id" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-hidden border-gray-300" required>
                        <option value="" disabled selected>اختر تصنيفاً...</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-1">السعر (بالدرهم) *</label>
                    <input type="number" step="0.01" id="price" name="price" value="{{ old('price') }}" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-hidden border-gray-300" required>
                    @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">الكمية في المخزون *</label>
                    <input type="number" id="stock" name="stock" value="{{ old('stock') }}" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-hidden border-gray-300" required>
                    @error('stock') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">وصف المنتج *</label>
                <textarea id="description" name="description" rows="4" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-hidden border-gray-300" required>{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="p-4 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50">
                <label for="images" class="block text-sm font-medium text-gray-800 mb-2">صور المنتج (يمكنك تحديد عدة صور)</label>
                <input type="file" id="images" name="images[]" multiple accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                <p class="text-xs text-gray-500 mt-2">الصيغ المدعومة: JPG, PNG, WEBP. الحد الأقصى للصورة: 2MB.</p>
                @error('images.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 flex items-center gap-3 border-t border-gray-150">
                <button type="submit" class="bg-indigo-600 text-white px-8 py-2.5 rounded-lg font-medium hover:bg-indigo-700 transition">
                    حفظ المنتج
                </button>
                <a href="{{ route('admin.products.index') }}" class="bg-gray-100 text-gray-700 px-8 py-2.5 rounded-lg font-medium hover:bg-gray-200 transition">
                    إلغاء
                </a>
            </div>
        </form>
    </div>

</div>
@endsection
@extends('admin.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">تعديل المنتج: <span class="text-indigo-600">{{ $product->name }}</span></h2>
        <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-800 font-medium transition">&larr; العودة للقائمة</a>
    </div>

    <div class="bg-white p-6 md:p-8 rounded-xl shadow-xs border border-gray-150">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT') <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">اسم المنتج *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-hidden border-gray-300" required>
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">التصنيف *</label>
                    <select id="category_id" name="category_id" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-hidden border-gray-300" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (old('category_id', $product->category_id) == $category->id) ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-1">السعر (بالدرهم) *</label>
                    <input type="number" step="0.01" id="price" name="price" value="{{ old('price', $product->price) }}" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-hidden border-gray-300" required>
                    @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">الكمية في المخزون *</label>
                    <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-hidden border-gray-300" required>
                    @error('stock') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">وصف المنتج *</label>
                <textarea id="description" name="description" rows="4" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-hidden border-gray-300" required>{{ old('description', $product->description) }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <hr class="border-gray-200">

            <div>
                <label class="block text-sm font-medium text-gray-800 mb-3">الصور الحالية (حدد الصور التي تريد حذفها)</label>
                @if($product->images->isEmpty())
                    <p class="text-sm text-gray-500 mb-4">لا توجد صور لهذا المنتج.</p>
                @else
                    <div class="flex flex-wrap gap-4 mb-4">
                        @foreach($product->images as $image)
                            <div class="relative group border border-gray-200 rounded-lg p-2 bg-gray-50">
                                <img src="{{ asset($image->image_path) }}" class="w-24 h-24 object-cover rounded-md mb-2">
                                <div class="flex items-center justify-center gap-2">
                                    <input type="checkbox" name="delete_images[]" value="{{ $image->id }}" id="delete_{{ $image->id }}" class="w-4 h-4 text-red-600 focus:ring-red-500 border-gray-300 rounded cursor-pointer">
                                    <label for="delete_{{ $image->id }}" class="text-sm text-red-600 font-medium cursor-pointer">حذف</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="p-4 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50">
                <label for="images" class="block text-sm font-medium text-gray-800 mb-2">إضافة صور جديدة للمنتج</label>
                <input type="file" id="images" name="images[]" multiple accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                <p class="text-xs text-gray-500 mt-2">ملاحظة: يمكنك إضافة صور جديدة دون التأثير على الصور القديمة (إلا إذا حددتها للحذف).</p>
                @error('images.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 flex items-center gap-3 border-t border-gray-150">
                <button type="submit" class="bg-indigo-600 text-white px-8 py-2.5 rounded-lg font-medium hover:bg-indigo-700 transition">
                    حفظ التعديلات
                </button>
                <a href="{{ route('admin.products.index') }}" class="bg-gray-100 text-gray-700 px-8 py-2.5 rounded-lg font-medium hover:bg-gray-200 transition">
                    إلغاء
                </a>
            </div>
        </form>
    </div>

</div>
@endsection
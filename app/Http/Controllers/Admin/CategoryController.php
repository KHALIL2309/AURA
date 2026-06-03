<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category; // استدعاء موديل التصنيفات
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // 1. عرض جميع التصنيفات في الصفحة
    public function index()
    {
        // جلب التصنيفات مع حساب عدد المنتجات التابعة لكل تصنيف ديناميكياً لتأكيد قوة النظام
        $categories = Category::withCount('products')->latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    // 2. حفظ تصنيف جديد في قاعدة البيانات
    public function store(Request $request)
    {
        // التحقق من البيانات المدخلة (Validation)
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ], [
            'name.required' => 'اسم التصنيف مطلوب.',
            'name.unique' => 'هذا التصنيف موجود بالفعل.',
        ]);

        // إدخال البيانات في القاعدة
        Category::create([
            'name' => $request->name
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'تم إضافة التصنيف بنجاح!');
    }

    // 3. عرض صفحة تعديل تصنيف معين
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    // 4. تحديث بيانات التصنيف في قاعدة البيانات
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ], [
            'name.required' => 'اسم التصنيف مطلوب.',
            'name.unique' => 'هذا التصنيف موجود بالفعل.',
        ]);

        $category->update([
            'name' => $request->name
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'تم تحديث التصنيف بنجاح!');
    }

    // 5. حذف تصنيف من قاعدة البيانات
    public function destroy(Category $category)
    {
        // ميزة برمجية آمنة: تحقق أولاً إذا كان التصنيف يحتوي على منتجات لمنع حذف بيانات حساسة بالخطأ
        if ($category->products()->count() > 0) {
            return redirect()->route('admin.categories.index')->with('error', 'لا يمكن حذف هذا التصنيف لأنه يحتوي على منتجات مرتبطة به!');
        }

        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'تم حذف التصنيف بنجاح!');
    }
}
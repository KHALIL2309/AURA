<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController; // استدعاء المتحكم
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController; // أضفنا هذا من أجل Breeze
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;



   
    // 1. الصفحة الرئيسية وتفاصيل المنتجات (متاحة للجميع)
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// 2. مسارات السلة (متاحة للجميع)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');





// مسارات الصفحات الثابتة (Footer Pages)
Route::view('/about', 'pages.about')->name('about');
Route::view('/returns', 'pages.returns')->name('returns');
Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/privacy', 'pages.privacy')->name('privacy'); // أضفناها كأفضل ممارسة



// مسار الدردشة مع الذكاء الاصطناعي
Route::post('/chatbot/ask', [\App\Http\Controllers\ChatbotController::class, 'ask'])->name('chatbot.ask');



// 4. المسارات المحمية (تتطلب تسجيل الدخول فقط)
Route::middleware('auth')->group(function () {
    
    // مسارات طلباتي (نقلناها هنا لكي لا يراها الزوار)
    Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/my-orders/{id}', [OrderController::class, 'show'])->name('orders.show');



    // 3. مسارات الدفع (Checkout)
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // مسارات الملف الشخصي التي أضافها Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});




// 5. مسارات لوحة تحكم الإدارة (معزولة ومحمية)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    
    // مسار لوحة القيادة
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // مسارات إدارة التصنيفات
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index'); // عرض التصنيفات
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store'); // حفظ تصنيف جديد
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit'); // صفحة التعديل
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update'); // تحديث البيانات
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy'); // حذف تصنيف


    // مسارات إدارة المنتجات
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');


    // مسارات إدارة الطلبات
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/invoice', [AdminOrderController::class, 'generateInvoice'])->name('orders.invoice'); // مسار تحميل الفاتورة
    Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');


    // مسارات إدارة الزبائن
    Route::get('/customers', [\App\Http\Controllers\Admin\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [\App\Http\Controllers\Admin\CustomerController::class, 'show'])->name('customers.show');
    Route::delete('/customers/{customer}', [\App\Http\Controllers\Admin\CustomerController::class, 'destroy'])->name('customers.destroy');
    

});






// 5. مسارات نظام الدخول والتسجيل (Breeze)
require __DIR__.'/auth.php';
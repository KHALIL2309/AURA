<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم AURA</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 font-sans antialiased">

    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-slate-900 text-white flex flex-col hidden md:flex">
            <div class="h-16 flex items-center justify-center bg-slate-950 font-bold text-xl tracking-wider text-indigo-400">
                AURA Back-Office
            </div>
            <nav class="flex-1 p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 rounded-lg font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>لوحة القيادة</span>
                </a>
                
                <a href="{{ route('admin.categories.index') }}" class="flex items-center p-3 rounded-lg font-medium transition {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>إدارة التصنيفات</span>
                </a>

                <a href="{{ route('admin.products.index') }}" class="flex items-center p-3 rounded-lg font-medium transition {{ request()->routeIs('admin.products.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>إدارة المنتجات</span>
                </a>

                <a href="{{ route('admin.orders.index') }}" class="flex items-center p-3 rounded-lg font-medium transition {{ request()->routeIs('admin.orders.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>إدارة الطلبات</span>
                </a>

                <a href="{{ route('admin.customers.index') }}" class="block px-4 py-3 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.customers.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    إدارة الزبائن
                </a>

            </nav>
            <div class="p-4 bg-slate-950 text-xs text-slate-400 text-center">
                مطور بواسطة خليل &copy; {{ date('Y') }}
            </div>
        </aside>

        

        <!-- المحتوى الرئيسي للموقع -->
        <div class="flex-1 flex flex-col h-screen overflow-hidden">
            
          

            <header class="h-16 shrink-0 bg-white shadow-sm flex items-center justify-between px-6 z-10 relative">
                <h1 class="text-xl font-semibold text-gray-800">لوحة التحكم للإدارة</h1>
                
                <div class="flex items-center gap-4">
                    <a href="{{ url('/') }}" target="_blank" class="flex items-center gap-2 text-sm font-medium text-indigo-600 bg-indigo-50 hover:bg-indigo-100 px-4 py-2 rounded-lg transition duration-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        عرض المتجر
                    </a>

                    <span class="text-sm font-medium text-gray-600 bg-gray-100 px-4 py-2 rounded-lg">
                        المدير: {{ Auth::user()->name }}
                    </span>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 bg-gray-100">
                @yield('content')
            </main>

        </div>



    </div>




    <script>
        // 1. عرض رسائل النجاح أو الأخطاء القادمة من المتحكم (Session)
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'نجاح!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'خطأ!',
                text: "{{ session('error') }}",
                confirmButtonColor: '#4f46e5'
            });
        @endif

        // 2. اعتراض أي عملية "حذف" في النظام وعرض نافذة تأكيد احترافية
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault(); // إيقاف الإرسال الفوري
                
                Swal.fire({
                    title: 'هل أنت متأكد؟',
                    text: "لن تتمكن من التراجع عن هذه الخطوة!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444', // لون أحمر للتأكيد
                    cancelButtonColor: '#9ca3af', // رمادي للإلغاء
                    confirmButtonText: 'نعم، قم بالحذف!',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit(); // إرسال النموذج إذا وافق المستخدم
                    }
                })
            });
        });
    </script>

</body>
</html>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم AURA</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-gray-100 font-sans antialiased overflow-hidden">

    <div id="sidebar-overlay" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-40 hidden opacity-0 transition-opacity duration-500 ease-in-out md:hidden"></div>

    <div class="flex h-screen overflow-hidden w-full relative">
        
        <aside id="sidebar" class="fixed top-0 bottom-0 right-0 z-50 w-64 bg-slate-900 text-white flex flex-col shadow-2xl transition-transform duration-500 ease-in-out translate-x-full md:translate-x-0">
            <div class="h-16 flex items-center justify-between px-4 bg-slate-950 font-bold text-xl tracking-wider text-indigo-400">
                AURA Back-Office
                <button id="close-sidebar-mobile" class="md:hidden text-gray-400 hover:text-white transition p-1">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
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
                مطور بواسطة AURA &copy; {{ date('Y') }}
            </div>
        </aside>

        <div id="main-content" class="flex-1 flex flex-col h-screen w-full transition-all duration-500 ease-in-out mr-0 md:mr-64">
            
            <header class="h-16 shrink-0 bg-white shadow-sm flex items-center justify-between px-4 md:px-6 z-10 relative transition-all duration-500">
                <div class="flex items-center gap-3">
                    
                    <button id="toggle-sidebar" class="text-gray-600 hover:text-indigo-600 transition-all duration-300 p-2 rounded-xl bg-gray-50 hover:bg-indigo-50 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 flex items-center justify-center active:scale-90">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    
                    <h1 class="text-xl font-semibold text-gray-800">لوحة التحكم</h1>
                </div>
                
                <div class="flex items-center gap-4">
                    <a href="{{ url('/') }}" target="_blank" class="flex items-center gap-2 text-sm font-medium text-indigo-600 bg-indigo-50 hover:bg-indigo-100 px-4 py-2 rounded-lg transition duration-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        <span class="hidden sm:inline">عرض المتجر</span>
                    </a>

                    <span class="text-sm font-medium text-gray-600 bg-gray-100 px-4 py-2 rounded-lg hidden md:block">
                        المدير: {{ Auth::user()->name }}
                    </span>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-4 md:p-6 bg-gray-100">
                @yield('content')
            </main>

        </div>
    </div>

    <script>
        if (localStorage.getItem('sidebar_closed') === 'true' && window.innerWidth >= 768) {
            document.getElementById('sidebar').classList.remove('md:translate-x-0');
            document.getElementById('main-content').classList.remove('md:mr-64');
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const overlay = document.getElementById('sidebar-overlay');
            const toggleBtn = document.getElementById('toggle-sidebar');
            const closeMobileBtn = document.getElementById('close-sidebar-mobile');

            const toggleSidebar = () => {
                const isDesktop = window.innerWidth >= 768;

                if (isDesktop) {
                    // منطق الشاشات الكبيرة (الكمبيوتر)
                    const isCurrentlyClosed = !sidebar.classList.contains('md:translate-x-0');

                    if (isCurrentlyClosed) {
                        // إظهار الشريط
                        sidebar.classList.add('md:translate-x-0');
                        mainContent.classList.add('md:mr-64');
                        localStorage.setItem('sidebar_closed', 'false');
                    } else {
                        // إخفاء الشريط لتوسيع المساحة
                        sidebar.classList.remove('md:translate-x-0');
                        mainContent.classList.remove('md:mr-64');
                        localStorage.setItem('sidebar_closed', 'true');
                    }
                } else {
                    // منطق الشاشات الصغيرة (الهواتف)
                    const isCurrentlyClosed = sidebar.classList.contains('translate-x-full');

                    if (isCurrentlyClosed) {
                        // فتح القائمة بتأثير سينمائي
                        sidebar.classList.remove('translate-x-full');
                        overlay.classList.remove('hidden');
                        setTimeout(() => overlay.classList.remove('opacity-0'), 10);
                    } else {
                        // إغلاق القائمة
                        sidebar.classList.add('translate-x-full');
                        overlay.classList.add('opacity-0');
                        setTimeout(() => overlay.classList.add('hidden'), 500);
                    }
                }
            };

            // ربط الأزرار بالدالة
            toggleBtn.addEventListener('click', toggleSidebar);
            if(closeMobileBtn) closeMobileBtn.addEventListener('click', toggleSidebar);
            if(overlay) overlay.addEventListener('click', toggleSidebar);

            // ----------------------------------------------------
            // كود SweetAlert الخاص بالرسائل (الذي كان موجوداً مسبقاً)
            // ----------------------------------------------------
            @if(session('success'))
                Swal.fire({ icon: 'success', title: 'نجاح!', text: "{{ session('success') }}", timer: 3000, showConfirmButton: false });
            @endif
    
            @if(session('error'))
                Swal.fire({ icon: 'error', title: 'خطأ!', text: "{{ session('error') }}", confirmButtonColor: '#4f46e5' });
            @endif
    
            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault(); 
                    Swal.fire({
                        title: 'هل أنت متأكد؟',
                        text: "لن تتمكن من التراجع عن هذه الخطوة!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444', 
                        cancelButtonColor: '#9ca3af', 
                        confirmButtonText: 'نعم، قم بالحذف!',
                        cancelButtonText: 'إلغاء'
                    }).then((result) => {
                        if (result.isConfirmed) { this.submit(); }
                    })
                });
            });
        });
    </script>
</body>

</html>
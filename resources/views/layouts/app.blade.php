<!DOCTYPE html>
<html lang="ar" dir="rtl" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>AURA | هالة الأناقة والتقنية</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: '#001f3f',
                        silver: '#C0C0C0',
                        matte: '#1a1a1a',
                    },
                    fontFamily: {
                        sans: ['Tajawal', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-800 antialiased flex flex-col min-h-screen">

    <nav class="bg-navy text-white shadow-xl sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="relative">
                    <img src="{{ asset('images/logo.png') }}" 
                        alt="AURA Logo" 
                        {{-- قمت بزيادة الارتفاع من h-12 إلى h-16 ليظهر الشعار أكبر وأوضح --}}
                        class="h-16 w-auto transition-all duration-500 transform group-hover:scale-110 
                                {{-- هذا الظل الفضي سيجعل كلمة AURA السوداء تبرز فوق الخلفية الزرقاء --}}
                                filter drop-shadow-[0_0_5px_rgba(192,192,192,0.6)]">
                </div>
                
                {{-- إضافة نص AURA بجانب الشعار لتعزيز الهوية البصرية --}}
                <span class="text-3xl font-black tracking-tighter text-white group-hover:text-silver transition-colors">
                    AURA
                </span>
            </a>

            <div class="hidden md:flex space-x-reverse space-x-8 font-medium">
                <a href="{{ route('home') }}" 
                   class="transition duration-300 border-b-2 pb-1 {{ !request('category_id') ? 'border-silver text-silver' : 'border-transparent hover:border-silver hover:text-silver' }}">
                    الرئيسية
                </a>

                @foreach(\App\Models\Category::all() as $category)
                    <a href="{{ route('home', ['category_id' => $category->id]) }}" 
                       class="transition duration-300 border-b-2 pb-1 {{ request('category_id') == $category->id ? 'border-silver text-silver' : 'border-transparent hover:border-silver hover:text-silver' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>

            <div class="flex items-center space-x-reverse space-x-4">
                <form action="{{ route('home') }}" method="GET" class="relative group">
                    <input type="text" name="search" value="{{ request('search') }}" 
                        placeholder="ابحث عن أناقتك..." 
                        class="bg-white border border-gray-200 text-navy font-bold text-sm rounded-full py-2 pr-10 pl-4 w-40 focus:w-64 focus:border-silver focus:ring-1 focus:ring-silver transition-all duration-300 outline-none placeholder-gray-400 shadow-sm">
                    
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 group-hover:text-navy transition-colors">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>
                
                <a href="{{ route('cart.index') }}" class="relative group p-2 transition-all duration-300">
                    <i class="fa-solid fa-cart-shopping text-2xl text-white group-hover:text-silver"></i>
                    <span class="font-bold">السلة</span>
                    <span id="cart-counter" class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 border-navy shadow-sm transition-transform duration-300">
                        {{ is_array(session('cart')) ? count(session('cart')) : 0 }}
                    </span>
                </a>

                @guest
                    <a href="{{ route('login') }}" class="font-bold text-sm hover:text-silver transition duration-300 mr-4">دخول</a>
                    <a href="{{ route('register') }}" class="bg-silver text-navy px-4 py-1.5 rounded-full font-bold text-sm hover:bg-white transition duration-300 shadow-md">تسجيل</a>
                @else
                    <a href="{{ route('orders.index') }}" class="relative group p-2 transition-all duration-300 mr-2">
                        <i class="fa-solid fa-box-open text-lg group-hover:text-silver"></i>
                        <span class="font-bold">طلباتي</span>
                    </a>

                    <div class="relative group cursor-pointer p-2">
                        <div class="flex items-center gap-2 hover:text-silver transition duration-300">
                            <i class="fa-solid fa-user-circle text-xl"></i>
                            <span class="font-bold text-sm">{{ Auth::user()->name }}</span>
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </div>
                        
                        <div class="absolute top-full left-0 mt-2 w-48 bg-white border border-gray-100 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 overflow-hidden text-navy">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-3 text-sm font-bold hover:bg-gray-50 border-b border-gray-50 transition-colors">
                                <i class="fa-solid fa-gear ml-2 text-gray-400"></i> إعدادات الحساب
                            </a>

                            @if(Auth::user() && Auth::user()->role === 'admin')
                                <x-dropdown-link :href="route('admin.dashboard')" class="text-indigo-600 font-bold hover:bg-indigo-50">
                                    {{ __('لوحة تحكم الإدارة') }}
                                </x-dropdown-link>
                            @endif
                            
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="w-full text-right px-4 py-3 text-sm font-bold text-red-600 hover:bg-red-50 transition-colors">
                                    <i class="fa-solid fa-arrow-right-from-bracket ml-2"></i> تسجيل الخروج
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth
                
            </div>
        </div>
    </nav>

    <main class="flex-grow container mx-auto px-4 py-12">
        @if(session('success'))
            <div id="flash-message" class="fixed top-20 right-10 z-50 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-3 transition-opacity duration-500">
                <i class="fa-solid fa-circle-check text-xl"></i>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
            <script>
                setTimeout(() => {
                    let msg = document.getElementById('flash-message');
                    if(msg) {
                        msg.classList.add('opacity-0');
                        setTimeout(() => msg.remove(), 500);
                    }
                }, 3000);
            </script>
        @endif

        @yield('content')
    </main>

    <footer class="bg-matte text-gray-300 pt-16 pb-8 border-t-4 border-navy mt-auto">
        <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">
            <!-- <div>
                <h3 class="text-2xl font-bold text-white mb-4 tracking-widest">AURA</h3>
                <p class="text-sm leading-relaxed text-gray-400">
                   
                </p>
            </div> -->
            <div class="lg:col-span-1 lg:pl-16">
                <h2 class="text-3xl font-bold text-white tracking-wider mb-6">AURA</h2>
                <p class="text-gray-400 leading-relaxed text-sm text-justify">
                     وجهتك الأولى للفخامة. نجمع بين أحدث التقنيات الإلكترونية وأرقى خطوط الموضة لنقدم لك تجربة تسوق استثنائية. </p>
            </div>
            <div>
                <h4 class="text-lg font-bold text-white mb-4">روابط سريعة</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-white transition">من نحن</a></li>
                    <li><a href="{{ route('returns') }}" class="text-gray-400 hover:text-white transition">سياسة الاسترجاع</a></li>
                    <li><a href="{{ route('terms') }}" class="text-gray-400 hover:text-white transition">الشروط والأحكام</a></li>
                    <li><a href="{{ route('privacy') }}" class="text-gray-400 hover:text-white transition">سياسة الخصوصية</a></li>
                </ul>
            </div>
            

            <div>
                <h3 class="text-white font-bold text-lg mb-6">تواصل معنا</h3>
                <!-- أزلنا justify-end لكي تصطف العناصر تحت العنوان مباشرة -->
                <ul class="space-y-4 text-sm">
                    
                    <!-- 1. رابط الإيميل (يفتح تطبيق البريد مباشرة مع عنوان رسالة جاهز) -->
                    <li class="flex items-center gap-3">
                        <!-- أيقونة الإيميل -->
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <a href="mailto:supportaura@gmail.com?subject=استفسار من متجر AURA" class="text-gray-400 hover:text-indigo-400 transition duration-300" dir="ltr">
                            supportaura@gmail.com
                        </a>
                    </li>

                    <!-- 2. رابط الواتساب (يفتح المحادثة مباشرة) -->
                    <li class="flex items-center gap-3">
                        <!-- أيقونة الواتساب -->
                        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12.031 0C5.385 0 0 5.384 0 12.031c0 2.124.552 4.194 1.6 6.023L.162 23.36l5.44-1.427c1.761.942 3.743 1.438 5.829 1.438 6.646 0 12.031-5.384 12.031-12.031C23.462 5.384 18.077 0 12.031 0zm3.565 17.382c-.538 1.517-2.617 1.93-3.666 2.052-.77.09-1.84-.084-5.26-1.503-4.148-1.72-6.84-5.945-7.05-6.223-.21-.28-1.683-2.235-1.683-4.262 0-2.027 1.05-3.033 1.423-3.435.372-.401.815-.502 1.084-.502.27 0 .54.004.772.015.263.012.616-.101.963.738.356.862 1.206 2.946 1.312 3.162.106.216.177.467.042.737-.134.27-.202.435-.401.668-.201.233-.42.526-.6.713-.201.21-.413.438-.172.852.24.413 1.07 1.765 2.296 2.858 1.583 1.411 2.923 1.848 3.336 2.06.413.212.656.178.9-.104.244-.282 1.05-1.22 1.334-1.638.284-.418.568-.35.946-.215.378.134 2.392 1.127 2.8 1.332.408.204.68.305.778.474.098.17.098.983-.44 2.5z"></path>
                        </svg>
                        <!-- استخدام wa.me لفتح الواتساب مع رسالة افتراضية -->
                        <a href="https://wa.me/212714885554?text=مرحباً%20فريق%20AURA،%20لدي%20استفسار" target="_blank" class="text-gray-400 hover:text-green-500 transition duration-300" dir="ltr">
                            +212 714885554
                        </a>
                    </li>

                </ul>
            </div>



        </div>
        <div class="text-center text-sm text-gray-500 border-t border-gray-800 pt-8">
            &copy; {{ date('Y') }} متجر AURA. جميع الحقوق محفوظة لمشروع التخرج.
        </div>
    </footer>

    <script>
        function showToast(message) {
            let toastContainer = document.getElementById('toast-container');
            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.id = 'toast-container';
                toastContainer.className = 'fixed top-24 left-5 z-50 flex flex-col gap-2'; 
                document.body.appendChild(toastContainer);
            }

            let toast = document.createElement('div');
            toast.className = 'bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg transform transition-all duration-300 -translate-x-full flex items-center gap-3 font-bold';
            toast.innerHTML = `<i class="fa-solid fa-check-circle"></i> <span>${message}</span>`;

            toastContainer.appendChild(toast);

            setTimeout(() => toast.classList.remove('-translate-x-full'), 10);
            setTimeout(() => {
                toast.classList.add('-translate-x-full');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        function addToCart(event, form) {
            event.preventDefault(); 

            let url = form.action;
            let formData = new FormData(form);
            let button = form.querySelector('button[type="submit"]');
            let originalContent = button.innerHTML;

            button.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> جاري الإضافة...';
            button.disabled = true;

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let counter = document.getElementById('cart-counter');
                    if (counter) {
                        counter.innerText = data.cart_count;
                        counter.classList.add('scale-150');
                        setTimeout(() => counter.classList.remove('scale-150'), 300);
                    }
                    showToast(data.message); 
                }
            })
            .catch(error => console.error('Error:', error))
            .finally(() => {
                button.innerHTML = originalContent;
                button.disabled = false;
            });
        }
    </script>



// IA الكود الخاص بال ---------------------------------------------------------------------------------------------------------



<div id="aura-chatbot-widget" class="fixed bottom-6 right-6 z-50" dir="rtl">
        
        <div id="chat-window" class="hidden bg-white w-80 sm:w-96 rounded-2xl shadow-2xl border border-gray-100 flex-col overflow-hidden transition-all duration-300 mb-4 transform origin-bottom-right scale-0">
            
            <div class="bg-indigo-900 text-white p-4 flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 bg-green-400 rounded-full animate-pulse"></span>
                    <h3 class="font-bold text-sm">مساعد AURA الذكي</h3>
                </div>
                <button id="close-chat" class="text-gray-300 hover:text-white text-2xl leading-none">&times;</button>
            </div>

            <div id="chat-messages" class="p-4 h-80 overflow-y-auto bg-gray-50 flex flex-col gap-3 text-sm">
                <div class="bg-white border border-gray-100 text-gray-800 p-3 rounded-xl rounded-tr-none self-start max-w-[85%] shadow-sm">
                    مرحباً بك! أنا المساعد الذكي. اسألني عن أي منتج تبحث عنه، أو عن أسعارنا المتوفرة.
                </div>
            </div>

            <div class="p-3 bg-white border-t border-gray-100 flex items-center gap-2">
                <input type="text" id="chat-input" placeholder="اكتب استفسارك هنا..." class="flex-1 px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 text-sm bg-gray-50 focus:bg-white transition-all">
                
                <button id="send-chat" class="bg-indigo-600 hover:bg-indigo-700 text-white p-2 rounded-xl transition duration-300 shadow-md">
                    <svg class="w-5 h-5 transform rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                </button>
            </div>
        </div>

        <button id="chatbot-toggle" class="w-14 h-14 bg-indigo-900 text-white rounded-full shadow-lg hover:shadow-xl hover:bg-indigo-800 flex items-center justify-center transition transform hover:scale-105 float-right">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
        </button>
    </div>








    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('chatbot-toggle');
            const closeBtn = document.getElementById('close-chat');
            const chatWindow = document.getElementById('chat-window');
            const chatMessages = document.getElementById('chat-messages');
            const chatInput = document.getElementById('chat-input');
            const sendBtn = document.getElementById('send-chat');

            // فتح وإغلاق النافذة بأنيميشن
            toggleBtn.addEventListener('click', () => {
                chatWindow.classList.remove('hidden');
                chatWindow.classList.add('flex');
                setTimeout(() => chatWindow.classList.remove('scale-0'), 10);
            });

            closeBtn.addEventListener('click', () => {
                chatWindow.classList.add('scale-0');
                setTimeout(() => {
                    chatWindow.classList.add('hidden');
                    chatWindow.classList.remove('flex');
                }, 300);
            });

            // دالة إرسال الرسالة
            async function sendMessage() {
                const message = chatInput.value.trim();
                if (!message) return;

                // طباعة رسالة الزبون في الشاشة
                appendMessage('user', message);
                chatInput.value = '';

                // إضافة نقط التحميل (Loading...)
                const loadingId = appendLoading();

                try {
                    // إرسال الطلب إلى الخادم
                    const response = await fetch('{{ route("chatbot.ask") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}' // حماية لارافيل الأساسية
                        },
                        body: JSON.stringify({ message: message })
                    });

                    const data = await response.json();
                    
                    // حذف التحميل وطباعة رد الذكاء الاصطناعي
                    document.getElementById(loadingId).remove();
                    appendMessage('bot', data.reply);

                } catch (error) {
                    document.getElementById(loadingId).remove();
                    appendMessage('bot', 'حدث خطأ في الاتصال، يرجى المحاولة لاحقاً.');
                }
            }

            // تفعيل الإرسال بالضغط على الزر أو زر Enter
            sendBtn.addEventListener('click', sendMessage);
            chatInput.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') sendMessage();
            });

            // دالة إنشاء الفقاعات النصية (Chat Bubbles)
            function appendMessage(sender, text) {
                const div = document.createElement('div');
                // تنسيق رسالة الزبون مقابل رسالة البوت
                div.className = sender === 'user' 
                    ? 'bg-indigo-600 text-white p-3 rounded-xl rounded-tl-none self-end max-w-[85%] shadow-sm'
                    : 'bg-white border border-gray-100 text-gray-800 p-3 rounded-xl rounded-tr-none self-start max-w-[85%] shadow-sm';
                
                div.innerText = text;
                chatMessages.appendChild(div);
                // النزول التلقائي لأسفل المحادثة
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            // دالة شكل التحميل (ثلاث نقاط متحركة)
            function appendLoading() {
                const id = 'loading-' + Date.now();
                const div = document.createElement('div');
                div.id = id;
                div.className = 'bg-white border border-gray-100 text-gray-500 p-3 rounded-xl rounded-tr-none self-start shadow-sm flex gap-1 items-center h-10';
                div.innerHTML = '<span class="animate-bounce inline-block w-1.5 h-1.5 bg-gray-400 rounded-full"></span><span class="animate-bounce inline-block w-1.5 h-1.5 bg-gray-400 rounded-full" style="animation-delay: 0.2s"></span><span class="animate-bounce inline-block w-1.5 h-1.5 bg-gray-400 rounded-full" style="animation-delay: 0.4s"></span>';
                chatMessages.appendChild(div);
                chatMessages.scrollTop = chatMessages.scrollHeight;
                return id;
            }
        });
    </script>




</body>
</html>
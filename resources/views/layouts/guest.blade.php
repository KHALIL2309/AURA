<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>AURA | تسجيل الدخول</title>

    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">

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
<body class="font-sans text-navy antialiased bg-gray-50">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
         
    <div class="flex flex-col items-center mb-0 {{-- قمنا بتصغير الـ mb من 8 أو 6 إلى 2 فقط --}}">
        <a href="/">
            <img src="{{ asset('images/logo.png') }}" 
                alt="AURA Logo" 
                {{-- الحجم الذي استقررت عليه مع إضافة فلاتر الإضاءة --}}
                class="w-50 h-40 object-contain filter drop-shadow-[0_0_15px_rgba(192,192,192,0.4)] hover:scale-105 transition-transform duration-500">
        </a>
    </div>

    <div class="w-full sm:max-w-md mt-0 {{-- قمنا بتصغير الـ mt هنا أيضاً ليلتصق أكثر بالشعار --}} px-8 py-10 bg-white shadow-2xl overflow-hidden sm:rounded-3xl border border-gray-100">
        {{ $slot }}
    </div>

        
    </div>
</body>
</html>
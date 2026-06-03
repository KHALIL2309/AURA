<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <div class="text-center mb-8">
            <h2 class="text-2xl font-black text-navy">مرحباً بعودتك!</h2>
            <p class="text-sm text-gray-500 mt-2">سجل دخولك لمتابعة التسوق في متجرك المفضل</p>
        </div>

        <div>
            <label for="email" class="block font-bold text-sm text-gray-700 mb-2">البريد الإلكتروني</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="block w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-navy focus:ring-navy focus:ring-1 outline-none transition-all">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="block font-bold text-sm text-gray-700 mb-2">كلمة المرور</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="block w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-navy focus:ring-navy focus:ring-1 outline-none transition-all">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-navy shadow-sm focus:ring-navy" name="remember">
                <span class="mr-2 text-sm text-gray-600 font-bold">تذكرني</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-gray-500 hover:text-navy font-bold transition-colors" href="{{ route('password.request') }}">
                    نسيت كلمة المرور؟
                </a>
            @endif
        </div>

        <button type="submit" class="w-full bg-navy text-white py-4 rounded-xl font-bold text-lg hover:bg-matte transition-all duration-300 shadow-lg shadow-navy/20 flex justify-center items-center gap-2">
            <i class="fa-solid fa-arrow-right-to-bracket"></i> تسجيل الدخول
        </button>
        
        <p class="text-center text-sm text-gray-600 mt-6 font-bold">
            ليس لديك حساب؟ 
            <a href="{{ route('register') }}" class="text-navy hover:text-silver transition-colors border-b border-navy pb-0.5">أنشئ حساباً جديداً</a>
        </p>
    </form>
</x-guest-layout>
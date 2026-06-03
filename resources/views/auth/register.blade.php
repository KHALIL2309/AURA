<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <div class="text-center mb-8">
            <h2 class="text-2xl font-black text-navy">انضم إلى AURA</h2>
            <p class="text-sm text-gray-500 mt-2">أنشئ حسابك الجديد وابدأ تجربة تسوق استثنائية</p>
        </div>

        <div>
            <label for="name" class="block font-bold text-sm text-gray-700 mb-2">الاسم الكامل</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="block w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-navy focus:ring-navy focus:ring-1 outline-none transition-all">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <label for="email" class="block font-bold text-sm text-gray-700 mb-2">البريد الإلكتروني</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="block w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-navy focus:ring-navy focus:ring-1 outline-none transition-all">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="block font-bold text-sm text-gray-700 mb-2">كلمة المرور</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" class="block w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-navy focus:ring-navy focus:ring-1 outline-none transition-all">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="block font-bold text-sm text-gray-700 mb-2">تأكيد كلمة المرور</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="block w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-navy focus:ring-navy focus:ring-1 outline-none transition-all">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="w-full bg-navy text-white py-4 rounded-xl font-bold text-lg hover:bg-matte transition-all duration-300 shadow-lg shadow-navy/20 flex justify-center items-center gap-2">
            <i class="fa-solid fa-user-plus"></i> إنشاء الحساب
        </button>

        <p class="text-center text-sm text-gray-600 mt-6 font-bold">
            لديك حساب بالفعل؟ 
            <a href="{{ route('login') }}" class="text-navy hover:text-silver transition-colors border-b border-navy pb-0.5">سجل دخولك الآن</a>
        </p>
    </form>
</x-guest-layout>
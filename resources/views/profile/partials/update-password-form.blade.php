<section>
    <header>
        <h2 class="text-xl font-black text-gray-900 mb-2">
            تغيير كلمة المرور
        </h2>
        <p class="text-sm text-gray-500 mb-8">
            تأكد من استخدام كلمة مرور قوية للحفاظ على أمان حسابك.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-sm font-bold text-gray-700 mb-2">كلمة المرور الحالية</label>
            <input id="update_password_current_password" name="current_password" type="password" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-600 focus:ring-indigo-600 focus:ring-1 outline-none transition-all bg-gray-50 focus:bg-white" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-sm text-red-600" />
        </div>

        <div>
            <label for="update_password_password" class="block text-sm font-bold text-gray-700 mb-2">كلمة المرور الجديدة</label>
            <input id="update_password_password" name="password" type="password" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-600 focus:ring-indigo-600 focus:ring-1 outline-none transition-all bg-gray-50 focus:bg-white" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-sm text-red-600" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-sm font-bold text-gray-700 mb-2">تأكيد كلمة المرور الجديدة</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-600 focus:ring-indigo-600 focus:ring-1 outline-none transition-all bg-gray-50 focus:bg-white" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-sm text-red-600" />
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-gray-100">
            <button type="submit" class="bg-indigo-900 text-white px-10 py-3 rounded-xl font-bold hover:bg-indigo-800 transition duration-300 shadow-md">
                تحديث كلمة المرور
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="text-sm font-bold text-green-600">
                    تم التحديث بنجاح.
                </p>
            @endif
        </div>
    </form>
</section>
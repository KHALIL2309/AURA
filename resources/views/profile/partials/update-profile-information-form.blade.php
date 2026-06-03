<section>
    <header>
        <h2 class="text-xl font-black text-gray-900 mb-2">
            المعلومات الشخصية
        </h2>
        <p class="text-sm text-gray-500 mb-8">
            قم بتحديث بيانات حسابك، بريدك الإلكتروني، ورقم هاتفك.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-sm font-bold text-gray-700 mb-2">الاسم الكامل</label>
            <input id="name" name="name" type="text" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-600 focus:ring-indigo-600 focus:ring-1 outline-none transition-all bg-gray-50 focus:bg-white" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
            <x-input-error class="mt-2 text-sm text-red-600" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="block text-sm font-bold text-gray-700 mb-2">البريد الإلكتروني</label>
            <input id="email" name="email" type="email" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-600 focus:ring-indigo-600 focus:ring-1 outline-none transition-all bg-gray-50 focus:bg-white" value="{{ old('email', $user->email) }}" required autocomplete="username" />
            <x-input-error class="mt-2 text-sm text-red-600" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        بريدك الإلكتروني غير موثق.
                        <button form="send-verification" class="underline text-sm text-indigo-600 hover:text-indigo-900 rounded-md focus:outline-none">
                            اضغط هنا لإعادة إرسال رابط التوثيق.
                        </button>
                    </p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            تم إرسال رابط توثيق جديد إلى بريدك الإلكتروني.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="phone" class="block text-sm font-bold text-gray-700 mb-2">رقم الهاتف</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-600 focus:ring-indigo-600 focus:ring-1 outline-none transition-all bg-gray-50 focus:bg-white">
                <x-input-error class="mt-2 text-sm text-red-600" :messages="$errors->get('phone')" />
            </div>

            <div>
                <label for="city" class="block text-sm font-bold text-gray-700 mb-2">المدينة</label>
                <input id="city" name="city" type="text" value="{{ old('city', $user->city) }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-600 focus:ring-indigo-600 focus:ring-1 outline-none transition-all bg-gray-50 focus:bg-white">
                <x-input-error class="mt-2 text-sm text-red-600" :messages="$errors->get('city')" />
            </div>
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-gray-100">
            <button type="submit" class="bg-indigo-900 text-white px-10 py-3 rounded-xl font-bold hover:bg-indigo-800 transition duration-300 shadow-md">
                حفظ التعديلات
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="text-sm font-bold text-green-600">
                    تم الحفظ بنجاح.
                </p>
            @endif
        </div>
    </form>
</section>
<section class="space-y-6">
    <header>
        <h2 class="text-xl font-black text-red-600 mb-2">
            حذف الحساب نهائياً
        </h2>
        <p class="text-sm text-gray-500 mb-6">
            بمجرد حذف حسابك، سيتم مسح جميع بياناتك بشكل نهائي. يرجى تحميل أي معلومات تود الاحتفاظ بها قبل الحذف.
        </p>
    </header>

    <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')" class="bg-red-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-red-700 transition duration-300 shadow-md">
        حذف الحساب
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-8">
            @csrf
            @method('delete')

            <h2 class="text-xl font-bold text-gray-900">
                هل أنت متأكد من رغبتك في حذف الحساب؟
            </h2>

            <p class="mt-2 text-sm text-gray-500 mb-6">
                يرجى إدخال كلمة المرور الخاصة بك لتأكيد عملية الحذف النهائي للحساب والبيانات.
            </p>

            <div class="mt-6">
                <label for="password" class="sr-only">كلمة المرور</label>
                <input id="password" name="password" type="password" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-red-600 focus:ring-red-600 focus:ring-1 outline-none transition-all bg-gray-50 focus:bg-white" placeholder="أدخل كلمة المرور لتأكيد الحذف" />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-sm text-red-600" />
            </div>

            <div class="mt-8 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')" class="bg-gray-200 text-gray-800 px-6 py-2.5 rounded-xl font-bold hover:bg-gray-300 transition duration-300">
                    إلغاء
                </button>

                <button type="submit" class="bg-red-600 text-white px-8 py-2.5 rounded-xl font-bold hover:bg-red-700 transition duration-300 shadow-md">
                    تأكيد الحذف
                </button>
            </div>
        </form>
    </x-modal>
</section>
@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-16">
    <div class="max-w-4xl mx-auto bg-white p-8 md:p-12 rounded-2xl shadow-sm border border-gray-100">
        <h1 class="text-3xl font-bold text-gray-900 mb-6 border-b pb-4">سياسة الاسترجاع والاستبدال</h1>
        <div class="space-y-6 text-gray-700 leading-relaxed">
            <section>
                <h2 class="text-xl font-semibold text-indigo-600 mb-2">مدة الاسترجاع</h2>
                <p>حرصاً منا على ثقتكم، يتيح متجر AURA استرجاع أو استبدال المنتجات خلال 7 أيام عمل من تاريخ استلام الطلب، وفقاً لقانون حماية المستهلك.</p>
            </section>
            <section>
                <h2 class="text-xl font-semibold text-indigo-600 mb-2">شروط الاسترجاع</h2>
                <ul class="list-disc list-inside space-y-2">
                    <li>يجب أن يكون المنتج في حالته الأصلية وغير مستخدم.</li>
                    <li>يجب إرجاع المنتج في غلافه الأصلي مع كافة الملحقات والفاتورة المرفقة.</li>
                    <li>لا تشمل سياسة الاسترجاع المنتجات التي تعرضت للتلف بسبب سوء الاستخدام.</li>
                </ul>
            </section>
            <section>
                <p class="font-medium mt-4">لتقديم طلب استرجاع، يرجى التواصل معنا عبر البريد الإلكتروني: <a class="text-indigo-600" href="mailto:supportaura01@gmail.com?subject= AURA استفسار على متجر">supportaura01</a></p>
            </section>
        </div>
    </div>
</div>
@endsection
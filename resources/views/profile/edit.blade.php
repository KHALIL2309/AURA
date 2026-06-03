@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12 max-w-4xl font-['Tajawal'] dir='rtl'">
    
    <h2 class="text-3xl font-black text-indigo-900 mb-8 border-r-4 border-indigo-500 pr-4">
        إعدادات الحساب
    </h2>

    <div class="space-y-8">
        
        <div class="bg-white p-8 md:p-10 rounded-3xl shadow-sm border border-gray-150">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="bg-white p-8 md:p-10 rounded-3xl shadow-sm border border-gray-150">
            @include('profile.partials.update-password-form')
        </div>

        <div class="bg-red-50 p-8 md:p-10 rounded-3xl shadow-sm border border-red-100">
            @include('profile.partials.delete-user-form')
        </div>

    </div>
</div>
@endsection
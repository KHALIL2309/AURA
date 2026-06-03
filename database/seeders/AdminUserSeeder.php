<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User; // استدعاء موديل المستخدم
use Illuminate\Support\Facades\Hash; // استدعاء كلاس التشفير لكلمة المرور

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إنشاء حساب المدير
        User::create([
            'name' => 'AURA ADMIN',
            'email' => 'admin@aura.com',
            'password' => Hash::make('password123'), // تشفير كلمة المرور
            'phone' => '0600000000',
            'city' => 'Nador',
            'role' => 'admin', // 
        ]);
    }
}

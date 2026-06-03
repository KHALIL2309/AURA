<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Product;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        // 1. التحقق من أن الزبون أرسل رسالة فعلاً
        $request->validate([
            'message' => 'required|string|max:500'
        ]);

        $userMessage = $request->input('message');

        // 2. جلب المنتجات المتوفرة لتعليم البوت (RAG Context)
        // نجلب الاسم والسعر فقط لتقليل حجم البيانات المرسلة
        $products = Product::where('stock', '>', 0)->get(['name', 'price']);
        
        $context = "أنت لست ذكاءً اصطناعياً عاماً للمحادثة. أنت روبوت خدمة عملاء مبرمج حصرياً لمتجر AURA. 
        تعليماتك الصارمة جداً والتي يمنع تجاوزها:
        1. يمنع منعاً باتاً الإجابة على أي سؤال خارج نطاق متجر AURA، منتجاته، وأسعاره.
        2. إذا سألك المستخدم عن أي موضوع عام (برمجة، سياسة، تاريخ، طقس...)، يجب أن ترفض الإجابة فوراً وترد بعبارة واحدة فقط: 'عذراً، أنا هنا حصراً لمساعدتك في تصفح وشراء منتجات متجر AURA.'
        3. لا تخترع أي منتجات من عندك. الإجابة تكون فقط بناءً على هذه القائمة الفعلية: \n";
        
        foreach ($products as $product) {
            $context .= "- " . $product->name . " بسعر " . $product->price . " د.م\n";
        }
        
        $context .= "\nتعليمات صارمة: لا تخترع أي منتجات غير موجودة في هذه القائمة. إذا سألك الزبون عن منتج غير موجود، اعتذر بلباقة وقل أنك لا تتوفر عليه حالياً. اجعل إجاباتك قصيرة ومفيدة.";

        // 3. إرسال الطلب إلى Google Gemini API
        $apiKey = env('GEMINI_API_KEY');
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash:generateContent?key=" . $apiKey;






        try {
            // احتفظنا بخصائص تجاوز SSL ووقت الانتظار الطويل
            $response = Http::withoutVerifying()
                ->timeout(120)
                ->post($url, [
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [
                                ['text' => $context . "\n\nسؤال الزبون: " . $userMessage]
                            ]
                        ]
                    ]
                ]);

            // معالجة الرد
            if ($response->successful()) {
                $botReply = $response->json()['candidates'][0]['content']['parts'][0]['text'];
                return response()->json(['reply' => $botReply]);
            } else {
                // تسجيل الخطأ الحقيقي في ملف لارافيل (للمدير فقط)
                \Log::error('Gemini API Error: ' . $response->body());
                
                // إظهار رسالة لطيفة للزبون
                return response()->json(['reply' => 'عذراً، أواجه ضغطاً كبيراً في الطلبات حالياً 😅. المرجو المحاولة بعد قليل.'], 500);
            }

        } catch (\Exception $e) {
            // تسجيل الخطأ التقني (مثل انقطاع الاتصال) في ملف لارافيل
            \Log::error('Chatbot System Error: ' . $e->getMessage());
            
            // إظهار رسالة لطيفة للزبون
            return response()->json(['reply' => 'عذراً، شبكة الاتصال مشغولة بعض الشيء. هل يمكنك إعادة طرح سؤالك بعد ثوانٍ؟'], 500);
        }



        
    }
}
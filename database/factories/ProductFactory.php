<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $categoryId = fake()->numberBetween(1, 2);

        // قائمة كلمات للأجهزة الإلكترونية (القسم 1)
        $techNames = ['Smart Watch Series X', 'Wireless Earbuds Pro', 'UltraSlim Laptop', 'Noise Cancelling Headphones', 'Portable Power Station'];
        
        // قائمة كلمات للملابس الفخمة (القسم 2)
        $fashionNames = ['Classic Silk Shirt', 'Premium Cotton Blazer', 'Midnight Leather Jacket', 'Urban Luxury Hoodie', 'Slim Fit Chinos'];

        // اختيار اسم عشوائي من القائمة المناسبة للقسم
        $name = $categoryId == 1 
                ? fake()->randomElement($techNames) 
                : fake()->randomElement($fashionNames);

        return [
            'category_id' => $categoryId,
            'name' => $name, 
            'description' => fake()->paragraph(4), 
            'price' => fake()->numberBetween(5, 500) * 10 - 0.01, 
            'stock' => fake()->numberBetween(0, 100),
        ];

        

        }
        
        
    }
        
        //     return [
        //         //
    
               
        //         'category_id' => fake()->numberBetween(1, 2),  // اختيار تصنيف عشوائي بين 1 (إلكترونيات) و 2 (ملابس)
                            
        //         'name' => fake()->words(3, true),  // توليد اسم منتج وهمي من 3 كلمات
                            
        //         'description' => fake()->paragraph(4), //  توليد الوصف ليكون فقرة غنية من 4 جمل
    
               
        //         'price' => fake()->numberBetween(50, 5500) * 10 - 0.01,  // سيعطيك أسعاراً مثل 49.99 أو 120.99
               
        //         // 'price' => fake()->randomFloat(2, 50, 5000),  // توليد سعر عشوائي بين 50 و 5000
    
        //         // توليد كمية مخزون عشوائية بين 1 و 100
        //         'stock' => fake()->numberBetween(1, 100),
    
        //         ];
        // 
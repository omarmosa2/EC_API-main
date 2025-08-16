<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\Category;

class ProductCategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();
        $categories = [
            'Smartphones',
            'Laptops',
            'Headphones',
            'Cameras',
            'TVs',
            'Gaming Consoles',
            'Smartwatches',
            'Speakers',
            'Accessories',
        ];
    
        // التأكد من وجود منتجات
        if ($products->isEmpty()) {
            $this->command->info('No products found! Please seed products first.');
            return;
        }
    
        // ربط كل منتج بعدة فئات عشوائية
        foreach ($products as $product) {
            // اختيار عدد عشوائي من الفئات (بين 1 و 3)
            $randomCategories = collect($categories)->random(rand(1, 3));
    
            // ربط المنتج بالفئات المختارة
            foreach ($randomCategories as $category) {
                // البحث أو إنشاء الفئة
                $categoryInstance = Category::firstOrCreate(['name' => $category]);
    
                ProductCategory::create([
                    'product_id' => $product->id,
                    'category_id' => $categoryInstance->id,
                ]);
            }
        }
    
        $this->command->info('Product categories seeded successfully!');
    }
    

}

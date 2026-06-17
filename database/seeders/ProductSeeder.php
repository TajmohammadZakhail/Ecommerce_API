<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // پیدا کردن دسته‌بندی‌ها
        $mobileCategory = Category::where('slug', 'mobile')->first();
        $laptopCategory = Category::where('slug', 'laptop')->first();
        $clothingCategory = Category::where('slug', 'clothing')->first();

        $products = [];

        // محصولات موبایل
        if ($mobileCategory) {
            $products[] = [
                'category_id' => $mobileCategory->id,
                'name' => 'سامسونگ گلکسی S24',
                'slug' => 'samsung-galaxy-s24',
                'description' => 'گوشی هوشمند سامسونگ گلکسی S24 با صفحه نمایش 6.8 اینچ و دوربین 200 مگاپیکسلی',
                'price' => 45000,
                'stock' => 10,
                'status' => 'available',
                'images' => json_encode(['s24-1.jpg', 's24-2.jpg']),
            ];
            $products[] = [
                'category_id' => $mobileCategory->id,
                'name' => 'آیفون 15 پرو',
                'slug' => 'iphone-15-pro',
                'description' => 'گوشی آیفون 15 پرو با تراشه A17 و دوربین 48 مگاپیکسلی',
                'price' => 65000,
                'stock' => 5,
                'status' => 'available',
                'images' => json_encode(['iphone15-1.jpg', 'iphone15-2.jpg']),
            ];
        }

        // محصولات لپ‌تاپ
        if ($laptopCategory) {
            $products[] = [
                'category_id' => $laptopCategory->id,
                'name' => 'مک‌بوک پرو 16',
                'slug' => 'macbook-pro-16',
                'description' => 'لپ‌تاپ اپل مک‌بوک پرو 16 با پردازنده M3 و 32GB رم',
                'price' => 85000,
                'stock' => 3,
                'status' => 'available',
                'images' => json_encode(['macbook-1.jpg', 'macbook-2.jpg']),
            ];
            $products[] = [
                'category_id' => $laptopCategory->id,
                'name' => 'دل ایکس‌پی‌اس 16',
                'slug' => 'dell-xps-16',
                'description' => 'لپ‌تاپ دل ایکس‌پی‌اس 16 با پردازنده اینتل نسل 14',
                'price' => 55000,
                'stock' => 7,
                'status' => 'available',
                'images' => json_encode(['dell-1.jpg', 'dell-2.jpg']),
            ];
        }

        // محصولات پوشاک
        if ($clothingCategory) {
            $products[] = [
                'category_id' => $clothingCategory->id,
                'name' => 'تی‌شرت مردانه',
                'slug' => 'mens-tshirt',
                'description' => 'تی‌شرت نخی مردانه با طرح ساده',
                'price' => 500,
                'stock' => 50,
                'status' => 'available',
                'images' => json_encode(['tshirt-1.jpg', 'tshirt-2.jpg']),
            ];
        }

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
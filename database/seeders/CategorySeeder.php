<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'الکترونیک', 'slug' => 'electronics', 'description' => 'محصولات الکترونیکی و دیجیتال'],
            ['name' => 'پوشاک', 'slug' => 'clothing', 'description' => 'انواع پوشاک زنانه و مردانه'],
            ['name' => 'کتاب', 'slug' => 'books', 'description' => 'کتاب‌های چاپی و الکترونیکی'],
            ['name' => 'خانه و آشپزخانه', 'slug' => 'home-kitchen', 'description' => 'لوازم خانه و آشپزخانه'],
            ['name' => 'زیبایی و سلامت', 'slug' => 'beauty-health', 'description' => 'محصولات آرایشی و بهداشتی'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // ایجاد زیردسته برای الکترونیک
        $electronics = Category::where('slug', 'electronics')->first();
        if ($electronics) {
            Category::create([
                'name' => 'موبایل',
                'slug' => 'mobile',
                'description' => 'گوشی‌های موبایل و تبلت',
                'parent_id' => $electronics->id,
            ]);
            Category::create([
                'name' => 'لپ‌تاپ',
                'slug' => 'laptop',
                'description' => 'لپ‌تاپ و کامپیوتر',
                'parent_id' => $electronics->id,
            ]);
        }
    }
}
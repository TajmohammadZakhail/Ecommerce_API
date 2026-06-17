<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Collection;

class ProductService
{
    // لیست همه محصولات با فیلترها
    public function getAllProducts(array $filters = []): Collection
    {
        $query = Product::with('category')->available();

        // فیلتر بر اساس دسته‌بندی
        if (!empty($filters['category'])) {
            $query->byCategory($filters['category']);
        }

        // فیلتر بر اساس محدوده قیمت
        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }
        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        // جستجو
        if (!empty($filters['search'])) {
            $query->search($filters['search']);
        }

        // مرتب‌سازی
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        return $query->get();
    }

    // دریافت یک محصول با جزئیات کامل
    public function getProductBySlug(string $slug): Product
    {
        return Product::with('category')->where('slug', $slug)->firstOrFail();
    }

    // ایجاد محصول جدید
    public function createProduct(array $data): Product
    {
        $data['slug'] = Str::slug($data['name']);
        $data['uuid'] = (string) Str::uuid();
        
        return Product::create($data);
    }

    // بروزرسانی محصول
    public function updateProduct(Product $product, array $data): Product
    {
        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        
        $product->update($data);
        return $product->fresh();
    }

    // حذف محصول
    public function deleteProduct(Product $product): bool
    {
        return $product->delete();
    }

    // کاهش موجودی
    public function decreaseStock(Product $product, int $quantity): Product
    {
        $product->decrement('stock', $quantity);
        return $product->fresh();
    }

    // افزایش موجودی
    public function increaseStock(Product $product, int $quantity): Product
    {
        $product->increment('stock', $quantity);
        return $product->fresh();
    }

    // محصولات پرفروش
    public function getBestSellers(int $limit = 10): Collection
    {
        return Product::withCount('orderItems')
            ->orderBy('order_items_count', 'desc')
            ->limit($limit)
            ->get();
    }
}
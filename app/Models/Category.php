<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'description', 'parent_id'
    ];

    // رابطه والد (دسته‌بندی والد)
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // رابطه فرزندان (زیردسته‌ها)
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // محصولات این دسته‌بندی
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // اسکوپ برای دسته‌بندی‌های سطح بالا (بدون والد)
    public function scopeParents($query)
    {
        return $query->whereNull('parent_id');
    }
}
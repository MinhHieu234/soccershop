<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'quantity',     // tổng số lượng (nếu cần)
        'price',
        'sale_price',   // giá sau giảm
        'discount',     // % giảm giá
        'brand',
        'color',
        'position',
        'features',
        'image_path',
    ];

    protected $casts = [
        'features'   => 'array',    // tự động cast JSON -> array
        'price'      => 'decimal:2',
        'sale_price' => 'decimal:2',
    ];

    // Nhiều product thuộc 1 category (belongsTo)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Nhiều product có nhiều size
    public function sizes()
    {
        return $this->belongsToMany(Size::class, 'product_size')
                    ->withPivot('quantity') // số lượng tồn kho cho size đó
                    ->withTimestamps();
    }
}

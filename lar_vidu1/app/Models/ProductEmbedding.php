<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductEmbedding extends Model
{
    protected $fillable = ['product_id', 'embedding'];

    protected $casts = [
        'embedding' => 'array', // tự động decode JSON thành array
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

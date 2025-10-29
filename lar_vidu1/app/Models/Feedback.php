<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    // Laravel mặc định tên bảng là "feedbacks"
    // Nếu migration bạn tạo là "feedbacks" thì KHÔNG cần dòng này
    // Nếu là "feedback" thì giữ lại:
    protected $table = 'feedbacks';

    // Các cột cho phép gán giá trị hàng loạt
    protected $fillable = [
        'user_id',
        'product_id',
        'rating',
        'content',
    ];

    /**
     * Quan hệ: 1 feedback thuộc về 1 user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Quan hệ: 1 feedback thuộc về 1 sản phẩm
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

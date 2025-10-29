<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Product;
use App\Models\ProductEmbedding;

class ChatbotController extends Controller
{
    public function send(Request $request)
    {
        $message = trim($request->input('message'));

        if (!$message) {
            return response()->json(['reply' => '⚠️ Bạn chưa nhập câu hỏi.']);
        }

        // 1. Tạo embedding cho câu hỏi bằng OpenAI
        $embedding = $this->getEmbedding($message);

        if ($embedding) {
            // 2. Tính cosine similarity với DB
            $bestMatch = ProductEmbedding::with('product')->get()->map(function ($pe) use ($embedding) {
                return [
                    'product' => $pe->product,
                    'score'   => $this->cosineSimilarity($embedding, $pe->embedding),
                ];
            })->sortByDesc('score')->first();

            // 3. Nếu match tốt thì trả về sản phẩm
            if ($bestMatch && $bestMatch['score'] > 0.80) {
                $p     = $bestMatch['product'];
                $price = number_format($p->price, 0, ',', '.');
                $img   = asset('storage/'.$p->image_path);

                // 🟢 Các nhóm từ khóa
                $quantityKeywords = ['bao nhiêu', 'còn mấy', 'số lượng', 'còn hàng', 'còn hàng ko', 'còn hàng không', 'hết hàng'];
                $priceKeywords    = ['giá', 'bao nhiêu tiền', 'giá bán', 'giá bn'];

                // 🟢 Nếu hỏi số lượng
                foreach ($quantityKeywords as $kw) {
                    if (stripos($message, $kw) !== false) {
                        return response()->json([
                            'reply' => "
                                <div>
                                    <img src='{$img}' alt='{$p->name}' style='max-width:120px; border-radius:6px; margin-bottom:5px;'><br>
                                    📦 Sản phẩm <b>{$p->name}</b> hiện còn <b>{$p->quantity}</b> cái trong kho.
                                </div>
                            "
                        ]);
                    }
                }

                // 🟢 Nếu hỏi giá
                foreach ($priceKeywords as $kw) {
                    if (stripos($message, $kw) !== false) {
                        return response()->json([
                            'reply' => "
                                <div>
                                    <img src='{$img}' alt='{$p->name}' style='max-width:120px; border-radius:6px; margin-bottom:5px;'><br>
                                    💰 Sản phẩm <b>{$p->name}</b> có giá <b>{$price}đ</b>.
                                </div>
                            "
                        ]);
                    }
                }

                // 🟢 Trả lời mặc định (tên + giá + ảnh)
                return response()->json([
                    'reply' => "
                        <div>
                            <img src='{$img}' alt='{$p->name}' style='max-width:120px; border-radius:6px; margin-bottom:5px;'><br>
                            ✅ Tôi tìm thấy sản phẩm gần nhất:<br>
                            <b>{$p->name}</b> - {$price}đ
                        </div>
                    "
                ]);
            }
        }

        return response()->json(['reply' => '❌ Không tìm thấy sản phẩm phù hợp.']);
    }

    // ✅ Hàm gọi OpenAI để lấy embedding
    private function getEmbedding($text)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            'Content-Type'  => 'application/json',
        ])->post("https://api.openai.com/v1/embeddings", [
            "model" => "text-embedding-3-small",
            "input" => $text,
        ]);

        $json = $response->json();
        return $json['data'][0]['embedding'] ?? null;
    }

    // ✅ Hàm tính cosine similarity
    private function cosineSimilarity(array $vecA, array $vecB)
    {
        $dotProduct = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        $count = min(count($vecA), count($vecB));
        for ($i = 0; $i < $count; $i++) {
            $dotProduct += $vecA[$i] * $vecB[$i];
            $normA += $vecA[$i] ** 2;
            $normB += $vecB[$i] ** 2;
        }

        if ($normA == 0 || $normB == 0) {
            return 0.0;
        }

        return $dotProduct / (sqrt($normA) * sqrt($normB));
    }
}

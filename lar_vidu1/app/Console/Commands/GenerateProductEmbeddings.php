<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Product;
use App\Models\ProductEmbedding;

class GenerateProductEmbeddings extends Command
{
    protected $signature = 'embeddings:generate';
    protected $description = 'Generate vector embeddings for all products';

    public function handle()
    {
        $products = Product::all();

        foreach ($products as $product) {
            $text = $product->name . " " . $product->description;

            // Gọi OpenAI API để tạo embedding
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
                'Content-Type'  => 'application/json',
            ])->post("https://api.openai.com/v1/embeddings", [
                "model" => "text-embedding-3-small", // hoặc text-embedding-3-large nếu muốn vector dài hơn
                "input" => $text,
            ]);

            $json = $response->json();

            // ✅ Kiểm tra response OpenAI
            if (!isset($json['data'][0]['embedding'])) {
                $this->error("❌ Lỗi khi tạo embedding cho {$product->name}: " . json_encode($json));
                continue;
            }

            $vector = $json['data'][0]['embedding'];

            // Lưu vào DB (embedding kiểu JSON)
            ProductEmbedding::updateOrCreate(
                ['product_id' => $product->id],
                ['embedding'  => $vector]
            );

            $this->info("✅ Indexed product: {$product->name}");
        }

        $this->info("🎉 Hoàn tất tạo embeddings!");
    }
}

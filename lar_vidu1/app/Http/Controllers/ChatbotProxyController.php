<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotProxyController extends Controller
{
    public function send(Request $request)
    {
        $message = $request->input('message');

        // Gọi sang FastAPI chatbot (Python)
        $response = Http::post("http://127.0.0.1:5000/chatbot", [
            "message" => $message
        ]);

        if ($response->failed()) {
            return response()->json([
                "reply" => "❌ Lỗi gọi chatbot."
            ], 500);
        }

        return $response->json(); // trả thẳng JSON từ Python về frontend
    }
}

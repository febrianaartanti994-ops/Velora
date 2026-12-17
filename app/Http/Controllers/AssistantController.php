<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AssistantController extends Controller
{
    public function sendMessage(Request $request)
    {
        $userId = $request->session()->get('user_id');
        if (! $userId) {
            return response()->json([
                'status' => 'error',
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        $validated = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        try {
            $response = Http::timeout(20)->post(config('services.n8n.chat_webhook_url'), [
                'user_id' => $userId,
                'message' => $validated['message'],
            ]);
            if ($response->successful()) {
                return response()->json([
                    'status' => 'success',
                    'reply' => $response->json('reply') ?? 'VELORA AI belum dapat menjawab pertanyaan Anda saat ini.',
                ]);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'Server AI bermasalah (HTTP '.$response->status().').',
            ], 502);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal terhubung ke VELORA AI.',
            ], 500);
        }
    }
}

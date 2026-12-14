<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class AiAssistantController extends Controller
{
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $webhookUrl = env('N8N_CHAT_WEBHOOK_URL');

        try {
            $response = Http::timeout(60)->post($webhookUrl, [
                'user_id' => Auth::id() ?? 1,
                'message' => $request->input('message'),
            ]);

            if ($response->successful()) {
                $data = $response->json();

                return response()->json([
                    'status' => 'success',
                    'reply'  => $data['reply'] ?? 'Maaf, Velora AI belum bisa menjawab saat ini.',
                ]);
            }

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal terhubung ke server AI (HTTP ' . $response->status() . ').',
            ], 502);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi gangguan saat koneksi ke VELORA AI: ' . $e->getMessage(),
            ], 500);
        }
    }
}
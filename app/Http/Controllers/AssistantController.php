<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class AiAssistantController extends Controller
{
    public function index()
    {
        return view('VELORA');
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $webhookUrl = env('N8N_CHAT_WEBHOOK_URL');

        try {
            $response = Http::timeout(30)->post($webhookUrl, [
                'user_id' => Auth::id(),
                'message' => $request->input('message'),
            ]);

            if ($response->successful()) {
                $data = $response->json();

                return response()->json([
                    'status' => 'success',
                    'reply'  => $data['reply'] ?? 'Mohon maaf VELORA ai tidak dapat dijangkau',
                ]);
            }

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal terhubung ke server AI (HTTP ' . $response->status() . ').',
            ], 502);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi gangguan koneksi ke Velora AI: ' . $e->getMessage(),
            ], 500);
        }
    }
}
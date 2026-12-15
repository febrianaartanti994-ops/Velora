<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SupabaseService
{
    protected string $baseUrl;

    protected array $header;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.supabase.url'), '/').'/rest/v1';
        $key = config('services.supabase.key');
        $this->header = [
            'apikey' => $key,
            'Authorization' => 'Bearer '.$key,
            'Content-Type' => 'application/json',
            'Prefer' => 'return=representation',
        ];
    }

    public function get(string $table, array $query = []): array
    {
        $response = Http::withHeaders($this->header)->get("{$this->baseUrl}/{$table}", $query);

        return $response->successful() ? ($response->json() ?? []) : [];
    }

    public function insert(string $table, array $data): bool
    {
        $response = Http::withHeaders($this->header)->post("{$this->baseUrl}/{$table}", $data);

        return $response->successful();
    }
}

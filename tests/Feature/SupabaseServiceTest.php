<?php

namespace Tests\Feature;

use App\Services\SupabaseService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SupabaseServiceTest extends TestCase
{
    public function test_it_sends_supabase_rest_authentication_headers(): void
    {
        config([
            'services.supabase.url' => 'https://velora-test.supabase.co',
            'services.supabase.key' => 'test-key',
        ]);

        Http::fake([
            'https://velora-test.supabase.co/rest/v1/users*' => Http::response([], 200),
        ]);

        (new SupabaseService)->get('users');

        Http::assertSent(fn (Request $request): bool => $request->hasHeader('apikey', 'test-key')
            && $request->hasHeader('Authorization', 'Bearer test-key'));
    }
}

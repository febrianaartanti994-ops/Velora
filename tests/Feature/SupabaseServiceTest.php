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

    public function test_it_updates_a_supabase_row_using_the_given_filters(): void
    {
        config([
            'services.supabase.url' => 'https://velora-test.supabase.co',
            'services.supabase.key' => 'test-key',
        ]);

        Http::fake([
            'https://velora-test.supabase.co/rest/v1/activity_schedules*' => Http::response([], 204),
        ]);

        $updated = (new SupabaseService)->update('activity_schedules', [
            'id' => 'eq.12',
            'user_id' => 'eq.42',
        ], [
            'is_completed' => true,
        ]);

        $this->assertTrue($updated);
        Http::assertSent(fn (Request $request): bool => $request->method() === 'PATCH'
            && str_contains($request->url(), 'id=eq.12')
            && str_contains($request->url(), 'user_id=eq.42')
            && $request['is_completed'] === true);
    }
}

<?php

namespace Tests\Feature;

use App\Services\SupabaseService;
use Mockery\MockInterface;
use Tests\TestCase;

class ActivityControllerTest extends TestCase
{
    public function test_it_prepares_calendar_days_for_the_activity_view(): void
    {
        $schedule = [
            'id' => 12,
            'tanggal_jadwal' => '2026-10-10',
            'jenis_aktivitas' => 'panen tanaman',
            'is_completed' => false,
            'user_plants' => ['nama_tanaman' => 'Selada'],
            'compost_records' => null,
        ];

        $this->mock(SupabaseService::class, function (MockInterface $mock) use ($schedule): void {
            $mock->shouldReceive('get')
                ->twice()
                ->with('activity_schedules', \Mockery::type('array'))
                ->andReturn([$schedule], []);
        });

        $this->withSession(['user_id' => 7])
            ->get(route('activity', ['month' => '2026-10']))
            ->assertOk()
            ->assertSee('October 2026')
            ->assertSee('data-date="2026-10-10"', false)
            ->assertSee('data-activity="panen tanaman"', false)
            ->assertSee('2026-10-04', false);
    }
}

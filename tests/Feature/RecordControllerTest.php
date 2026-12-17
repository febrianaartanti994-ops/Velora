<?php

namespace Tests\Feature;

use App\Services\SupabaseService;
use Mockery\MockInterface;
use Tests\TestCase;

class RecordControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['app.key' => 'base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=']);
        $this->withoutVite();
    }

    public function test_it_reads_record_data_from_the_schema_tables(): void
    {
        $schedule = [
            'id' => 3,
            'jenis_aktivitas' => 'penyiraman',
            'tanggal_jadwal' => '2026-12-17',
            'tanggal_dilakukan' => null,
            'is_completed' => false,
            'catatan' => 'Pagi hari',
            'user_plants' => ['nama_tanaman' => 'Selada'],
            'compost_records' => null,
        ];

        $this->mock(SupabaseService::class, function (MockInterface $mock) use ($schedule): void {
            $mock->shouldReceive('get')
                ->once()
                ->with('activity_schedules', \Mockery::type('array'))
                ->andReturn([$schedule]);
            $mock->shouldReceive('get')
                ->once()
                ->with('user_plants', \Mockery::type('array'))
                ->andReturn([['id' => 5, 'nama_tanaman' => 'Selada', 'estimasi_panen' => null]]);
            $mock->shouldReceive('get')
                ->once()
                ->with('compost_records', \Mockery::type('array'))
                ->andReturn([['id' => 8, 'nama_batch' => 'Kompos A', 'estimasi_panen' => null]]);
        });

        $this->withSession(['user_id' => 7])
            ->get(route('records'))
            ->assertOk()
            ->assertSee('Selada')
            ->assertSee('Pagi hari')
            ->assertSee('Kompos A')
            ->assertDontSee('garden_records');
    }

    public function test_it_stores_activities_using_activity_schedule_columns(): void
    {
        $this->mock(SupabaseService::class, function (MockInterface $mock): void {
            $mock->shouldReceive('insert')
                ->once()
                ->with('activity_schedules', \Mockery::on(function (array $data): bool {
                    return $data['user_id'] === 7
                        && $data['jenis_aktivitas'] === 'pemupukan'
                        && $data['tanggal_jadwal'] === '2026-12-17'
                        && $data['is_completed'] === false
                        && $data['sumber'] === 'petani'
                        && $data['catatan'] === 'Pupuk organik';
                }))
                ->andReturn(true);
        });

        $this->withSession(['user_id' => 7])
            ->post(route('records.store'), [
                'jenis_aktivitas' => 'pemupukan',
                'tanggal_jadwal' => '2026-12-17',
                'catatan' => 'Pupuk organik',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');
    }
}

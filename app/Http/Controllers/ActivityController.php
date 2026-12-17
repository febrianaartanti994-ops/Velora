<?php

namespace App\Http\Controllers;

use App\Services\SupabaseService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ActivityController extends Controller
{
    private const SCHEDULE_SELECT = '*,user_plants(nama_tanaman),compost_records(nama_batch)';

    public function __construct(protected SupabaseService $supabase) {}

    public function index(Request $request)
    {
        $userId = session('user_id');
        $currentDate = $this->resolveCurrentDate($request);
        $monthlySchedules = $this->getMonthlySchedules($userId, $currentDate);
        $calendarDays = $this->getCalendarDays($currentDate, $monthlySchedules);
        $upcomingSchedules = $this->getUpcomingSchedules($userId);
        $upcomingScheduleSlots = array_pad($upcomingSchedules->all(), 5, null);
        $calendarTitle = $currentDate->translatedFormat('F Y');
        $previousMonth = $currentDate->copy()->subMonth()->format('Y-m');
        $nextMonth = $currentDate->copy()->addMonth()->format('Y-m');

        return view('activity', compact(
            'calendarTitle',
            'calendarDays',
            'nextMonth',
            'previousMonth',
            'upcomingScheduleSlots'
        ));
    }

    private function resolveCurrentDate(Request $request): Carbon
    {
        return $request->filled('month')
            ? Carbon::parse($request->input('month').'-01')
            : now();
    }

    private function getMonthlySchedules(string|int $userId, Carbon $currentDate): Collection
    {
        $startDate = $currentDate->copy()->startOfMonth()->toDateString();
        $endDate = $currentDate->copy()->endOfMonth()->toDateString();

        return $this->getSchedules([
            'user_id' => 'eq.'.$userId,
            'and' => "(tanggal_jadwal.gte.{$startDate},tanggal_jadwal.lte.{$endDate})",
            'order' => 'tanggal_jadwal.asc',
        ])->groupBy('tanggal_jadwal');
    }

    private function getCalendarDays(Carbon $currentDate, Collection $monthlySchedules): Collection
    {
        $startGrid = $currentDate->copy()->startOfMonth()->startOfWeek(Carbon::SUNDAY);
        $endGrid = $currentDate->copy()->endOfMonth()->endOfWeek(Carbon::SATURDAY);
        $calendarDays = collect();

        for ($date = $startGrid->copy(); $date->lte($endGrid); $date->addDay()) {
            $dateKey = $date->toDateString();
            $schedule = $monthlySchedules->get($dateKey, collect())->first();
            $isCurrentMonth = $date->month === $currentDate->month
                && $date->year === $currentDate->year;

            $calendarDays->push([
                'date_key' => $dateKey,
                'day_number' => $date->day,
                'is_current_month' => $isCurrentMonth,
                'schedule' => $schedule,
                'badge_class' => $schedule
                    ? 'text-white font-semibold'
                    : ($isCurrentMonth ? 'text-white' : 'text-white/40'),
            ]);
        }

        return $calendarDays;
    }

    private function getUpcomingSchedules(string|int $userId): Collection
    {
        return $this->getSchedules([
            'user_id' => 'eq.'.$userId,
            'is_completed' => 'eq.false',
            'tanggal_jadwal' => 'gte.'.now()->toDateString(),
            'order' => 'tanggal_jadwal.asc',
            'limit' => 5,
        ])->map(function (object $schedule): object {
            $schedule->display_date = Carbon::parse($schedule->tanggal_jadwal)->translatedFormat('d M');
            $schedule->display_activity = ucwords($schedule->jenis_aktivitas);

            return $schedule;
        });
    }

    private function getSchedules(array $filters): Collection
    {
        $rows = $this->supabase->get('activity_schedules', [
            'select' => self::SCHEDULE_SELECT,
            ...$filters,
        ]);

        if (!is_array($rows) || !array_is_list($rows)) {
            return collect();
        }

        return collect($rows)
            ->filter(fn ($row): bool => is_array($row))
            ->map(fn (array $row): object => $this->mapSchedule($row));
    }

    private function mapSchedule(array $row): object
    {
        $row['nama_tanaman'] = $row['user_plants']['nama_tanaman'] ?? null;
        $row['nama_batch'] = $row['compost_records']['nama_batch'] ?? null;

        return (object) $row;
    }

    public function store(Request $request)
    {
        $userId = session('user_id');

        $validated = $request->validate([
            'jenis_aktivitas' => 'required|in:penyiraman,pemupukan,panen tanaman,panen kompos',
            'tanggal_jadwal'  => 'required|date',
            'user_plant_id'   => 'nullable|integer',
            'compost_id'      => 'nullable|integer',
            'catatan'         => 'nullable|string',
        ]);

        $this->supabase->insert('activity_schedules', [
            'user_id'         => $userId,
            'user_plant_id'   => $validated['user_plant_id'] ?? null,
            'compost_id'      => $validated['compost_id'] ?? null,
            'jenis_aktivitas' => $validated['jenis_aktivitas'],
            'tanggal_jadwal'  => $validated['tanggal_jadwal'],
            'is_completed'    => false,
            'sumber'          => 'petani',
            'catatan'         => $validated['catatan'] ?? null,
            'created_at'      => now()->toDateTimeString(),
            'updated_at'      => now()->toDateTimeString(),
        ]);

        return back()->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function complete(int $id)
    {
        $userId = session('user_id');

        $schedule = $this->supabase->get('activity_schedules', [
            'select'  => '*',
            'id'      => 'eq.' . $id,
            'user_id' => 'eq.' . $userId,
            'limit'   => 1,
        ])[0] ?? null;

        abort_if(!$schedule, 404);

        $this->supabase->update('activity_schedules', [
            'id' => 'eq.'.$id,
            'user_id' => 'eq.'.$userId,
        ], [
            'is_completed'      => true,
            'tanggal_dilakukan' => now()->toDateString(),
            'updated_at'        => now()->toDateTimeString(),
        ]);

        $this->updateHarvestedTarget($schedule);

        return back()->with('success', 'Aktivitas ditandai selesai.');
    }


    private function updateHarvestedTarget(array $schedule): void
    {
        $target = match ($schedule['jenis_aktivitas']) {
            'panen tanaman' => [
                'table' => 'user_plants',
                'id' => $schedule['user_plant_id'] ?? null,
                'status' => 'panen',
            ],
            'panen kompos' => [
                'table' => 'compost_records',
                'id' => $schedule['compost_id'] ?? null,
                'status' => 'selesai',
            ],
            default => null,
        };

        if (!$target || empty($target['id'])) {
            return;
        }

        $this->supabase->update($target['table'], [
            'id' => 'eq.'.$target['id'],
        ], [
            'status' => $target['status'],
            'tanggal_panen_aktual' => now()->toDateString(),
            'updated_at' => now()->toDateTimeString(),
        ]);
    }

}
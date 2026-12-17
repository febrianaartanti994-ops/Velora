<?php

namespace App\Http\Controllers;

use Illuminate\Pagination\LengthAwarePaginator;
use App\Services\SupabaseService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RecordController extends Controller
{
    public function __construct(protected SupabaseService $supabase) {}

    public function index(Request $request)
    {
        $userId = session('user_id');
        $rawSchedules = $this->supabase->get('activity_schedules', [
            'select' => '*,user_plants(nama_tanaman),compost_records(nama_batch)',
            'user_id' => 'eq.'.$userId,
            'order' => 'tanggal_jadwal.desc',
        ]);
        $plants = $this->supabase->get('user_plants', [
            'select' => 'id,nama_tanaman,estimasi_panen',
            'user_id' => 'eq.'.$userId,
            'order' => 'nama_tanaman.asc',
        ]);
        $composts = $this->supabase->get('compost_records', [
            'select' => 'id,nama_batch,estimasi_panen',
            'user_id' => 'eq.'.$userId,
            'order' => 'tanggal_mulai.desc',
        ]);

        $allRecords = collect($rawSchedules)
            ->filter(fn ($row): bool => is_array($row))
            ->map(function (array $row): object {
                $isCompostActivity = ($row['jenis_aktivitas'] ?? null) === 'panen kompos';
                $relation = $isCompostActivity ? 'compost_records' : 'user_plants';
                $name = $isCompostActivity ? 'nama_batch' : 'nama_tanaman';
                $row['nama_target'] = $row[$relation][$name] ?? ($isCompostActivity ? 'Batch kompos' : 'Tanaman');

                return (object) $row;
            });
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $records = new LengthAwarePaginator(
            $allRecords->forPage($currentPage, $perPage)->values(),
            $allRecords->count(),
            $perPage,
            $currentPage,
            [
                'path'  => $request->url(),
                'query' => $request->query(),
            ]
        );

        $harvestDates = collect($plants)
            ->merge($composts)
            ->pluck('estimasi_panen')
            ->filter(fn ($date): bool => $date && $date >= now()->toDateString())
            ->sort()
            ->values();

        $stats = [
            'tanaman' => count($plants),
            'kompos' => count($composts),
            'estimasi_panen' => $harvestDates->isNotEmpty()
                ? Carbon::parse($harvestDates->first())->translatedFormat('d M Y')
                : '-',
        ];

        return view('records', compact('records', 'stats', 'plants', 'composts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_aktivitas' => 'required|in:penyiraman,pemupukan,panen tanaman,panen kompos',
            'tanggal_jadwal' => 'required|date',
            'user_plant_id' => 'nullable|integer',
            'compost_id' => 'nullable|integer',
            'catatan' => 'nullable|string|max:500',
        ]);

        $userId = session('user_id');

        foreach ([
            'user_plant_id' => 'user_plants',
            'compost_id' => 'compost_records',
        ] as $field => $table) {
            if (empty($validated[$field])) {
                continue;
            }

            $target = $this->supabase->get($table, [
                'select' => 'id',
                'id' => 'eq.'.$validated[$field],
                'user_id' => 'eq.'.$userId,
                'limit' => 1,
            ])[0] ?? null;

            if (!$target) {
                return back()
                    ->withErrors([$field => 'Pilihan tidak ditemukan untuk akun Anda.'])
                    ->withInput();
            }
        }

        $inserted = $this->supabase->insert('activity_schedules', [
            'user_id' => $userId,
            'user_plant_id' => $validated['user_plant_id'] ?? null,
            'compost_id' => $validated['compost_id'] ?? null,
            'jenis_aktivitas' => $validated['jenis_aktivitas'],
            'tanggal_jadwal' => $validated['tanggal_jadwal'],
            'is_completed' => false,
            'sumber' => 'petani',
            'catatan' => $validated['catatan'] ?? null,
            'created_at' => now()->toDateTimeString(),
            'updated_at' => now()->toDateTimeString(),
        ]);

        if (!$inserted) {
            return back()
                ->withErrors(['record' => 'Catatan kegiatan gagal disimpan. Silakan coba lagi.'])
                ->withInput();
        }

        return back()->with('success', 'Catatan kegiatan kebun berhasil disimpan!');
    }
}
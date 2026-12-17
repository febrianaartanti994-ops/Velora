<?php

namespace App\Http\Controllers;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Services\SupabaseService;
use Illuminate\Http\Request;

class RecordController extends Controller
{
    public function __construct(protected SupabaseService $supabase) {}

    public function index(Request $request)
    {
        $raw = $this->supabase->get('garden_records', [
            'select'  => '*',
            'user_id' => 'eq.' . session('user_id'),
            'order'   => 'tanggal_kegiatan.desc',
        ]);

        $allRecords=collect($raw)->map(fn($item)=>(object)$item);
        $perPage=10;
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

        $stats = [
            'tanaman'        => $records->pluck('tanaman')->unique()->count(),
            'kompos'         => $records->filter(fn ($r) => str_contains(strtolower($r->jenis_kegiatan ?? ''), 'kompos'))->count() * 10,
            'estimasi_panen' => '14',
        ];


        return view('records', compact('records', 'stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_kegiatan'   => 'required|string|max:100',
            'tanaman'          => 'required|string|max:100',
            'tanggal_kegiatan' => 'required|date',
            'catatan_tambahan' => 'nullable|string|max:500',
        ]);

        $this->supabase->insert('garden_records', [
            'user_id' => session('user_id'),
            ...$validated,
        ]);

        return back()->with('success', 'Catatan kegiatan kebun berhasil disimpan!');
    }
}
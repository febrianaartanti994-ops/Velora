<?php

namespace App\Http\Controllers;

use App\Services\SupabaseService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function __construct(protected SupabaseService $supabase) {}

    public function index()
    {
        $userId = session('user_id');

        $rawSensors = $this->supabase->get('sensor_readings', [
            'select'  => 'air_temp,air_humidity,soil_moisture,created_at',
            'user_id' => 'eq.' . $userId,
            'order'   => 'id.desc',
            'limit'   => 10,
        ]) ?? [];

        $latestSensor = !empty($rawSensors) ? (object) $rawSensors[0] : null;

        $history = collect($rawSensors)->reverse()->values();
        $chartData = [
            'labels'   => $history->map(fn($row) => Carbon::parse($row['created_at'])->format('H:i'))->toArray(),
            'temp'     => $history->map(fn($row) => (float) $row['air_temp'])->toArray(),
            'humidity' => $history->map(fn($row) => (float) $row['air_humidity'])->toArray(),
            'soil'     => $history->map(fn($row) => (float) $row['soil_moisture'])->toArray(),
        ];

        $rawAi = $this->supabase->get('ai_analysis', [
            'select'  => 'status,analisis,rekomendasi,peringatan,created_at',
            'user_id' => 'eq.' . $userId,
            'order'   => 'id.desc',
            'limit'   => 1,
        ])[0] ?? null;

        $aiBanner = $this->formatAiBanner($rawAi);

        $weather = $this->getLocalWeather($latestSensor?->air_temp);

        return view('dashboard', compact('latestSensor', 'chartData', 'aiBanner', 'weather'));
    }

    private function formatAiBanner(?array $rawAi): object
    {
        $status = $rawAi['status'] ?? 'Baik';

        $headlineMap = [
            'Baik'    => 'Kebun dalam Kondisi Baik',
            'Waspada' => 'Kebun dalam Status Waspada',
            'Bahaya'  => 'Kebun dalam Kondisi Bahaya',
        ];

        $subtext = $status === 'Baik'
            ? ($rawAi['analisis'] ?? null)
            : ($rawAi['peringatan'] ?? $rawAi['rekomendasi'] ?? $rawAi['analisis'] ?? null);

        return (object) [
            'status'   => $status,
            'headline' => $headlineMap[$status] ?? 'Kebun dalam Kondisi ' . $status,
            'subtext'  => $subtext,
        ];
    }

    private function getLocalWeather($fallbackTemp = null): object
    {
        $weather = Cache::remember('weather_surabaya_v2', now()->addMinutes(30), function () use ($fallbackTemp) {
            try {
                $res = Http::timeout(3)->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude'        => -7.2575,
                    'longitude'       => 112.7521,
                    'current_weather' => true,
                ]);

                if ($res->successful() && isset($res['current_weather'])) {
                    $code = $res['current_weather']['weathercode'] ?? 0;
                    $desc = match (true) {
                        $code === 0                => 'Cerah',
                        in_array($code, [1, 2, 3]) => 'Cuaca Berawan',
                        in_array($code, [45, 48])  => 'Berkabut',
                        $code >= 51 && $code <= 67 => 'Hujan Ringan',
                        $code >= 80                => 'Hujan Lebat',
                        default                    => 'Cerah Berawan',
                    };

                    return [
                        'temp' => round($res['current_weather']['temperature']),
                        'desc' => $desc,
                    ];
                }
            } catch (\Throwable $e) {
            }

            return [
                'temp' => $fallbackTemp !== null ? round($fallbackTemp) : '--',
                'desc' => 'Data Sensor Lokal',
            ];
        });

        return (object) $weather;
    }
}
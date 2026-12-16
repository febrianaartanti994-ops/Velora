<?php

namespace App\Http\Controllers;

use App\Services\SupabaseService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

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

        $user = $this->supabase->get('users', [
            'select' => 'lokasi',
            'id'     => 'eq.' . $userId,
            'limit'  => 1,
        ])[0] ?? null;

        $lokasiUser = !empty($user['lokasi']) ? $user['lokasi'] : 'Surabaya';


        $rawAi = $this->supabase->get('ai_analysis', [
            'select'  => 'status,analisis,rekomendasi,peringatan,created_at',
            'user_id' => 'eq.' . $userId,
            'order'   => 'id.desc',
            'limit'   => 1,
        ])[0] ?? null;

        $latestAi = $rawAi ? (object) $rawAi : null;


        $weather = $this->getLocalWeather($latestSensor?->air_temp);

        return view('dashboard', compact('latestSensor', 'chartData', 'latestAi', 'weather'));
    }

    private function getLocalWeather($fallbackTemp = null): object
{
    return Cache::remember('weather_surabaya', now()->addMinutes(30), function () use ($fallbackTemp) {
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

                return (object) [
                    'temp' => round($res['current_weather']['temperature']),
                    'desc' => $desc,
                ];
            }
        } catch (\Throwable $e) {
        }

        return (object) [
            'temp' => $fallbackTemp !== null ? round($fallbackTemp) : '--',
            'desc' => 'Data Sensor Lokal',
        ];
    });
}

}
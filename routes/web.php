
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\AuthController;

Route::get('/register', function () {
    return view('register_page');
});

Route::get('/masuk', function () {
    return view('login_page');
})->name('login');

Route::view('/', 'dashboard')->name('dashboard');
Route::view('/activity', 'activity')->name('activity');
Route::view('/records', 'records')->name('records');
Route::view('/assistant', 'assistant')->name('assistant');

Route::get('/supabase', function () {
    $response = Http::withHeaders([
        'apikey' => config('services.supabase.key'),
        'Authorization' => 'Bearer ' . config('services.supabase.key'),
    ])->get(config('services.supabase.url') . '/rest/v1/users', [
        'select' => '*',
    ]);

    return [
        'status' => $response->status(),
        'data' => $response->json(),
    ];
});

Route::get('/user', function () {
    if (!session('user_id')) {
        return redirect()->route('login');
    }

    $headers = [
        'apikey' => config('services.supabase.key'),
        'Authorization' => 'Bearer ' . config('services.supabase.key'),
    ];

    $base = config('services.supabase.url') . '/rest/v1';

    $user = (object) (Http::withHeaders($headers)->get($base . '/users', [
        'select' => '*',
        'id' => 'eq.' . session('user_id'),
        'limit' => 1,
    ])->json()[0] ?? []);

    $plant = Http::withHeaders($headers)->get($base . '/user_plants', [
        'select' => 'nama_tanaman',
        'user_id' => 'eq.' . session('user_id'),
        'limit' => 1,
    ])->json()[0]['nama_tanaman'] ?? '';

    return view('user_flex', [
        'user' => $user,
        'plant' => $plant
    ]);
})->name('user_flex');
// auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/masuk', [AuthController::class, 'login']);

Route::put('/user/update', [AuthController::class, 'update'])
    ->name('user.update');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

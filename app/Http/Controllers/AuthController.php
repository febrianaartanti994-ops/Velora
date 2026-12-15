<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    private function supabase()
    {
        return Http::withHeaders([
            'apikey'        => config('services.supabase.key'),
            'Authorization' => 'Bearer ' . config('services.supabase.key'),
        ])->baseUrl(config('services.supabase.url') . '/rest/v1');
    }

    public function register(Request $request)
    {

    $data = $request->validate([
        'name'     => 'required|string|max:255',
        'username' => 'required|string|max:255',
        'email'    => 'required|email',
        'password' => 'required|min:8',
        'lokasi'   => 'nullable|string|max:255',
        'tanaman'  => 'nullable|string|max:255',

    ]);

    $data['password'] = Hash::make($data['password']);
    $data['created_at'] = now()->toDateTimeString();
    $data['status'] = 'active';

    $userData = collect($data)->only(['name', 'username', 'email', 'password', 'lokasi', 'created_at', 'status'])->all();

    $response = $this->supabase()
        ->withHeaders(['Prefer' => 'return=representation'])
        ->post('/users', $userData);

    if ($response->failed()) {
        dd($response->status(), $response->json());
    }

    $user = $response->json()[0];

    if (! empty($data['tanaman'])) {
        $this->supabase()->post('/user_plants', [
            'user_id'       => $user['id'],
            'nama_tanaman'  => $data['tanaman'],
            'tanggal_tanam' => now()->toDateString(),
        ]);
    }

    session(['user_id' => $user['id']]);

    return redirect()->route('dashboard')->with('success', 'Berhasil mendaftar, selamat datang!');
    }
    

    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $request->login;
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $response = $this->supabase()->get('/users', [
            'select' => '*',
            $field   => 'eq.' . $login,
            'limit'  => 1,
        ]);

        $user = $response->json()[0] ?? null;

        if (! $user || ! Hash::check($request->password, $user['password'])) {
            return back()->withErrors(['login' => 'Username/email atau kata sandi salah.'])->onlyInput('login');
        }

        $request->session()->regenerate();
        session(['user_id' => $user['id']]);

        return redirect()->route('dashboard')->with('success', 'Berhasil masuk, selamat datang kembali!');
    }

    public function update(Request $request)
    {
    $userId = session('user_id');

    if (!$userId) {
        return redirect()->route('login');
    }

    $data = $request->validate([
        'name'     => 'required|string|max:255',
        'username' => 'required|string|max:255',
        'email'    => 'required|email',
        'lokasi'   => 'nullable|string|max:255',
        'tanaman'  => 'nullable|string|max:255',
    ]);


    $userData = collect($data)
        ->only(['name', 'username', 'email', 'lokasi'])
        ->all();

    $response = $this->supabase()
        ->patch('/users?id=eq.' . $userId, $userData);

    if ($response->failed()) {
        return back()->withErrors([
            'update' => 'Gagal memperbarui profil.'
        ]);
    }


    $plantResponse = $this->supabase()->get('/user_plants', [
        'select'  => '*',
        'user_id' => 'eq.' . $userId,
        'limit'   => 1,
    ]);

    $plant = $plantResponse->json()[0] ?? null;

    if (!empty($data['tanaman'])) {
        if ($plant) {
        
            $this->supabase()->patch(
                '/user_plants?user_id=eq.' . $userId,
                ['nama_tanaman' => $data['tanaman']]
            );
        } else {
    
            $this->supabase()->post('/user_plants', [
                'user_id'       => $userId,
                'nama_tanaman'  => $data['tanaman'],
                'tanggal_tanam' => now()->toDateString(),
            ]);
        }
    }

    return back()->with('success', 'Profil berhasil diperbarui!');
   }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
    
}

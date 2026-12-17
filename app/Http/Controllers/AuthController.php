<?php

namespace App\Http\Controllers;
use App\Services\SupabaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller{
    public function __construct(protected SupabaseService $supabase) {}

    public function showRegister(){
        return view('register_page');
    }

    public function showLogin(){
        return view('login_page');
    }

    public function register(Request $request){
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'email'    => 'required|email',
            'password' => 'required|min:8',
            'lokasi'   => 'nullable|string|max:255',
            'tanaman'  => 'nullable|string|max:255',
        ]);

        $userData = [
            'name'       => $data['name'],
            'username'   => $data['username'],
            'email'      => $data['email'],
            'password'   => Hash::make($data['password']),
            'lokasi'     => $data['lokasi'] ?? null,
            'created_at' => now()->toDateTimeString(),
            'status'     => 'active',
            'role'       => 'user',
        ];

        $inserted = $this->supabase->insert('users', $userData);

        if (!$inserted) {
            return back()->withErrors(['register' => 'Gagal mendaftarkan akun.'])->withInput();
        }

        $user = $this->supabase->get('users', [
            'select' => 'id',
            'email'  => 'eq.' . $data['email'],
            'limit'  => 1,
        ])[0] ?? null;

        if ($user && !empty($data['tanaman'])) {
            $this->supabase->insert('user_plants', [
                'user_id'       => $user['id'],
                'nama_tanaman'  => $data['tanaman'],
                'tanggal_tanam' => now()->toDateString(),
            ]);
        }

        session([
            'user_id' => $user['id'],
            'role'    => 'user',
        ]);

        return redirect()->route('dashboard')->with('success', 'Berhasil mendaftar, selamat datang!');
    }

    public function login(Request $request){
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $request->login;
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $user = $this->supabase->get('users', [
            'select' => '*',
            $field   => 'eq.' . $login,
            'limit'  => 1,
        ])[0] ?? null;

        if (!$user || !Hash::check($request->password, $user['password'])) {
            return back()->withErrors(['login' => 'Username/email atau kata sandi salah.'])->onlyInput('login');
        }

        $request->session()->regenerate();

        $role = $user['role'] ?? 'user';
        session([
            'user_id' => $user['id'],
            'role'    => $role,
        ]);

        if($role === 'admin'){
            return redirect()->route('adminPage')->with('success', 'Selamat datang, Admin!');
        }

        return redirect()->route('dashboard')->with('success', 'Berhasil masuk, selamat datang kembali!');
    }

    public function profile(){
        $userId = session('user_id');

        $user = (object) ($this->supabase->get('users', [
            'select' => '*',
            'id'     => 'eq.' . $userId,
            'limit'  => 1,
        ])[0] ?? []);

        $plant = $this->supabase->get('user_plants', [
            'select'  => 'nama_tanaman',
            'user_id' => 'eq.' . $userId,
            'limit'   => 1,
        ])[0]['nama_tanaman'] ?? '';

        return view('user_flex', compact('user', 'plant'));
    }

    public function update(Request $request){
        $userId = session('user_id');

        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'email'    => 'required|email',
            'lokasi'   => 'nullable|string|max:255',
            'tanaman'  => 'nullable|string|max:255',
        ]);

        $updated = call_user_func([$this->supabase, 'update'], 'users', ['id' => 'eq.' . $userId], [
            'name'     => $data['name'],
            'username' => $data['username'],
            'email'    => $data['email'],
            'lokasi'   => $data['lokasi'] ?? null,
        ]);

        if (!$updated) {
            return back()->withErrors(['update' => 'Gagal memperbarui profil.']);
        }

        if (!empty($data['tanaman'])) {
            $plant = $this->supabase->get('user_plants', [
                'select'  => 'id',
                'user_id' => 'eq.' . $userId,
                'limit'   => 1,
            ])[0] ?? null;

            if ($plant) {
                call_user_func([$this->supabase, 'update'], 'user_plants', ['user_id' => 'eq.' . $userId], [
                    'nama_tanaman' => $data['tanaman'],
                ]);
            } else {
                $this->supabase->insert('user_plants', [
                    'user_id'       => $userId,
                    'nama_tanaman'  => $data['tanaman'],
                    'tanggal_tanam' => now()->toDateString(),
                ]);
            }
        }

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function logout(Request $request){
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
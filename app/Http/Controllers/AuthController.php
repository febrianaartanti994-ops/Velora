<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(){
        return view('login_page');
    }

   public function register(Request $request)
   {
    $data = $request->validate([
        'name'     => 'required|string|max:255',
        'username' => 'required|string|max:255|unique:users,username',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|min:8',
        'lokasi'   => 'required|string|max:255',
        'tanaman'  => 'required|string|max:255',
    ]);

    $data['status'] = true;

    $user = \App\Models\User::create([
        'name'     => $data['name'],
        'username' => $data['username'],
        'email'    => $data['email'],
        'password' => $data['password'], 
        'lokasi'   => $data['lokasi'],
        'status'   => true,
    ]);

     $user->userPlants()->create([
        'nama_tanaman' => $data['tanaman'], 
        'lokasi_lahan' =>$data['lokasi'],
        'tanggal_tanam' => now()->toDateString(),
        'status'        => 'hidup',
    ]);

    Auth::login($user);
    $request->session()->regenerate();

    return redirect()->route('assistant');
    }

    public function login(Request $request){
        $request->validate([
            'username_email'=>'required|string',
            'password'=>'required|string',
        ]);

        $loginInput = $request->input('username_email');
        $fieldType  = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $fieldType => $loginInput,
            'password' => $request->input('password'),
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'username_email' => 'Username/email atau kata sandi salah.',
        ])->onlyInput('username_email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

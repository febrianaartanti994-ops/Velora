<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AdminController extends Controller {
    public function index(Request $request){
        if(session('role') !== 'admin'){
            return redirect()->route('dashboard')->withErrors(['access' => 'Akses khusus admin.']);
        }

        $totalUser = User::count();
        
        $userAktif = User::where('status', true)->count();
        $userTdkAktif = User::where('status', false)->count();

        $users = User::when($request->search, function($query, $search){
            $query->where('username', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        })
        ->orderBy('id', 'asc')
        ->get();

        return view('adminPage', compact(
            'totalUser',
            'userAktif',
            'userTdkAktif',
            'users'
        ));

    }
}
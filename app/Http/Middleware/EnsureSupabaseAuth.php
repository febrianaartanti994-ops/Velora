<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureSupabaseAuth
{
    public function handle(Request $request, Closure $next){
        if (!session('user_id')) {
            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => 'Sesi habis, silakan login ulang.'], 401)
                : redirect()->route('login');
        }
        return $next($request);
    }
}
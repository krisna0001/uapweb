<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class JwtMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($token = $request->cookie('jwt_token')) {
            try {
                JWTAuth::setToken($token);
                
                if (!$user = JWTAuth::parseToken()->authenticate()) {
                    return redirect()->route('login')->with('error', 'Token tidak valid atau User tidak ditemukan.');
                }

                auth()->login($user);

            } catch (JWTException $e) {
                return redirect()->route('login')->with('error', 'Sesi login telah berakhir. Silakan login ulang.');
            }
        } else {
            return redirect()->route('login')->with('error', 'Akses Ditolak. Anda wajib login menggunakan akun JWT.');
        }

        return $next($request);
    }
}
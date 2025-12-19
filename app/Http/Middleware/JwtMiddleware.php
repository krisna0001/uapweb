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
                    return redirect()->route('login')->with('error', 'Token tidak valid/User tidak ditemukan.');
                }


            } catch (JWTException $e) {
                return redirect()->route('login')->with('error', 'Sesi kadaluarsa, silakan login kembali.');
            }
        } else {
            return redirect()->route('login')->with('error', 'Akses ditolak. Wajib Login.');
        }

        return $next($request);
    }
}
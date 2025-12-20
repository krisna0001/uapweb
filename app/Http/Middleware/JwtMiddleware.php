<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Symfony\Component\HttpFoundation\Response;

class JwtMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->cookie('jwt_token');

        if (!$token) {
            return redirect('/login')->with('error', 'Token tidak ditemukan/Sesi habis. Login ulang.');
        }

        try {
            JWTAuth::setToken($token);

            if (!JWTAuth::authenticate()) {
                return redirect('/login')->with('error', 'User tidak ditemukan.');
            }
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Sesi login telah berakhir.');
        }

        return $next($request);
    }
}
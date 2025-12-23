<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;

class JwtMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->cookie('jwt_token');

        if (!$token) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        try {
            JWTAuth::setToken($token);
            $user = JWTAuth::authenticate();

            if (!$user) {
                return redirect('/login')->with('error', 'User tidak valid.');
            }

            Auth::guard('web')->login($user); 

        } catch (\Exception $e) {
            return redirect('/login')
                ->withCookie(cookie()->forget('jwt_token'))
                ->with('error', 'Sesi habis. Login ulang.');
        }

        return $next($request);
    }
}
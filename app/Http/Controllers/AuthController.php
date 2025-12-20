<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Nama harus diisi!',
            'email.required' => 'Email harus diisi!',
            'email.email' => 'Format email tidak valid!',
            'email.unique' => 'Email ini sudah terdaftar! Gunakan email lain!',
            'password.required' => 'Password harus diisi!',
            'password.min' => 'Password minimal 6 karakter!',
            'password.confirmed' => 'Password tidak cocok! Cek lagi!',
        ]);

        if($validator->fails()){
            return back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')->with('success', '✅ Registrasi berhasil! Sekarang login dengan email Anda!');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = auth('api')->attempt($credentials)) {
            return back()->with('error', '❌ Email atau password salah! Coba lagi!')->withInput($request->only('email'));
        }

        $cookie = cookie('jwt_token', $token, 60);

        return redirect('/dashboard')
            ->withCookie($cookie)
            ->with('success', '🎉 Login Berhasil! (Menggunakan JWT)');
    }

    public function logout(Request $request)
    {
        try {
            auth('api')->logout();
        } catch (\Exception $e) {
        }

        $cookie = Cookie::forget('jwt_token');

        return redirect('/')
            ->withCookie($cookie)
            ->with('success', '👋 Berhasil logout! Terima kasih sudah menggunakan bankRut!');
    }
}
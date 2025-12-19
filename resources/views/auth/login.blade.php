<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔐 Masuk bankRut - NGUTANG DIMULAI!</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-950 via-indigo-950 to-gray-950 text-gray-300 font-sans">
    <div class="min-h-screen flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-md">
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-10 rounded-3xl shadow-2xl border-2 border-indigo-500">
                <div class="text-center mb-8">
                    <h1 class="text-5xl font-black text-indigo-400 mb-2">🔐 MASUK</h1>
                    <p class="text-xl text-indigo-300 font-bold">SUDAH SIAP UNTUK NGUTANG?</p>
                </div>
                
                @if ($errors->any())
                <div class="bg-red-600 bg-opacity-90 border-l-4 border-red-400 text-white p-4 rounded-lg mb-6 shadow-lg">
                    <p class="font-black text-lg mb-2">❌ LOGIN GAGAL!</p>
                    @foreach ($errors->all() as $error)
                        <p class="text-sm mb-1">• {{ $error }}</p>
                    @endforeach
                </div>
                @endif

                @if (session('error'))
                <div class="bg-red-600 bg-opacity-90 border-l-4 border-red-400 text-white p-4 rounded-lg mb-6 shadow-lg">
                    <p class="font-black text-lg">⚠️ ERROR!</p>
                    <p class="text-sm">{{ session('error') }}</p>
                </div>
                @endif

                <form method="POST" action="/login" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-indigo-300 font-black mb-2 text-lg">📧 EMAIL</label>
                        <input type="email" name="email" required class="w-full bg-gray-700 text-white px-4 py-3 rounded-lg border-2 border-gray-600 focus:outline-none focus:border-indigo-500 text-lg" placeholder="email@bankrut.com" value="{{ old('email') }}">
                        @error('email')<span class="text-red-400 text-sm">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label class="block text-indigo-300 font-black mb-2 text-lg">🔑 PASSWORD</label>
                        <div class="relative">
                            <input type="password" name="password" id="password" required class="w-full bg-gray-700 text-white px-4 py-3 rounded-lg border-2 border-gray-600 focus:outline-none focus:border-indigo-500 text-lg" placeholder="••••••••">
                            <button type="button" onclick="togglePassword()" class="absolute right-4 top-3.5 text-gray-400 hover:text-gray-200 text-2xl">
                                <span id="eyeIcon">👁️</span>
                            </button>
                        </div>
                        @error('password')<span class="text-red-400 text-sm">{{ $message }}</span>@enderror
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-700 hover:to-purple-700 font-black text-lg transition shadow-lg">
                        ⚡ MASUK & NGUTANG! ⚡
                    </button>
                </form>

                <div class="mt-8 pt-8 border-t border-gray-700">
                    <p class="text-center text-gray-300 mb-4">
                        Belum punya akun?
                        <a href="/register" class="text-indigo-400 hover:text-indigo-300 font-black text-lg">👉 DAFTAR DI SINI 👈</a>
                    </p>
                </div>

                <div class="mt-6 bg-indigo-900 bg-opacity-50 p-4 rounded-lg border border-indigo-500">
                    <p class="text-center text-indigo-200 text-sm">
                        <strong>⚠️ PENTING:</strong> Jangan lupa password Anda! Kalau lupa, CARI ALTERNATIF LAIN! Kami gak bisa reset kayanya 😅
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const field = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.textContent = '🙈';
            } else {
                field.type = 'password';
                icon.textContent = '👁️';
            }
        }
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📝 Daftar bankRut - MULAI NGUTANG!</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-950 via-indigo-950 to-gray-950 text-gray-300 font-sans">
    <div class="min-h-screen flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-md">
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-10 rounded-3xl shadow-2xl border-2 border-purple-500">
                <div class="text-center mb-8">
                    <h1 class="text-5xl font-black text-purple-400 mb-2">📝 DAFTAR</h1>
                    <p class="text-xl text-purple-300 font-bold">WAKTUNYA MENJADI YANG NGUTANG!</p>
                </div>
                
                @if ($errors->any())
                <div class="bg-red-600 bg-opacity-90 border-l-4 border-red-400 text-white p-4 rounded-lg mb-6 shadow-lg">
                    <p class="font-black text-lg mb-2">❌ PENDAFTARAN GAGAL!</p>
                    @foreach ($errors->all() as $error)
                        <p class="text-sm mb-1">• {{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="/register" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label class="block text-purple-300 font-black mb-2">👤 NAMA LENGKAP</label>
                        <input type="text" name="name" required class="w-full bg-gray-700 text-white px-4 py-3 rounded-lg border-2 border-gray-600 focus:outline-none focus:border-purple-500" placeholder="Nama Anda" value="{{ old('name') }}">
                        @error('name')<span class="text-red-400 text-sm">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label class="block text-purple-300 font-black mb-2">📧 EMAIL</label>
                        <input type="email" name="email" required class="w-full bg-gray-700 text-white px-4 py-3 rounded-lg border-2 border-gray-600 focus:outline-none focus:border-purple-500" placeholder="email@bankrut.com" value="{{ old('email') }}">
                        @error('email')
                            <span class="text-red-400 text-sm">
                                @if (strpos($message, 'unique') !== false)
                                    ⚠️ EMAIL INI SUDAH TERDAFTAR! GUNAKAN EMAIL LAIN!
                                @else
                                    {{ $message }}
                                @endif
                            </span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-purple-300 font-black mb-2">🔑 PASSWORD</label>
                        <div class="relative">
                            <input type="password" name="password" id="password" required class="w-full bg-gray-700 text-white px-4 py-3 rounded-lg border-2 border-gray-600 focus:outline-none focus:border-purple-500" placeholder="Minimal 6 karakter">
                            <button type="button" onclick="togglePassword('password')" class="absolute right-4 top-3.5 text-gray-400 hover:text-gray-200 text-2xl">
                                <span id="eyeIcon-password">👁️</span>
                            </button>
                        </div>
                        @error('password')<span class="text-red-400 text-sm">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label class="block text-purple-300 font-black mb-2">🔐 KONFIRMASI PASSWORD</label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full bg-gray-700 text-white px-4 py-3 rounded-lg border-2 border-gray-600 focus:outline-none focus:border-purple-500" placeholder="Ulangi password Anda">
                            <button type="button" onclick="togglePassword('password_confirmation')" class="absolute right-4 top-3.5 text-gray-400 hover:text-gray-200 text-2xl">
                                <span id="eyeIcon-password_confirmation">👁️</span>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-6 py-3 rounded-lg hover:from-purple-700 hover:to-indigo-700 font-black text-lg transition shadow-lg">
                        🎉 DAFTAR SEKARANG! 🎉
                    </button>
                </form>

                <div class="mt-8 pt-8 border-t border-gray-700">
                    <p class="text-center text-gray-300 mb-4">
                        Sudah punya akun?
                        <a href="/login" class="text-purple-400 hover:text-purple-300 font-black text-lg">👉 MASUK DI SINI 👈</a>
                    </p>
                </div>

                <div class="mt-6 bg-purple-900 bg-opacity-50 p-4 rounded-lg border border-purple-500">
                    <p class="text-center text-purple-200 text-sm mb-2">
                        <strong>✅ SYARAT & KETENTUAN:</strong>
                    </p>
                    <ul class="text-purple-200 text-xs space-y-1">
                        <li>✓ Berusia minimal 18 tahun</li>
                        <li>✓ Setuju untuk NGUTANG dan BAYAR KEMBALI (semoga)</li>
                        <li>✓ Jangan gunakan identitas orang lain!</li>
                        <li>✓ Terima risiko jika ada kesalahan data</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById('eyeIcon-' + fieldId);
            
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

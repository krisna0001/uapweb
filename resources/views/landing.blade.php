@extends('layouts.app')

@section('title', 'bankRut - Anda Butuh Uang? Tenang!')

@section('content')
    <section class="bg-gray-900 py-20 md:py-32">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
                <div class="text-center md:text-left">
                    <h1 class="text-4xl md:text-6xl font-bold text-white mb-4">Anda butuh uang? tenang, itu urusan anda</h1>
                    <p class="text-lg text-gray-300 mb-8 max-w-2xl mx-auto md:mx-0">
                        <strong>Tapi kalau mau pinjam uang, di sini tempatnya.</strong> Dapatkan pinjaman online dengan proses mudah, cepat, dan aman. Ajukan sekarang dan dana cair dalam hitungan menit.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row justify-center md:justify-start gap-4">
                        <a href="#how-it-works" class="bg-indigo-600 text-white px-8 py-3 rounded-full text-lg font-semibold hover:bg-indigo-700 transition duration-300">Ajukan Pinjaman Sekarang</a>
                        <a href="#crypto-prices" class="bg-transparent text-indigo-400 border-2 border-indigo-400 px-8 py-3 rounded-full text-lg font-semibold hover:bg-indigo-900 hover:text-indigo-300 transition duration-300">
                            Cairkan ke Kripto Wallet
                        </a>
                    </div>
                </div>

                <div class="hidden md:block">
                    <img src="https://images.pexels.com/photos/7788009/pexels-photo-7788009.jpeg" alt="Aplikasi BankRut" class="rounded-lg shadow-2xl opacity-90">
                </div>
            </div>
        </div>
    </section>

    <section id="products" class="bg-gray-800 py-16">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center text-white mb-10">Produk Pinjaman Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-gray-900 p-8 rounded-lg shadow-lg text-center transition hover:shadow-xl hover:shadow-indigo-500/10">
                    <svg class="w-12 h-12 text-indigo-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <h3 class="text-xl font-bold text-white mb-2">Pinjaman Personal</h3>
                    <p class="text-gray-300">Untuk kebutuhan mendesak seperti biaya pendidikan, kesehatan, atau renovasi rumah.</p>
                </div>
                <div class="bg-gray-900 p-8 rounded-lg shadow-lg text-center transition hover:shadow-xl hover:shadow-indigo-500/10">
                    <svg class="w-12 h-12 text-indigo-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    <h3 class="text-xl font-bold text-white mb-2">Pinjaman Usaha</h3>
                    <p class="text-gray-300">Tambahan modal untuk mengembangkan usaha kecil dan menengah Anda.</p>
                </div>
                <div class="bg-gray-900 p-8 rounded-lg shadow-lg text-center transition hover:shadow-xl hover:shadow-indigo-500/10">
                    <svg class="w-12 h-12 text-indigo-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <h3 class="text-xl font-bold text-white mb-2">Dana Talangan</h3>
                    <p class="text-gray-300">Solusi cepat untuk menutupi kebutuhan jangka pendek sebelum gajian.</p>
                </div>
                <div class="bg-gray-900 p-8 rounded-lg shadow-lg text-center transition hover:shadow-xl hover:shadow-indigo-500/10">
                    <svg class="w-12 h-12 text-indigo-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    <h3 class="text-xl font-bold text-white mb-2">Pinjaman Kripto</h3>
                    <p class="text-gray-300">Cairkan dana pinjaman Anda langsung ke wallet kripto pilihan Anda.</p>
                </div>
            </div>
        </div>
    </section>

    @include('components.crypto')

    <section class="bg-indigo-800 gap-2.5 shadow-xl">
        <div class="mx-auto max-w-2xl text-center py-16 px-4 sm:py-20 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                <strong>AYO AYO NGUTANGG!!!</strong>
            </h2>
            <p class="mt-6 text-lg leading-8 text-gray-300">
                <strong>NGUTANG GA MENANTANG!! NGUAWOR!! </strong> 
            </p>
            <div class="mt-10 flex items-center justify-center gap-x-6">
                <a href="#how-it-works" class="rounded-md bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-100">GAS NGUTANG!!</a>
                <a href="#about" class="text-sm font-semibold leading-6 text-white">BELAJAR SEK &rarr;</a>
            </div>
        </div>
    </section>

    <section id="about" class="py-16 bg-gray-900">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Inngfo tentang bankRut</h2>
            <p class="text-gray-300 max-w-3xl mx-auto">bankRut adalah platform pinjaman online terpercaya... <strong>BLA BLA BLA UDAH YAPPINGNYA? JADI UTANG NGGA??</strong></p>
        </div>
    </section>

    <section id="how-it-works" class="py-16 bg-gray-800">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center text-white mb-10">Proses Pengajuan Cuma 3 Langkah</h2>
            <div class="flex flex-col md:flex-row justify-center items-center gap-8 md:gap-16">
                <div class="text-center max-w-xs">
                    <div class="bg-indigo-600 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">1</div>
                    <h3 class="text-lg font-semibold mb-2 text-white">Isi Formulir</h3>
                    <p class="text-gray-300">Lengkapi data diri Anda melalui formulir online kami yang aman.</p>
                </div>
                <div class="text-center max-w-xs">
                    <div class="bg-indigo-600 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">2</div>
                    <h3 class="text-lg font-semibold mb-2 text-white">Proses Verifikasi</h3>
                    <p class="text-gray-300">Tim kami akan memverifikasi data Anda dalam beberapa menit.</p>
                </div>
                <div class="text-center max-w-xs">
                    <div class="bg-indigo-600 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">3</div>
                    <h3 class="text-lg font-semibold mb-2 text-white">Dana Cair</h3>
                    <p class="text-gray-300">Jika disetujui, dana akan langsung ditransfer ke rekening Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="testimonials" class="bg-gray-900 py-16">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center text-white mb-10">Kata Mereka Tentang Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-gray-800 p-6 rounded-lg shadow-lg">
                    <p class="text-gray-300 italic">"Prosesnya NGUAWOR banget CIK! Sangat membantu saat ada kebutuhan darurat. Terima kasih bankRut, saya semakin banyak utang coy! Gacor kang!"</p>
                    <p class="text-right font-bold text-indigo-400 mt-4">- Ilham</p>
                </div>
                <div class="bg-gray-800 p-6 rounded-lg shadow-lg">
                    <p class="text-gray-300 italic">"Awalnya ragu, lama lama LHAKOK ENAK!"</p>
                    <p class="text-right font-bold text-indigo-400 mt-4">- Kurniawan</p>
                </div>
            </div>
        </div>
    </section>
@endsection
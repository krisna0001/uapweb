<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IKI BANGKRUT GES! TEMPAT NGHUTHANG!</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        blue: tailwind.colors.indigo,
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-gray-950 via-indigo-950 to-gray-950 text-gray-300 font-sans">
    <header class="bg-gray-900 shadow-lg shadow-indigo-500/10 sticky top-0 z-50 bg-opacity-95">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="text-3xl font-bold text-indigo-500">bankRut 🏦</a>
            
            <div id="menu-desktop" class="hidden md:flex space-x-6">
                <a href="#about" class="text-gray-300 hover:text-indigo-400 transition">Tentang Kami</a>
                <a href="#products" class="text-gray-300 hover:text-indigo-400 transition">Produk</a>
                <a href="#how-it-works" class="text-gray-300 hover:text-indigo-400 transition">Cara Kerja</a>
                <a href="#crypto" class="text-gray-300 hover:text-indigo-400 transition">Kripto Live</a>
                <a href="#contact" class="text-gray-300 hover:text-indigo-400 transition">Kontak</a>
            </div>

            @auth
            <div class="flex gap-3 items-center">
                <a href="/dashboard" class="hidden md:block bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition font-semibold">📊 Dashboard</a>
                <form method="POST" action="/logout" class="inline">
                    @csrf
                    <button type="submit" class="hidden md:block bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition font-semibold">Logout</button>
                </form>
            </div>
            @else
            <div class="flex gap-3 items-center">
                <a href="/login" class="hidden md:block bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition font-semibold">🔐 Masuk</a>
                <a href="/register" class="hidden md:block bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition font-semibold">📝 Daftar</a>
            </div>
            @endauth
            
            <div class="md:hidden">
                <button id="hamburger-button" class="text-gray-300 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                </button>
            </div>
        </nav>

        <div id="menu-mobile" class="hidden md:hidden px-6 pb-4 space-y-2 bg-gray-900 bg-opacity-95">
            <a href="#about" class="block text-gray-300 hover:text-indigo-400">Tentang Kami</a>
            <a href="#products" class="block text-gray-300 hover:text-indigo-400">Produk</a>
            <a href="#how-it-works" class="block text-gray-300 hover:text-indigo-400">Cara Kerja</a>
            <a href="#crypto" class="block text-gray-300 hover:text-indigo-400">Kripto Live</a>
            <a href="#contact" class="block text-gray-300 hover:text-indigo-400">Kontak</a>
            @auth
            <a href="/dashboard" class="block bg-indigo-600 text-white text-center mt-2 px-4 py-2 rounded-lg hover:bg-indigo-700">📊 Dashboard</a>
            <form method="POST" action="/logout" class="block">
                @csrf
                <button type="submit" class="w-full bg-red-600 text-white text-center mt-2 px-4 py-2 rounded-lg hover:bg-red-700">Logout</button>
            </form>
            @else
            <a href="/login" class="block bg-indigo-600 text-white text-center mt-2 px-4 py-2 rounded-lg hover:bg-indigo-700">🔐 Masuk</a>
            <a href="/register" class="block bg-purple-600 text-white text-center mt-2 px-4 py-2 rounded-lg hover:bg-purple-700">📝 Daftar</a>
            @endauth
        </div>
    </header>

    @if (session('success'))
    <div id="toast" class="fixed top-20 right-4 bg-green-600 text-white px-6 py-4 rounded-lg shadow-lg z-50 animate-bounce">
        ✅ {{ session('success') }}
    </div>
    @endif

    <main>
        <section class="bg-transparent py-20 md:py-32">
            <div class="container mx-auto px-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
                    <div class="text-center md:text-left">
                        <h1 class="text-5xl md:text-7xl font-black text-white mb-4 drop-shadow-lg">🚨 ANDA BANGKRUT? 🚨</h1>
                        <p class="text-xl text-indigo-300 mb-8 font-bold drop-shadow-lg"><strong>TENANG LAH! DI SINI TEMPATNYA UNTUK NGUTANG!!!</strong></p>
                        <p class="text-lg text-gray-200 mb-8 drop-shadow-lg">Dapatkan pinjaman online dengan proses CEPET, MUDAH, dan AMAN. Ajukan sekarang dan dana <strong>LANGSUNG CAIR!!!</strong> Baik ke rekening atau langsung ke kripto wallet Anda!</p>
                        
                        <div class="flex flex-col sm:flex-row justify-center md:justify-start gap-4">
                            @guest
                            <a href="/register" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-8 py-4 rounded-full text-lg font-black hover:from-indigo-700 hover:to-purple-700 transition duration-300 shadow-lg">🎉 DAFTAR & LANGSUNG NGUTANG!!!</a>
                            <a href="#crypto" class="bg-transparent text-indigo-300 border-3 border-indigo-400 px-8 py-4 rounded-full text-lg font-bold hover:bg-indigo-900 transition duration-300">💰 LIHAT KRIPTO KAMI</a>
                            @else
                            <a href="/dashboard" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-8 py-4 rounded-full text-lg font-black hover:from-indigo-700 hover:to-purple-700 transition duration-300 shadow-lg">📊 KELOLA HUTANG ANDA</a>
                            @endguest
                        </div>
                    </div>

                    <div class="hidden md:flex justify-center">
                        <div class="relative">
                            <div class="absolute inset-0 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-3xl blur-2xl opacity-50"></div>
                            <img src="https://images.pexels.com/photos/7788009/pexels-photo-7788009.jpeg" alt="bankRut" class="relative rounded-3xl shadow-2xl w-full">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="products" class="bg-gray-900 bg-opacity-90 py-20">
            <div class="container mx-auto px-6">
                <h2 class="text-5xl font-black text-center text-white mb-4 drop-shadow-lg">💸 PRODUK PINJAMAN KAMI 💸</h2>
                <p class="text-center text-indigo-300 text-xl font-bold mb-16 drop-shadow-lg">SEMUA BISA DIAMBIL! SEMUA BISA DIAMBIL! POKOKNYA SEMUA BISA DIAMBIL!!!!</p>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-2xl shadow-2xl text-center transition hover:shadow-indigo-500/50 hover:shadow-2xl border-2 border-indigo-500">
                        <div class="text-6xl mb-4">👤</div>
                        <h3 class="text-2xl font-black text-indigo-300 mb-2">PINJAMAN PRIBADI</h3>
                        <p class="text-gray-300">Buat apa aja sih! Mau beli motor? Ambil! Mau beli HP? AMBIL! Mau liburan? AMBIIIIL!!!</p>
                    </div>

                    <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-2xl shadow-2xl text-center transition hover:shadow-purple-500/50 hover:shadow-2xl border-2 border-purple-500">
                        <div class="text-6xl mb-4">🏢</div>
                        <h3 class="text-2xl font-black text-purple-300 mb-2">PINJAMAN USAHA</h3>
                        <p class="text-gray-300">Modal usaha? Jangan tanya ke orang tua! Ambil aja di sini! Nanti kalau untung, bayar. Kalau rugi... hehehehe</p>
                    </div>

                    <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-2xl shadow-2xl text-center transition hover:shadow-yellow-500/50 hover:shadow-2xl border-2 border-yellow-500">
                        <div class="text-6xl mb-4">⏰</div>
                        <h3 class="text-2xl font-black text-yellow-300 mb-2">DANA TALANGAN</h3>
                        <p class="text-gray-300">Gajian belum masuk tapi udah mau jajan? AMBIL! Nanti balik lagi pas gajian atau... tidak? 😅</p>
                    </div>

                    <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-2xl shadow-2xl text-center transition hover:shadow-orange-500/50 hover:shadow-2xl border-2 border-orange-500">
                        <div class="text-6xl mb-4">₿</div>
                        <h3 class="text-2xl font-black text-orange-300 mb-2">PINJAMAN KRIPTO</h3>
                        <p class="text-gray-300">Langsung ke wallet kripto Anda! Bitcoin naik? Untung! Bitcoin turun? Sabar dulu... NGUTANG LAGI! 🤑</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="crypto" class="py-20 bg-gradient-to-b from-gray-900 to-black">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-5xl font-black text-white mb-4 drop-shadow-lg">📈 HARGA KRIPTO TERKINI 📉</h2>
                <p class="text-indigo-300 text-xl font-bold mb-16 drop-shadow-lg">LIHAT GRAFIK NAIK TURUN! SEMOGA NAIK! SEMOGA UNTUNG! (paling sering turun sih...)</p>
                <div id="crypto-container" class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <p id="crypto-loading" class="text-gray-300 md:col-span-3 text-lg">⏳ Memuat data kripto yang SUPER GACOR...</p>
                </div>
                <p class="text-gray-400 mt-8 text-sm">*Data diperbarui setiap 1 menit. Semoga Anda untung sebelum data berubah! 🍀</p>
            </div>
        </section>

        <section class="bg-gradient-to-r from-indigo-800 via-purple-800 to-indigo-800 py-20 shadow-2xl">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-5xl font-black text-white mb-4 drop-shadow-lg">🚀 JANGAN TAKUT NGUTANG!!! 🚀</h2>
                <p class="text-2xl text-indigo-100 font-bold mb-8 drop-shadow-lg">SEMUA ORANG NGUTANG! JADI KENAPA KAMU TIDAK??? 💰💰💰</p>
                <p class="text-xl text-gray-100 mb-12 drop-shadow-lg"><strong>NGUTANG ITU GAMPANG! BAYAR ITU YANG SUSAH! TAPI JANGAN PIKIR DULU, AMBIL AJA!!!</strong></p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    @guest
                    <a href="/register" class="rounded-full bg-white text-indigo-900 px-8 py-4 text-xl font-black hover:bg-gray-100 transition shadow-lg">⚡ DAFTAR SEKARANG ⚡</a>
                    <a href="#how-it-works" class="text-2xl font-black leading-6 text-white hover:text-indigo-200 transition">BAGAIMANA CARANYA? →</a>
                    @else
                    <a href="/dashboard" class="rounded-full bg-white text-indigo-900 px-8 py-4 text-xl font-black hover:bg-gray-100 transition shadow-lg">📊 KE DASHBOARD</a>
                    @endguest
                </div>
            </div>
        </section>

        <section id="about" class="py-20 bg-gray-900 bg-opacity-90">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-5xl font-black text-white mb-6 drop-shadow-lg">📖 TENTANG BANKRUT</h2>
                <div class="bg-gradient-to-r from-gray-800 to-gray-900 p-12 rounded-3xl shadow-2xl max-w-3xl mx-auto border-2 border-indigo-500">
                    <p class="text-gray-200 mb-4 text-lg leading-relaxed">
                        <strong>bankRut</strong> adalah platform pinjaman online yang PALING GACOR, PALING CEPAT, dan PALING ASAL-ASALAN di Indonesia! 🎉
                    </p>
                    <p class="text-gray-200 mb-4 text-lg leading-relaxed">
                        Kami berkomitmen untuk memberikan solusi finansial yang MUDAH BANGET kepada semua orang. Proses cepat? ✅ Aman? ALAH! Pokoknya DANA CAIR! 💸
                    </p>
                    <p class="text-indigo-300 text-2xl font-black">
                        BLA BLA BLA UDAH BANYAK YAPING?? LANGSUNG DAFTAR DAN AMBIL HUTANG LAH!!!! 🤪
                    </p>
                </div>
            </div>
        </section>

        <section id="how-it-works" class="py-20 bg-gray-800 bg-opacity-90">
            <div class="container mx-auto px-6">
                <h2 class="text-5xl font-black text-center text-white mb-4 drop-shadow-lg">🎯 PROSES CUMA 3 LANGKAH!</h2>
                <p class="text-center text-indigo-300 text-xl font-bold mb-16 drop-shadow-lg">(Malah cepet banget! Bisa jadi 1 langkah kalo udah kenal baik-baik 😏)</p>
                <div class="flex flex-col md:flex-row justify-center items-stretch gap-8 md:gap-12">
                    <div class="text-center max-w-xs">
                        <div class="bg-gradient-to-br from-indigo-600 to-indigo-700 text-white w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 text-4xl font-black shadow-lg">1️⃣</div>
                        <h3 class="text-2xl font-black text-white mb-3">DAFTAR & ISI FORMULIR</h3>
                        <p class="text-gray-200 text-lg">Cukup isi nama, email, dan password! Jangan perlu SK ijazah, KTP pun gapapa! (pakai foto orang lain juga boleh... tapi jangan ketahuan ya 🤫)</p>
                    </div>
                    <div class="text-center max-w-xs">
                        <div class="bg-gradient-to-br from-purple-600 to-purple-700 text-white w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 text-4xl font-black shadow-lg">2️⃣</div>
                        <h3 class="text-2xl font-black text-white mb-3">AJUKAN PINJAMAN</h3>
                        <p class="text-gray-200 text-lg">Pilih jumlah, pilih tujuan, dan LANGSUNG SUBMIT! Tim kami akan proses dalam hitungan... hmm... mungkin hari ini, mungkin besok 😂</p>
                    </div>
                    <div class="text-center max-w-xs">
                        <div class="bg-gradient-to-br from-orange-600 to-orange-700 text-white w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 text-4xl font-black shadow-lg">3️⃣</div>
                        <h3 class="text-2xl font-black text-white mb-3">DANA LANGSUNG CAIR!</h3>
                        <p class="text-gray-200 text-lg">BOOOM! Dana masuk ke rekening atau wallet kripto Anda! Langsung bisa dipakai untuk APAPUN! (yang penting bayar nanti... atau tidak? 👀)</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="testimonials" class="bg-gray-900 bg-opacity-90 py-20">
            <div class="container mx-auto px-6">
                <h2 class="text-5xl font-black text-center text-white mb-16 drop-shadow-lg">🗣️ KATA ORANG YANG SUDAH NGUTANG</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-2xl shadow-2xl border-l-4 border-indigo-500">
                        <div class="flex items-center mb-4">
                            <div class="text-4xl mr-4">😍</div>
                            <div>
                                <p class="font-black text-indigo-300 text-lg">Ilham Gacor</p>
                                <p class="text-gray-400 text-sm">Hutang Rp 50 Juta</p>
                            </div>
                        </div>
                        <p class="text-gray-200 italic text-lg">
                            "NGUAWOR BANGET CIK!!! Prosesnya SUPER CEPAT! Langsung APPROVE! Udah gitu, saya malah ambil 2x pinjaman! Semakin banyak hutang, semakin senang!!! GACOR KANG!!!" 🤑
                        </p>
                    </div>

                    <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-2xl shadow-2xl border-l-4 border-purple-500">
                        <div class="flex items-center mb-4">
                            <div class="text-4xl mr-4">🤣</div>
                            <div>
                                <p class="font-black text-purple-300 text-lg">Kurniawan Jelas</p>
                                <p class="text-gray-400 text-sm">Hutang Rp 100 Juta</p>
                            </div>
                        </div>
                        <p class="text-gray-200 italic text-lg">
                            "Awalnya ragu... LAMA LAMA??? MALAH JADI KECANDUAN!!! Hutang terus, ambil lagi, bayar sedikit, hutang lagi! Sistemnya LHAKOK ENAK BANGET! Saya mau hutang sampai BANKRUT! 😂💰"
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <footer id="contact" class="bg-gray-950 text-white py-16 border-t-4 border-indigo-500">
            <div class="container mx-auto px-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">
                    <div class="text-center md:text-left">
                        <h3 class="text-3xl font-black text-indigo-400 mb-4">bankRut 🏦</h3>
                        <p class="text-gray-300">Platform pinjaman online yang membuat Anda SUPER BANGKRUT! Tapi yang penting HAPPY kan? 😄</p>
                    </div>
                    <div class="text-center">
                        <h4 class="text-xl font-black text-white mb-4">QUICK LINKS</h4>
                        <ul class="space-y-2 text-gray-300">
                            <li><a href="#about" class="hover:text-indigo-400">Tentang Kami</a></li>
                            <li><a href="#products" class="hover:text-indigo-400">Produk</a></li>
                            <li><a href="#crypto" class="hover:text-indigo-400">Kripto</a></li>
                        </ul>
                    </div>
                    <div class="text-center md:text-right">
                        <h4 class="text-xl font-black text-white mb-4">HUBUNGI KAMI</h4>
                        <p class="text-gray-300 mb-2">📧 support@bankrut.com</p>
                        <p class="text-gray-300 mb-2">📱 0800-BANKRUT</p>
                        <p class="text-indigo-400 font-bold">(Dari jam 9 pagi - 5 sore, Senin-Jumat, atau kapan admin lagi gak tidur)</p>
                    </div>
                </div>
                <div class="border-t border-gray-700 pt-8">
                    <p class="text-center text-gray-400 text-sm">&copy; 2025 bankRut. Semua Hak Dilindungi. | Disclaimer: Hutang itu serius! Jangan sampai tidak bayar atau nanti kena sita barang! 😱</p>
                </div>
            </div>
        </footer>
    </main>

    <script>
        const hamburgerButton = document.getElementById('hamburger-button');
        const menuMobile = document.getElementById('menu-mobile');

        hamburgerButton.addEventListener('click', () => {
            menuMobile.classList.toggle('hidden');
        });

        setTimeout(() => {
            const toast = document.getElementById('toast');
            if (toast) toast.remove();
        }, 4000);
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const apiUrl = 'https://api.coingecko.com/api/v3/simple/price?ids=bitcoin,ethereum,dogecoin&vs_currencies=idr&include_24hr_change=true';
            const cryptoContainer = document.getElementById('crypto-container');
            const loadingElement = document.getElementById('crypto-loading');

            const coinDetails = {
                'bitcoin': { name: 'Bitcoin', logo: 'https://assets.coingecko.com/coins/images/1/large/bitcoin.png', emoji: '₿' },
                'ethereum': { name: 'Ethereum', logo: 'https://assets.coingecko.com/coins/images/279/large/ethereum.png', emoji: 'Ξ' },
                'dogecoin': { name: 'Dogecoin', logo: 'https://assets.coingecko.com/coins/images/5/large/dogecoin.png', emoji: '🐕' }
            };

            const fetchCryptoData = () => {
                fetch(apiUrl)
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.json();
                    })
                    .then(data => {
                        cryptoContainer.innerHTML = '';
                        if (loadingElement) loadingElement.style.display = 'none';

                        Object.keys(data).forEach(coinId => {
                            const coinData = data[coinId];
                            const details = coinDetails[coinId];
                            const price = coinData.idr;
                            const change = coinData.idr_24h_change;
                            const isPositive = change >= 0;
                            const changeColorClass = isPositive ? 'text-green-400' : 'text-red-400';
                            const changeIcon = isPositive ? '📈 ▲' : '📉 ▼';
                            const formattedPrice = new Intl.NumberFormat('id-ID', {
                                style: 'currency',
                                currency: 'IDR',
                                minimumFractionDigits: 0
                            }).format(price);

                            const cardHtml = `
                                <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-2xl shadow-2xl border-2 ${isPositive ? 'border-green-500' : 'border-red-500'} transition transform hover:scale-105 duration-300">
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="flex items-center">
                                            <img src="${details.logo}" alt="${details.name}" class="w-16 h-16 mr-4">
                                            <div>
                                                <h4 class="text-2xl font-black text-white">${details.name}</h4>
                                                <p class="text-4xl">${details.emoji}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-3xl font-black text-white mb-2">${formattedPrice}</p>
                                        <p class="text-xl font-black ${changeColorClass}">
                                            ${changeIcon} ${Math.abs(change).toFixed(2)}% (24h)
                                        </p>
                                        <p class="text-sm text-gray-400 mt-2">${isPositive ? 'UNTUNG!' : 'RUGI!'}</p>
                                    </div>
                                </div>
                            `;
                            cryptoContainer.innerHTML += cardHtml;
                        });
                    })
                    .catch(error => {
                        console.error('Fetch error:', error);
                        cryptoContainer.innerHTML = '<p class="text-red-500 md:col-span-3 text-xl font-bold">⚠️ Gagal memuat kripto! API lagi Error! Sabar yaa...</p>';
                        if (loadingElement) loadingElement.style.display = 'none';
                    });
            };

            fetchCryptoData();
            setInterval(fetchCryptoData, 60000);
        });
    </script>
</body>
</html>

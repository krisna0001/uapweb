<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📊 Dashboard bankRut - KELOLA HUTANG</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-950 via-indigo-950 to-gray-950 text-gray-300 font-sans">
    <header class="bg-gray-900 shadow-lg shadow-indigo-500/10 sticky top-0 z-50 bg-opacity-95 border-b-2 border-indigo-500">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-black text-indigo-400 hover:text-indigo-300 transition">bankRut 🏦</a>
            <div class="flex gap-4 items-center">
              <span class="text-indigo-300 font-bold border border-indigo-500/30 px-3 py-1 rounded-full bg-indigo-900/20">
                     👤 {{ Auth::user()?->name ?? 'Loading...' }}
                     </span>

                <form method="POST" action="/logout" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 font-bold text-sm shadow-md hover:shadow-red-500/20 transition">
                        Logout 🚪
                    </button>
                </form>
            </div>
        </nav>
    </header>

    @if ($errors->any())
    <div id="error-toast" class="fixed top-24 right-4 bg-red-600/90 backdrop-blur-sm text-white px-6 py-4 rounded-xl shadow-2xl z-50 animate-bounce border-2 border-red-400 max-w-md">
        <div class="flex items-start gap-3">
            <span class="text-2xl">⚠️</span>
            <div>
                <strong class="font-black text-lg block mb-1">GAGAL DISIMPAN!</strong>
                <ul class="list-disc list-inside text-sm font-medium opacity-90">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button onclick="document.getElementById('error-toast').remove()" class="text-white/70 hover:text-white">✕</button>
        </div>
    </div>
    @endif

    @if (session('success'))
    <div id="toast" class="fixed top-24 right-4 bg-green-600/90 backdrop-blur-sm text-white px-6 py-4 rounded-xl shadow-2xl z-50 animate-bounce border-2 border-green-400 flex items-center gap-3">
        <span class="text-2xl">✅</span>
        <div>
            <strong class="font-black text-lg">SUKSES</strong>
            <p class="text-sm opacity-90">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    @if (session('error'))
    <div id="toast" class="fixed top-24 right-4 bg-red-600/90 backdrop-blur-sm text-white px-6 py-4 rounded-xl shadow-2xl z-50 animate-bounce border-2 border-red-400 flex items-center gap-3">
        <span class="text-2xl">❌</span>
        <div>
            <strong class="font-black text-lg">ERROR</strong>
            <p class="text-sm opacity-90">{{ session('error') }}</p>
        </div>
    </div>
    @endif

    <main class="container mx-auto px-6 py-12">
        <div class="mb-12">
            <h1 class="text-5xl font-black text-white mb-2 drop-shadow-[0_0_15px_rgba(99,102,241,0.5)]">📊 DASHBOARD HUTANG</h1>
            <p class="text-2xl text-indigo-300 font-bold drop-shadow-md">
                Halo, <span class="text-white">{{ auth()->user()?->name ?? 'Teman' }}</span>! Siap mencatat dosa finansial? 💸
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-gradient-to-br from-indigo-900 to-blue-900 p-1 rounded-2xl shadow-xl hover:shadow-indigo-500/20 transition duration-300 group">
                <div class="bg-gray-900/60 p-7 rounded-xl h-full backdrop-blur-sm border border-indigo-500/30 group-hover:bg-gray-900/40 transition">
                    <p class="text-indigo-300 text-lg font-bold flex items-center gap-2">💰 Total Hutang</p>
                    <p class="text-4xl font-black text-white mt-2 tracking-tight">
                        Rp {{ number_format($pinjamans->sum('jumlah') ?? 0, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="bg-gradient-to-br from-red-900 to-orange-900 p-1 rounded-2xl shadow-xl hover:shadow-red-500/20 transition duration-300 group">
                <div class="bg-gray-900/60 p-7 rounded-xl h-full backdrop-blur-sm border border-red-500/30 group-hover:bg-gray-900/40 transition">
                    <p class="text-red-300 text-lg font-bold flex items-center gap-2">⏳ Belum Lunas</p>
                    <p class="text-4xl font-black text-white mt-2 tracking-tight">
                        {{ $pinjamans->where('status', 'Belum Lunas')->count() }} <span class="text-lg font-medium text-gray-400">Orang</span>
                    </p>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-900 to-emerald-900 p-1 rounded-2xl shadow-xl hover:shadow-green-500/20 transition duration-300 group">
                <div class="bg-gray-900/60 p-7 rounded-xl h-full backdrop-blur-sm border border-green-500/30 group-hover:bg-gray-900/40 transition">
                    <p class="text-green-300 text-lg font-bold flex items-center gap-2">✅ Sudah Lunas</p>
                    <p class="text-4xl font-black text-white mt-2 tracking-tight">
                        {{ $pinjamans->where('status', 'Lunas')->count() }} <span class="text-lg font-medium text-gray-400">Orang</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="mb-8">
            <button onclick="openModal()" class="group relative bg-indigo-600 hover:bg-indigo-500 text-white px-8 py-4 rounded-full text-lg font-black transition-all shadow-[0_0_20px_rgba(79,70,229,0.5)] hover:shadow-[0_0_30px_rgba(79,70,229,0.7)] transform hover:-translate-y-1 active:scale-95 flex items-center gap-3">
                <span class="text-2xl group-hover:rotate-90 transition-transform duration-300">➕</span>
                TAMBAH PINJAMAN BARU
            </button>
        </div>

        @if($pinjamans && $pinjamans->count() > 0)
        <div class="bg-gray-900/80 backdrop-blur-md rounded-2xl overflow-hidden shadow-2xl border border-gray-700 ring-1 ring-white/10">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-800/50 border-b border-gray-700">
                            <th class="px-6 py-5 text-left text-gray-400 font-bold uppercase tracking-wider text-sm">👤 Peminjam</th>
                            <th class="px-6 py-5 text-left text-gray-400 font-bold uppercase tracking-wider text-sm">💰 Jumlah</th>
                            <th class="px-6 py-5 text-left text-gray-400 font-bold uppercase tracking-wider text-sm">📝 Alasan</th>
                            <th class="px-6 py-5 text-left text-gray-400 font-bold uppercase tracking-wider text-sm">📊 Status</th>
                            <th class="px-6 py-5 text-left text-gray-400 font-bold uppercase tracking-wider text-sm">⚙️ Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @foreach($pinjamans as $pinjaman)
                        <tr class="hover:bg-gray-800/50 transition duration-200 group">
                            <td class="px-6 py-4 font-bold text-white group-hover:text-indigo-300 transition">{{ $pinjaman->nama_peminjam }}</td>
                            <td class="px-6 py-4 text-indigo-300 font-mono font-bold">Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-400 italic max-w-xs truncate">{{ $pinjaman->alasan }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide {{ $pinjaman->status === 'Lunas' ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $pinjaman->status === 'Lunas' ? 'bg-green-400' : 'bg-red-400' }}"></span>
                                    {{ $pinjaman->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 space-x-2 flex items-center">
                                <button onclick="editModal({{ $pinjaman->id }})" class="bg-gray-700 hover:bg-blue-600 text-gray-300 hover:text-white px-3 py-1.5 rounded-lg font-bold text-sm transition flex items-center gap-1">
                                    ✏️ Edit
                                </button>
                                <form method="POST" action="/pinjamans/{{ $pinjaman->id }}" class="inline" onsubmit="return confirm('⚠️ Yakin mau hapus hutang ini? (Hutang di dunia nyata gak ikut lunas lho!)')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-gray-700 hover:bg-red-600 text-gray-300 hover:text-white px-3 py-1.5 rounded-lg font-bold text-sm transition flex items-center gap-1">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <div class="bg-gray-900/50 p-12 rounded-3xl text-center border-2 border-dashed border-gray-700 hover:border-indigo-500/50 transition duration-300">
            <div class="text-7xl mb-6 opacity-80 animate-pulse">💸</div>
            <p class="text-3xl text-indigo-200 font-black mb-3">BELUM ADA DATA</p>
            <p class="text-gray-400 mb-8 text-lg max-w-md mx-auto">Hidup tanpa hutang itu tenang... tapi sepi. Yuk mulai catat pinjaman pertamamu!</p>
            <button onclick="openModal()" class="bg-gray-800 hover:bg-indigo-600 text-white border border-gray-600 hover:border-indigo-500 px-8 py-3 rounded-full font-bold transition transform hover:scale-105">
                Mulai Mencatat
            </button>
        </div>
        @endif
    </main>

    <div id="modal" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center z-50 p-4 transition-all duration-300 opacity-0 pointer-events-none">
        <div class="bg-gray-900 p-8 rounded-2xl w-full max-w-lg shadow-[0_0_50px_rgba(0,0,0,0.5)] border border-gray-700 transform scale-95 transition-all duration-300" id="modalContent">
            <h2 class="text-3xl font-black text-indigo-400 mb-6 flex items-center gap-3 border-b border-gray-800 pb-4" id="modalTitle">
                <span>➕</span> TAMBAH DATA
            </h2>
            
            <form id="form" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="_method" id="method" value="POST">
                
                <div>
                    <label class="block text-gray-400 font-bold mb-2 text-xs uppercase tracking-wider">👤 Nama Peminjam</label>
                    <input type="text" name="nama_peminjam" id="nama_peminjam" required class="w-full bg-gray-800 text-white px-4 py-3 rounded-xl border border-gray-700 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition placeholder-gray-600" placeholder="Siapa yang ngutang?">
                </div>

                <div>
                    <label class="block text-gray-400 font-bold mb-2 text-xs uppercase tracking-wider">💰 Jumlah (Min 10.000)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3 text-gray-500">Rp</span>
                        <input type="number" name="jumlah" id="jumlah" step="1000" min="10000" required class="w-full bg-gray-800 text-white pl-12 pr-4 py-3 rounded-xl border border-gray-700 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition placeholder-gray-600" placeholder="0">
                    </div>
                </div>

                <div>
                    <label class="block text-gray-400 font-bold mb-2 text-xs uppercase tracking-wider">📝 Alasan (Min 10 Karakter)</label>
                    <textarea name="alasan" id="alasan" required minlength="10" class="w-full bg-gray-800 text-white px-4 py-3 rounded-xl border border-gray-700 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 h-24 transition placeholder-gray-600 resize-none" placeholder="Kenapa dia ngutang?"></textarea>
                </div>

                <div id="statusDiv" style="display:none;">
                    <label class="block text-gray-400 font-bold mb-2 text-xs uppercase tracking-wider">📊 Status</label>
                    <select name="status" id="status" class="w-full bg-gray-800 text-white px-4 py-3 rounded-xl border border-gray-700 focus:outline-none focus:border-indigo-500 transition cursor-pointer">
                        <option value="Belum Lunas">❌ Belum Lunas</option>
                        <option value="Lunas">✅ Sudah Lunas</option>
                    </select>
                </div>

                <div class="flex gap-3 pt-6 border-t border-gray-800">
                    <button type="button" onclick="closeModal()" class="flex-1 bg-transparent hover:bg-gray-800 text-gray-400 hover:text-white px-6 py-3 rounded-xl font-bold transition border border-gray-700">
                        BATAL
                    </button>
                    <button type="submit" id="submitBtn" class="flex-1 bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded-xl font-bold transition shadow-lg hover:shadow-indigo-500/25">
                        SIMPAN
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const pinjamansData = {!! json_encode($pinjamans ? $pinjamans->keyBy('id') : []) !!};
        const modal = document.getElementById('modal');
        const modalContent = document.getElementById('modalContent');

        function openModal() {
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0', 'pointer-events-none');
                modalContent.classList.remove('scale-95');
                modalContent.classList.add('scale-100');
            }, 10);

            document.getElementById('modalTitle').innerHTML = '<span>➕</span> TAMBAH DATA';
            document.getElementById('submitBtn').textContent = 'SIMPAN';
            document.getElementById('form').action = '/pinjamans';
            document.getElementById('method').value = 'POST';
            document.getElementById('statusDiv').style.display = 'none';
            document.getElementById('form').reset();
        }

        function editModal(id) {
            const pinjaman = pinjamansData[id];
            openModal();
            
            document.getElementById('modalTitle').innerHTML = '<span>✏️</span> EDIT DATA';
            document.getElementById('submitBtn').textContent = 'UPDATE';
            document.getElementById('form').action = `/pinjamans/${id}`;
            document.getElementById('method').value = 'PUT';
            document.getElementById('nama_peminjam').value = pinjaman.nama_peminjam;
            document.getElementById('jumlah').value = pinjaman.jumlah;
            document.getElementById('alasan').value = pinjaman.alasan;
            document.getElementById('status').value = pinjaman.status;
            document.getElementById('statusDiv').style.display = 'block';
        }

        function closeModal() {
            modal.classList.add('opacity-0', 'pointer-events-none');
            modalContent.classList.add('scale-95');
            modalContent.classList.remove('scale-100');
            
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        setTimeout(() => {
            const toasts = document.querySelectorAll('[id^="toast"]');
            toasts.forEach(toast => {
                toast.classList.add('opacity-0', 'translate-x-full', 'transition-all', 'duration-500');
                setTimeout(() => toast.remove(), 500);
            });
        }, 4000);
    </script>
</body>
</html>
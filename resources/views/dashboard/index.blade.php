<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📊 Dashboard bankRut - KELOLA HUTANG ANDA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-950 via-indigo-950 to-gray-950 text-gray-300 font-sans">
    <header class="bg-gray-900 shadow-lg shadow-indigo-500/10 sticky top-0 z-50 bg-opacity-95 border-b-2 border-indigo-500">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-black text-indigo-400">bankRut 🏦</a>
            <div class="flex gap-4 items-center">
                <span class="text-indigo-300 font-bold">👤 {{ auth()->user()->name }}</span>
                <form method="POST" action="/logout" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 font-bold">Logout</button>
                </form>
            </div>
        </nav>
    </header>

    @if (session('success'))
    <div id="toast" class="fixed top-20 right-4 bg-green-600 text-white px-6 py-4 rounded-lg shadow-lg z-50 animate-bounce text-lg font-bold">
        ✅ {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
    <div id="toast" class="fixed top-20 right-4 bg-red-600 text-white px-6 py-4 rounded-lg shadow-lg z-50 animate-bounce text-lg font-bold">
        ❌ {{ session('error') }}
    </div>
    @endif

    <main class="container mx-auto px-6 py-12">
        <div class="mb-12">
            <h1 class="text-5xl font-black text-white mb-2 drop-shadow-lg">📊 DASHBOARD HUTANG ANDA</h1>
            <p class="text-2xl text-indigo-300 font-bold drop-shadow-lg">SELAMAT DATANG, {{ auth()->user()->name }}! 💰 SILAKAN KELOLA HUTANG ANDA DI SINI!</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-gradient-to-br from-indigo-600 to-indigo-700 p-8 rounded-2xl shadow-2xl border-2 border-indigo-400">
                <p class="text-gray-100 text-lg font-bold">Total Hutang</p>
                <p class="text-4xl font-black text-white mt-2">Rp {{ number_format($pinjamans->sum('jumlah') ?? 0, 0, ',', '.') }}</p>
            </div>

            <div class="bg-gradient-to-br from-orange-600 to-orange-700 p-8 rounded-2xl shadow-2xl border-2 border-orange-400">
                <p class="text-gray-100 text-lg font-bold">Belum Lunas</p>
                <p class="text-4xl font-black text-white mt-2">{{ $pinjamans->where('status', 'Belum Lunas')->count() }} Item</p>
            </div>

            <div class="bg-gradient-to-br from-green-600 to-green-700 p-8 rounded-2xl shadow-2xl border-2 border-green-400">
                <p class="text-gray-100 text-lg font-bold">Sudah Lunas</p>
                <p class="text-4xl font-black text-white mt-2">{{ $pinjamans->where('status', 'Lunas')->count() }} Item</p>
            </div>
        </div>

        <div class="mb-8">
            <button onclick="openModal()" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-8 py-4 rounded-full text-lg font-black hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
                ➕ TAMBAH PINJAMAN BARU
            </button>
        </div>

        @if($pinjamans && $pinjamans->count() > 0)
        <div class="bg-gray-800 bg-opacity-90 rounded-2xl overflow-hidden shadow-2xl border-2 border-indigo-500">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-700 to-gray-800">
                        <tr>
                            <th class="px-6 py-4 text-left text-indigo-300 font-black">👤 Nama Peminjam</th>
                            <th class="px-6 py-4 text-left text-indigo-300 font-black">💰 Jumlah</th>
                            <th class="px-6 py-4 text-left text-indigo-300 font-black">📝 Alasan</th>
                            <th class="px-6 py-4 text-left text-indigo-300 font-black">📊 Status</th>
                            <th class="px-6 py-4 text-left text-indigo-300 font-black">⚙️ Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pinjamans as $pinjaman)
                        <tr class="border-b border-gray-700 hover:bg-gray-700 transition">
                            <td class="px-6 py-4 font-bold text-white">{{ $pinjaman->nama_peminjam }}</td>
                            <td class="px-6 py-4 text-indigo-300 font-bold">Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-300">{{ substr($pinjaman->alasan, 0, 40) }}...</td>
                            <td class="px-6 py-4">
                                <span class="px-4 py-2 rounded-full text-sm font-black {{ $pinjaman->status === 'Lunas' ? 'bg-green-600 text-white' : 'bg-red-600 text-white' }}">
                                    {{ $pinjaman->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 space-x-2">
                                <button onclick="editModal({{ $pinjaman->id }})" class="text-blue-400 hover:text-blue-300 font-bold">✏️ Edit</button>
                                <form method="POST" action="/pinjamans/{{ $pinjaman->id }}" class="inline" onsubmit="return confirm('⚠️ YAKIN HAPUS DATA INI???')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 font-bold">🗑️ Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-12 rounded-2xl text-center border-2 border-indigo-500 shadow-2xl">
            <p class="text-3xl text-indigo-300 font-black mb-4">😴 BELUM ADA DATA PINJAMAN</p>
            <p class="text-gray-300 mb-6 text-lg">Mulai dengan menambahkan pinjaman pertama Anda sekarang juga! AYOO NGUTANG!!!</p>
            <button onclick="openModal()" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-8 py-4 rounded-full text-lg font-black hover:from-indigo-700 hover:to-purple-700 transition">
                ➕ TAMBAH PINJAMAN SEKARANG
            </button>
        </div>
        @endif
    </main>

    <!-- Modal Tambah/Edit -->
    <div id="modal" class="hidden fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 p-4">
        <div class="bg-gradient-to-br from-gray-800 to-gray-900 p-8 rounded-2xl w-full max-w-lg shadow-2xl border-2 border-indigo-500">
            <h2 class="text-3xl font-black text-indigo-400 mb-6" id="modalTitle">➕ TAMBAH PINJAMAN BARU</h2>
            
            <form id="form" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="_method" id="method" value="POST">
                
                <div>
                    <label class="block text-indigo-300 font-black mb-2">👤 Nama Peminjam</label>
                    <input type="text" name="nama_peminjam" id="nama_peminjam" required class="w-full bg-gray-700 text-white px-4 py-3 rounded-lg border-2 border-gray-600 focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-indigo-300 font-black mb-2">💰 Jumlah Pinjaman (Rp)</label>
                    <input type="number" name="jumlah" id="jumlah" step="1000" required class="w-full bg-gray-700 text-white px-4 py-3 rounded-lg border-2 border-gray-600 focus:outline-none focus:border-indigo-500" placeholder="100000">
                </div>

                <div>
                    <label class="block text-indigo-300 font-black mb-2">📝 Alasan Pinjaman</label>
                    <textarea name="alasan" id="alasan" required class="w-full bg-gray-700 text-white px-4 py-3 rounded-lg border-2 border-gray-600 focus:outline-none focus:border-indigo-500 h-24" placeholder="Jelaskan alasan Anda ngutang..."></textarea>
                </div>

                <div id="statusDiv" style="display:none;">
                    <label class="block text-indigo-300 font-black mb-2">📊 Status</label>
                    <select name="status" id="status" class="w-full bg-gray-700 text-white px-4 py-3 rounded-lg border-2 border-gray-600 focus:outline-none focus:border-indigo-500">
                        <option value="Belum Lunas">❌ Belum Lunas</option>
                        <option value="Lunas">✅ Sudah Lunas</option>
                    </select>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit" id="submitBtn" class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-700 hover:to-purple-700 font-black text-lg transition">
                        💾 SIMPAN
                    </button>
                    <button type="button" onclick="closeModal()" class="flex-1 bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 font-black text-lg transition">
                        ❌ BATAL
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const pinjamansData = {!! json_encode($pinjamans ? $pinjamans->keyBy('id') : []) !!};

        function openModal() {
            document.getElementById('modal').classList.remove('hidden');
            document.getElementById('modalTitle').textContent = '➕ TAMBAH PINJAMAN BARU';
            document.getElementById('submitBtn').textContent = '💾 TAMBAH';
            document.getElementById('form').action = '/pinjamans';
            document.getElementById('method').value = 'POST';
            document.getElementById('statusDiv').style.display = 'none';
            document.getElementById('form').reset();
        }

        function editModal(id) {
            const pinjaman = pinjamansData[id];
            document.getElementById('modal').classList.remove('hidden');
            document.getElementById('modalTitle').textContent = '✏️ EDIT PINJAMAN';
            document.getElementById('submitBtn').textContent = '💾 UPDATE';
            document.getElementById('form').action = `/pinjamans/${id}`;
            document.getElementById('method').value = 'PUT';
            document.getElementById('nama_peminjam').value = pinjaman.nama_peminjam;
            document.getElementById('jumlah').value = pinjaman.jumlah;
            document.getElementById('alasan').value = pinjaman.alasan;
            document.getElementById('status').value = pinjaman.status;
            document.getElementById('statusDiv').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('modal').classList.add('hidden');
        }

        setTimeout(() => {
            const toast = document.getElementById('toast');
            if (toast) toast.remove();
        }, 4000);
    </script>
</body>
</html>

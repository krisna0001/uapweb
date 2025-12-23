<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class PinjamanController extends Controller
{
    public function dashboard()
    {
        $userId = auth()->id();

        if (!$userId) {
            return redirect('/login')->with('error', 'Sesi tidak valid/kadaluarsa. Login ulang.');
        }

        $pinjamans = Pinjaman::where('user_id', $userId)->latest()->get();
        
        return view('dashboard.index', compact('pinjamans'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_peminjam' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:10000',
            'alasan' => 'required|string|min:10',
        ]);

        if($validator->fails()){
            return back()->withErrors($validator)->withInput();
        }

        Pinjaman::create([
            'user_id' => auth()->id(),
            'nama_peminjam' => $request->nama_peminjam,
            'jumlah' => $request->jumlah,
            'alasan' => $request->alasan,
            'status' => 'Belum Lunas'
        ]);

        return back()->with('success', '✅ Berhasil mencatat hutang baru!');
    }

    public function update(Request $request, $id)
    {
        $pinjaman = Pinjaman::find($id);

        if(!$pinjaman || $pinjaman->user_id != auth()->id()){
            return back()->with('error', '❌ Akses ditolak!');
        }

        $pinjaman->update([
            'nama_peminjam' => $request->nama_peminjam,
            'jumlah' => $request->jumlah,
            'alasan' => $request->alasan,
            'status' => $request->status
        ]);

        return back()->with('success', '✅ Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pinjaman = Pinjaman::find($id);

        if(!$pinjaman || $pinjaman->user_id != auth()->id()){
            return back()->with('error', '❌ Gagal menghapus!');
        }

        $pinjaman->delete();
        return back()->with('success', '🗑️ Data berhasil dihapus!');
    }
}
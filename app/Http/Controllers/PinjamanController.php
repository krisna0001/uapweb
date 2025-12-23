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
        $userId = Auth::id();

        if (!$userId) {
            return redirect('/login')->with('error', 'Gagal memuat profil. Login ulang.');
        }

        $pinjamans = Pinjaman::where('user_id', $userId)->latest()->get();
        
        return view('dashboard.index', compact('pinjamans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_peminjam' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:10000',
            'alasan' => 'required|string|min:10',
        ]);

        Pinjaman::create([
            'user_id' => Auth::id(),
            'nama_peminjam' => $request->nama_peminjam,
            'jumlah' => $request->jumlah,
            'alasan' => $request->alasan,
            'status' => 'Belum Lunas'
        ]);

        return back()->with('success', 'Data berhasil disimpan!');
    }
    
    public function update(Request $request, $id) {
        $pinjaman = Pinjaman::findOrFail($id);
        if($pinjaman->user_id != Auth::id()) return back()->with('error', 'Unauthorized');
        $pinjaman->update($request->all());
        return back()->with('success', 'Updated!');
    }
    
    public function destroy($id) {
        $pinjaman = Pinjaman::findOrFail($id);
        if($pinjaman->user_id != Auth::id()) return back()->with('error', 'Unauthorized');
        $pinjaman->delete();
        return back()->with('success', 'Deleted!');
    }
}
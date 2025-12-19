<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PinjamanController extends Controller
{
    public function dashboard()
    {
        $pinjamans = auth()->user()->pinjamans ?? collect();
        return view('dashboard.index', compact('pinjamans'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_peminjam' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:10000',
            'alasan' => 'required|string|min:10',
        ], [
            'nama_peminjam.required' => 'Nama peminjam harus diisi!',
            'jumlah.required' => 'Jumlah pinjaman harus diisi!',
            'jumlah.min' => 'Jumlah minimal Rp 10.000!',
            'alasan.required' => 'Alasan pinjaman harus diisi!',
            'alasan.min' => 'Alasan minimal 10 karakter!',
        ]);

        if($validator->fails()){
            return back()->withErrors($validator)->withInput();
        }

        auth()->user()->pinjamans()->create($request->all());

        return back()->with('success', '✅ Pinjaman berhasil ditambahkan! Selamat ngutang! 💰');
    }

    public function update(Request $request, $id)
    {
        $pinjaman = Pinjaman::find($id);

        if(!$pinjaman || $pinjaman->user_id !== auth()->user()->id){
            return back()->with('error', '❌ Pinjaman tidak ditemukan!');
        }

        $validator = Validator::make($request->all(), [
            'nama_peminjam' => 'string|max:255',
            'jumlah' => 'numeric|min:10000',
            'alasan' => 'string|min:10',
            'status' => 'in:Belum Lunas,Lunas',
        ]);

        if($validator->fails()){
            return back()->withErrors($validator)->withInput();
        }

        $pinjaman->update($request->all());

        return back()->with('success', '✅ Pinjaman berhasil diperbarui! Keep ngutang! 💸');
    }

    public function destroy($id)
    {
        $pinjaman = Pinjaman::find($id);

        if(!$pinjaman || $pinjaman->user_id !== auth()->user()->id){
            return back()->with('error', '❌ Pinjaman tidak ditemukan!');
        }

        $pinjaman->delete();

        return back()->with('success', '🗑️ Pinjaman berhasil dihapus! (Tapi hutangnya tetap harus dibayar! 😅)');
    }
}

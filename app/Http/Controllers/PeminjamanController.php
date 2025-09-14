<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['user', 'barang'])->get();
        $user = Auth::user();
        return view('Book.peminjamanBuku', compact('peminjaman', 'user'));
    }

    public function create()
    {
        $barang = Barang::all();
        $user = Auth::user();
        $peminjaman = Peminjaman::with(['user', 'barang'])->get(); // ✅ Tambahkan ini

        return view('peminjaman.create', compact('barang', 'user', 'peminjaman'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|exists:barang,id',
            'tanggal_pinjam' => 'required|date',
        ]);

        Peminjaman::create([
            'id_user' => Auth::id(), // pengguna yang login
            'id_barang' => $request->id_barang,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'status' => 'dipinjam',
        ]);

        return redirect()->route('Book.peminjamanBuku')->with('success', 'Peminjaman berhasil ditambahkan.');
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status === 'dipinjam') {
            $peminjaman->status = 'dikembalikan';
            $peminjaman->tanggal_kembali = Carbon::today();
            $peminjaman->save();

            return redirect()->route('Book.peminjamanBuku')->with('success', 'Barang berhasil dikembalikan.');
        }

        return redirect()->route('Book.peminjamanBuku')->with('error', 'Barang sudah dikembalikan sebelumnya.');
    }
}

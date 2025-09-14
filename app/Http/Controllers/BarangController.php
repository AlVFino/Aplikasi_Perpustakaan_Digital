<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::all();
        $user = auth()->user();
        return view('Book.pendataanBuku', compact('barang', 'user'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        
         
        
        $validated = $request->validate([
            'kode_barang' => 'required|unique:barang',
            'nama_barang' => 'required',
            'penulis' => 'nullable',
            'penerbit' => 'nullable',
            'tahun_terbit' => 'nullable|digits:4|integer|min:1000|max:' . date('Y'),
            'stok' => 'required|integer|min:0',
        ]);

        Barang::create($validated);

        return redirect()->route('pendataanBuku')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|unique:barang,kode_barang,' . $barang->id,
            'nama_barang' => 'required',
            'penulis' => 'nullable',
            'penerbit' => 'nullable',
            'tahun_terbit' => 'nullable|digits:4|integer|min:1000|max:' . date('Y'),
            'stok' => 'required|integer|min:0',
        ]);

        $barang->update($validated);

        return redirect()->route('pendataanBuku')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('pendataanBuku')->with('success', 'Buku berhasil dihapus.');
    }

        public function laporan()
    {
        // Ambil semua data barang/buku
        $barang = Barang::all();

        // Kirim data ke view laporan
        $pdf = Pdf::loadView('laporan.buku', compact('barang'));

        // Download file PDF dengan nama laporan-buku.pdf
        return $pdf->download('laporan-Pendataan-Buku.pdf');
    }
}

<div class="mb-3">
    <label class="form-label">Kode Buku</label>
    <input type="text" name="kode_barang" class="form-control"
        value="{{ old('kode_barang', $barang->kode_barang ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Nama Buku</label>
    <input type="text" name="nama_barang" class="form-control"
        value="{{ old('nama_barang', $barang->nama_barang ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Penulis</label>
    <input type="text" name="penulis" class="form-control"
        value="{{ old('penulis', $barang->penulis ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Penerbit</label>
    <input type="text" name="penerbit" class="form-control"
        value="{{ old('penerbit', $barang->penerbit ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Tahun Terbit</label>
    <input type="number" name="tahun_terbit" class="form-control"
        min="1000" max="{{ date('Y') }}" placeholder="Masukkan tahun terbit (YYYY)"
        value="{{ old('tahun_terbit', $barang->tahun_terbit ?? '') }}">
</div>

<div class="mb-4">
    <label class="form-label">Stok</label>
    <input type="number" name="stok" class="form-control"
        value="{{ old('stok', $barang->stok ?? 0) }}">
</div>

<div class="d-flex justify-content-between">
    <a href="{{ route('Book.pendataanBuku') }}" class="btn btn-secondary">⬅️ Batal</a>
    <button type="submit" class="btn btn-primary">{{ $submit }}</button>
</div>

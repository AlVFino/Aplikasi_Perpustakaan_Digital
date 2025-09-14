@extends('Template.layout')

@section('content')
<style>
    .card-form {
        background: white;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        padding: 30px;
        max-width: 600px;
        margin: auto;
    }

    .form-label {
        font-weight: 600;
        color: #343a40;
    }

    .form-control {
        border-radius: 10px;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .form-control:focus {
        border-color: #198754;
        box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
    }

    h2 {
        font-weight: 700;
        color: #333;
        margin-bottom: 30px;
        text-align: center;
    }

    .btn-success {
        border-radius: 30px;
        padding: 10px 20px;
        font-weight: 600;
    }

    .btn-secondary {
        border-radius: 30px;
        padding: 10px 20px;
        font-weight: 600;
    }

    .alert-danger {
        border-radius: 12px;
        background-color: #f8d7da;
        color: #842029;
        border: none;
        box-shadow: 0 4px 10px rgba(220, 53, 69, 0.2);
    }
</style>

<div class="container mt-5">
    <div class="card-form">
        <h2>Form Tambah Peminjaman</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="id_barang" class="form-label">Pilih Buku</label>
                <select name="id_barang" id="id_barang" class="form-control" required>
                    <option value="">-- Pilih Buku --</option>
                    @foreach($barang as $b)
                        <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" class="form-control" required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('Book.peminjamanBuku') }}" class="btn btn-secondary">⬅️ Kembali</a>
                <button type="submit" class="btn btn-success">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

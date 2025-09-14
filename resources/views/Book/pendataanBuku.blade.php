@extends('Template.layout')

@section('content')
<style>
    /* Sidebar styling */
    .sidebar {
        background: linear-gradient(135deg, #4b6cb7 0%, #182848 100%);
        min-height: 100vh;
        padding: 2rem 1.5rem;
        color: #f0f0f0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .sidebar h4 {
        font-weight: 700;
        letter-spacing: 1.2px;
        margin-bottom: 2rem;
    }
    .sidebar .btn {
        border-radius: 8px;
        font-weight: 600;
        padding: 10px 15px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        text-align: left;
    }
    .sidebar .btn:hover {
        background-color: #ffcc00 !important;
        color: #182848 !important;
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(255,204,0,0.6);
    }
    /* Specific button colors */
    .btn-warning {
        background-color: #ffcc00;
        color: #182848;
        border: none;
    }
    .btn-secondary {
        background-color: #3a3f5c;
        color: #e0e0e0;
        border: none;
    }
    .btn-success {
        background-color: #27ae60;
        color: white;
        border: none;
    }

    /* Content styling */
    .content-area {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        padding: 3rem;
        background-color: #f8f9fa;
        min-height: 100vh;
    }
    .content-area h2 {
        font-weight: 700;
        margin-bottom: 1rem;
        color: #333;
    }
    .content-card {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    .content-area p {
        font-size: 1.1rem;
        color: #555;
    }

    /* Responsive tweaks */
    @media (max-width: 767px) {
        .sidebar {
            min-height: auto;
            padding: 1rem;
        }
        .content-area {
            padding: 1.5rem;
        }
    }

    h2 {
        font-weight: 700;
        color: #343a40;
        margin-bottom: 1.5rem;
    }

    .btn {
        font-weight: 600;
        border-radius: 30px;
        padding: 0.45rem 1.2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }

    .btn-success {
        background-color: #198754;
        border: none;
    }

    .btn-success:hover {
        background-color: #157347;
        box-shadow: 0 6px 18px rgba(21, 115, 71, 0.4);
    }

    .btn-dark {
        background-color: #343a40;
        border: none;
    }

    .btn-dark:hover {
        background-color: #23272b;
        box-shadow: 0 6px 18px rgba(52, 58, 64, 0.4);
    }

    .btn-warning, .btn-danger {
        border-radius: 20px;
        padding: 5px 12px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .btn-warning:hover {
        background-color: #e0a800;
        color: white;
    }

    .btn-danger:hover {
        background-color: #c82333;
        color: white;
    }

    .alert-success {
        border-radius: 12px;
        background-color: #d1e7dd;
        color: #0f5132;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.2);
    }

    table.table {
        background-color: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
    }

    table.table thead {
        background-color: #764ba2;
        color: white;
    }

    table.table thead th {
        text-align: center;
        padding: 14px 20px;
        font-size: 0.9rem;
        letter-spacing: 0.5px;
        vertical-align: middle;
    }

    table.table tbody td {
        vertical-align: middle;
        text-align: center;
        padding: 12px 16px;
        font-size: 0.9rem;
        color: #4a4a4a;
        background-color: #f9f9f9;
        transition: background-color 0.3s ease;
    }

    table.table tbody tr:hover td {
        background-color: #e0e7ff;
    }
</style>


<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar">
            <h4>Dashboard</h4>
            <div class="d-flex flex-column gap-3">
                <a href="{{ route('index') }}" class="btn btn-secondary">Dashboard</a>
                @if($user->role === 'administrator')
                    <a href="{{ route('pendataanBuku') }}" class="btn btn-warning">📚 Pendataan Buku</a>
                    <a href="{{ route('AddUser') }}" class="btn btn-secondary">👤 ADD Users</a>
                @elseif($user->role === 'petugas')
                    <a href="{{ route('pendataanBuku') }}" class="btn btn-warning">📚 Pendataan Buku</a>
                @elseif($user->role === 'peminjam')
                    <a href="{{ route('Book.peminjamanBuku') }}" class="btn btn-success">📖 Pinjam Buku</a>
                @endif
            </div>
        </div>

        <!-- Content -->
        <div class="col-md-9 col-lg-10 container mt-4">
            <h2>Daftar Buku</h2>
            
            <div class="mb-3 d-flex justify-content-between">
                <a href="{{ route('barang.create') }}" class="btn btn-success">➕ Tambah Buku</a>
                <a href="{{ route('laporan.buku') }}" target="_blank" class="btn btn-dark">📄 Generate Laporan</a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($barang as $buku)
                        <tr>
                            <td>{{ $buku->kode_barang }}</td>
                            <td>{{ $buku->nama_barang }}</td>
                            <td>{{ $buku->penulis }}</td>
                            <td>{{ $buku->penerbit }}</td>
                            <td>{{ $buku->tahun_terbit }}</td>
                            <td>{{ $buku->stok }}</td>
                            <td>
                                <a href="{{ route('barang.edit', $buku->id) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
                                <form action="{{ route('barang.destroy', $buku->id) }}" method="POST" style="display:inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Hapus buku ini?')" class="btn btn-danger btn-sm">🗑️ Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


    </div>
</div>
@endsection


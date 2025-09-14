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
    

    .content-container {
        background: #fff;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }

    table.table {
        border-collapse: separate !important;
        border-spacing: 0 10px;
    }

    table.table thead tr th {
        background-color: #4f46e5;
        color: white;
        border: none;
        padding: 12px 15px;
        font-weight: 600;
        text-align: center;
        border-radius: 8px 8px 0 0;
    }

    table.table tbody tr {
        background-color: #f8f9fa;
        border-radius: 10px;
        transition: background-color 0.3s ease;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    table.table tbody tr:hover {
        background-color: #e0e7ff;
    }

    table.table tbody tr td {
        padding: 12px 15px;
        vertical-align: middle;
        text-align: center;
        border: none;
    }

    .btn-primary {
        background-color: #4f46e5;
        border: none;
        font-weight: 600;
        border-radius: 25px;
        padding: 0.5rem 1.5rem;
        box-shadow: 0 4px 10px rgba(79,70,229,0.3);
        transition: background-color 0.3s ease;
    }
    .btn-primary:hover {
        background-color: #4338ca;
    }

    .btn-success {
        border-radius: 20px;
        padding: 0.25rem 0.8rem;
        font-size: 0.85rem;
        box-shadow: 0 3px 8px rgba(25,135,84,0.4);
        transition: background-color 0.3s ease;
    }
    .btn-success:hover {
        background-color: #198754cc;
    }

    .alert-success {
        display: flex;
        align-items: center;
        background-color: #d1e7dd;
        color: #0f5132;
        border-radius: 8px;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 3px 10px rgba(13,110,253,0.1);
        animation: fadeIn 0.8s ease forwards;
    }

    .alert-success svg {
        margin-right: 0.8rem;
        width: 24px;
        height: 24px;
        fill: #0f5132;
    }

    @keyframes fadeIn {
        from {opacity: 0;}
        to {opacity: 1;}
    }

</style>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar">
            <h4>Dashboard</h4>
            <div class="d-flex flex-column gap-3">
                <a href="{{ route('index') }}" class="btn btn-success">Dashboard</a>
                @if($user->role === 'administrator')
                    <a href="{{ route('pendataanBuku') }}" class="btn btn-secondary">📚 Pendataan Buku</a>
                    <a href="{{ route('AddUser') }}" class="btn btn-secondary">👤 ADD Users</a>
                @elseif($user->role === 'petugas')
                    <a href="{{ route('pendataanBuku') }}" class="btn btn-secondary">📚 Pendataan Buku</a>
                @elseif($user->role === 'peminjam')
                    <a href="{{ route('Book.peminjamanBuku') }}" class="btn btn-warning">📖 Pinjam Buku</a>
                @endif
            </div>
        </div>

        <!-- Content -->
        <div class="col-md-9 col-lg-10 container mt-4 content-container">
            <h2 class="mb-4">Data Peminjaman</h2>

            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary mb-4">
                <i class="bi bi-plus-lg"></i> Tambah Peminjaman
            </a>

            @if(session('success'))
                <div class="alert alert-success">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-check-circle" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14zM6.97 10.03a.75.75 0 0 1-1.06-1.06L7.47 7.41l-1.06-1.06a.75.75 0 1 1 1.06-1.06L8.53 6.35l2.5-2.5a.75.75 0 1 1 1.06 1.06L9.06 7.41l1.06 1.06a.75.75 0 0 1-1.06 1.06L8.53 8.47l-1.56 1.56z"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <table class="table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Barang</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjaman as $item)
                        <tr>
                            <td>{{ $item->user->name }}</td>
                            <td>{{ $item->barang->nama_barang }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</td>
                            <td>{{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') : '-' }}</td>
                            <td>
                                {{ ucfirst($item->status) }}
                                @if($item->status === 'dipinjam')
                                    <form action="{{ route('peminjaman.kembalikan', $item->id_peminjaman) }}" method="POST" style="display:inline-block; margin-left: 10px;">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-success" onclick="return confirm('Kembalikan buku ini?')">
                                            <i class="bi bi-arrow-counterclockwise"></i> Kembalikan
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


    </div>
</div>
@endsection

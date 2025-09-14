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
</style>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar">
            <h4>Dashboard</h4>
            <div class="d-flex flex-column gap-3">
                <a href="{{ route('index') }}" class="btn btn-warning">Dashboard</a>
                @if($user->role === 'administrator')
                    <a href="{{ route('pendataanBuku') }}" class="btn btn-secondary">📚 Pendataan Buku</a>
                    <a href="{{ route('AddUser') }}" class="btn btn-secondary">👤 ADD Users</a>
                @elseif($user->role === 'petugas')
                    <a href="{{ route('pendataanBuku') }}" class="btn btn-secondary">📚 Pendataan Buku</a>
                @elseif($user->role === 'peminjam')
                    <a href="{{ route('Book.peminjamanBuku') }}" class="btn btn-success">📖 Pinjam Buku</a>
                @endif
            </div>
        </div>

        <!-- Content -->
        <div class="col-md-9 col-lg-10 content-area">
            
            <h2 class="mb-4">Selamat Datang, {{ $user->name }}</h2>

            <div class="card shadow-sm rounded-4 p-4" style="background: #f9fafb; border-left: 6px solid #4f46e5;">
                <h3 class="mb-3" style="color: #4f46e5; font-weight: 700;">
                    📚 Tentang Aplikasi Perpustakaan Digital
                </h3>
                <p style="font-size: 1.1rem; color: #333;">
                    Aplikasi Perpustakaan Digital ini dibuat untuk memudahkan pengelolaan perpustakaan dengan sistem yang modern dan terintegrasi.
                    Kamu bisa melakukan pendataan buku, mengelola pengguna, serta proses peminjaman dan pengembalian buku secara cepat dan transparan.
                </p>
                <p style="font-size: 1rem; color: #555;">
                    Dengan fitur notifikasi otomatis, aplikasi ini juga membantu mengingatkan peminjam untuk mengembalikan buku tepat waktu,
                    sehingga pengelolaan perpustakaan menjadi lebih efektif dan efisien.
                </p>
                <p style="font-size: 1rem; color: #555; font-style: italic;">
                    Selamat menggunakan aplikasi ini, semoga dapat meningkatkan pengalaman membaca dan pengelolaan perpustakaan Anda!
                </p>
            </div>
        </div>

    </div>
</div>
@endsection

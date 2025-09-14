<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Barang;



class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('index', compact('user'));
    }

    public function pendataanBuku()
    {
        $user = Auth::user();
           $barang = Barang::all(); // Ambil user yang sedang login
        return view('Book.pendataanBuku', compact('user', 'barang')); // Kirim ke view
    }
}

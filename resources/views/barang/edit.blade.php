@extends('Template.layout')

@section('content')
<style>
    .card-form {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        padding: 35px;
        max-width: 650px;
        margin: 0 auto;
    }

    h2 {
        font-weight: 700;
        color: #2c3e50;
        text-align: center;
        margin-bottom: 30px;
    }

    .form-label {
        font-weight: 600;
        color: #343a40;
    }

    .form-control {
        border-radius: 10px;
        padding: 10px 15px;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }

    .btn-primary, .btn-secondary {
        border-radius: 30px;
        padding: 10px 20px;
        font-weight: 600;
    }

    .btn-primary {
        background-color: #0d6efd;
        border: none;
    }

    .btn-primary:hover {
        background-color: #0b5ed7;
    }

    .btn-secondary {
        background-color: #6c757d;
        border: none;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
    }

    .alert-danger {
        border-radius: 12px;
        padding: 15px;
    }
</style>


<div class="container mt-4">
    <h2>Edit Buku</h2>

    <form action="{{ route('barang.update', $barang->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('barang.form', ['submit' => 'Update'])
    </form>
</div>
@endsection

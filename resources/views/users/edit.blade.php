@extends('Template.layout')

@section('content')
<style>
    .card-form {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        padding: 35px;
        max-width: 600px;
        margin: 0 auto;
    }

    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
    }

    .form-control {
        border-radius: 10px;
        padding: 10px 14px;
        transition: border 0.3s, box-shadow 0.3s;
    }

    .form-control:focus {
        border-color: #198754;
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
    }

    h2 {
        text-align: center;
        font-weight: 700;
        margin-bottom: 30px;
        color: #2c3e50;
    }

    .btn-success {
        background-color: #198754;
        border: none;
        border-radius: 30px;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-success:hover {
        background-color: #157347;
    }

    .btn-secondary {
        border-radius: 30px;
        padding: 10px 20px;
        font-weight: 600;
    }

    .text-danger {
        font-size: 0.875rem;
        font-weight: 500;
    }
</style>


<div class="container mt-4">
    <h2>Edit User</h2>

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('users.form', ['submit' => 'Update User'])
    </form>
</div>
@endsection

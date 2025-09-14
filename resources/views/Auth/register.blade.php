<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #34d399 0%, #059669 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            width: 350px;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(5, 150, 105, 0.5);
            background: #fff;
            padding: 2.5rem 2rem;
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 45px rgba(5, 150, 105, 0.6);
        }

        h4 {
            font-weight: 700;
            color: #047857;
            letter-spacing: 1px;
            margin-bottom: 1.8rem;
        }

        label {
            font-weight: 600;
            color: #047857;
        }

        input.form-control {
            border-radius: 12px;
            border: 1.5px solid #ccc;
            padding: 0.6rem 1rem;
            font-size: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        input.form-control:focus {
            border-color: #059669;
            box-shadow: 0 0 8px rgba(5, 150, 105, 0.6);
            outline: none;
        }

        button.btn-success {
            background: #059669;
            border: none;
            border-radius: 50px;
            padding: 0.65rem 0;
            font-weight: 700;
            font-size: 1.1rem;
            box-shadow: 0 8px 20px rgba(5, 150, 105, 0.4);
            transition: background 0.3s ease, box-shadow 0.3s ease;
        }
        button.btn-success:hover {
            background: #047857;
            box-shadow: 0 12px 30px rgba(4, 120, 87, 0.7);
        }

        p {
            color: #047857;
        }

        a {
            color: #059669;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        a:hover {
            color: #047857;
            text-decoration: underline;
        }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-sm">
        <h4 class="text-center">Register</h4>
        <form method="POST" action="/register">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input id="name" type="text" name="name" class="form-control" required />
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" name="email" class="form-control" required />
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" name="password" class="form-control" required />
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required />
            </div>
            <button type="submit" class="btn btn-success w-100">Register</button>
        </form>
        <p class="mt-3 text-center">
            Sudah punya akun? <a href="/login">Login</a>
        </p>
    </div>
</body>
</html>

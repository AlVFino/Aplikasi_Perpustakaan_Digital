<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            width: 350px;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.5);
            background: #fff;
            padding: 2.5rem 2rem;
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 45px rgba(102, 126, 234, 0.6);
        }

        h4 {
            font-weight: 700;
            color: #4b0082;
            letter-spacing: 1px;
            margin-bottom: 1.8rem;
        }

        label {
            font-weight: 600;
            color: #4b0082;
        }

        input.form-control {
            border-radius: 12px;
            border: 1.5px solid #ccc;
            padding: 0.6rem 1rem;
            font-size: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        input.form-control:focus {
            border-color: #764ba2;
            box-shadow: 0 0 8px rgba(118, 75, 162, 0.6);
            outline: none;
        }

        button.btn-primary {
            background: #764ba2;
            border: none;
            border-radius: 50px;
            padding: 0.65rem 0;
            font-weight: 700;
            font-size: 1.1rem;
            box-shadow: 0 8px 20px rgba(118, 75, 162, 0.4);
            transition: background 0.3s ease, box-shadow 0.3s ease;
        }
        button.btn-primary:hover {
            background: #5a3677;
            box-shadow: 0 12px 30px rgba(90, 54, 119, 0.7);
        }

        p {
            color: #4b0082;
        }

        a {
            color: #764ba2;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        a:hover {
            color: #5a3677;
            text-decoration: underline;
        }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-sm">
        <h4 class="text-center">Login</h4>
        <form method="POST" action="/login">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" name="email" class="form-control" required autofocus />
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" name="password" class="form-control" required />
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
        <p class="mt-3 text-center">
            Belum punya akun? <a href="/register">Register</a>
        </p>
    </div>
</body>
</html>

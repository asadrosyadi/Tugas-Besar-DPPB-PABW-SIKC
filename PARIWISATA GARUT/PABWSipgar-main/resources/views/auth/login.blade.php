<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - Sipgar</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #1abc9c, #3498db);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        .form-header h2 {
            font-weight: 700;
            color: #2c3e50;
        }

        .form-header p {
            color: #7f8c8d;
            margin-bottom: 25px;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px 14px;
        }

        .alert-error {
            background: #fdecea;
            color: #c0392b;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1abc9c, #16a085);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            margin-top: 20px;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .divider {
            text-align: center;
            margin: 25px 0;
            color: #7f8c8d;
        }

        .register-link {
            text-align: center;
        }

        .register-link a {
            color: #16a085;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="login-container">

    <div class="form-header text-center">
        <h2>Selamat Datang</h2>
        <p>Masuk untuk mulai menjelajahi wisata Garut</p>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $error)
                <p class="mb-1">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-4">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">
            Masuk
        </button>
    </form>

    <div class="divider">atau</div>

    <div class="register-link">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar Sekarang</a>
    </div>

</div>

</body>
</html>

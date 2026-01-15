<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Register - Sipgar</title>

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
            padding: 50px;
        }

        .register-container {
            background: #ffffff;
            width: 100%;
            max-width: 520px;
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

        .role-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .role-option {
            position: relative;
        }

        .role-option input {
            display: none;
        }

        .role-option label {
            display: block;
            padding: 15px;
            border-radius: 12px;
            border: 2px solid #e0e0e0;
            text-align: center;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .role-option input:checked + label {
            border-color: #1abc9c;
            background: #e8f8f5;
            color: #16a085;
            font-weight: 600;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1abc9c, #16a085);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            margin-top: 25px;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .divider {
            text-align: center;
            margin: 25px 0;
            color: #7f8c8d;
        }

        .login-link {
            text-align: center;
        }

        .login-link a {
            color: #16a085;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="register-container">

    <div class="form-header text-center">
        <h2>Buat Akun Baru</h2>
        <p>Mulai jelajahi wisata, penginapan, dan tour guide di Garut</p>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $error)
                <p class="mb-1">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Nomor Telepon</label>
            <input type="text" name="phone" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-4">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <label class="mb-2 fw-semibold">Daftar sebagai</label>
        <div class="role-selector mb-3">
            <div class="role-option">
                <input type="radio" name="role" value="pengunjung" id="pengunjung">
                <label for="pengunjung">Pengunjung</label>
            </div>
            <div class="role-option">
                <input type="radio" name="role" value="penyedia_wisata" id="penyediaWisata">
                <label for="penyediaWisata">Penyedia Wisata</label>
            </div>
            <div class="role-option">
                <input type="radio" name="role" value="penyedia_penginapan" id="penyediaPenginapan">
                <label for="penyediaPenginapan">Penyedia Penginapan</label>
            </div>
            <div class="role-option">
                <input type="radio" name="role" value="tour_guide" id="tourGuide">
                <label for="tourGuide">Tour Guide</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            Daftar Sekarang
        </button>
    </form>

    <div class="divider">atau</div>

    <div class="login-link">
        Sudah punya akun?
        <a href="{{ route('login') }}">Masuk</a>
    </div>

</div>

</body>
</html>

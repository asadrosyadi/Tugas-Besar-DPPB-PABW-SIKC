@include('layout.header')

<style>
    /* Reset & Latar Belakang Utama Putih */
    body {
        margin: 0;
        padding: 0;
        background-color: #ffffff; 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Memasukkan konten ke tengah layar */
    .auth-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    /* Desain Card */
    .auth-card {
        width: 100%;
        max-width: 450px;
        background-color: #ffffff;
        padding: 40px;
        border-radius: 20px;
        /* Shadow halus untuk efek card */
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        border: 1px solid #f0f0f0;
    }

    /* Bagian Header Form (Sekarang Rata Kiri) */
    .auth-card h1 {
        color: #F2B377;
        font-size: 32px;
        margin-bottom: 10px;
        font-weight: bold;
        text-align: left; /* Berada di kiri */
    }

    .auth-card .sub-text {
        color: #888;
        font-size: 14px;
        margin-bottom: 30px;
        line-height: 1.5;
        text-align: left; /* Berada di kiri */
    }

    /* Alert Status */
    .alert-status {
        background-color: #f0fdf4;
        color: #16a34a;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 25px;
        font-size: 14px;
        border: 1px solid #dcfce7;
    }

    /* Alert Error */
    .alert-danger {
        background-color: #fef2f2;
        color: #dc2626;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 25px;
        font-size: 13px;
        border: 1px solid #fee2e2;
    }

    .form-group {
        margin-bottom: 20px;
    }

    /* Input Style (Teks input tetap di kiri untuk kemudahan membaca) */
    .form-group input {
        width: 100%;
        padding: 16px 20px;
        border: 1.5px solid #eee;
        border-radius: 12px;
        background-color: #f9f9f9;
        box-sizing: border-box;
        font-size: 15px;
        color: #333;
        outline: none;
        transition: 0.3s;
        text-align: left;
    }

    .form-group input:focus {
        border-color: #F2B377;
        background-color: #fff;
    }

    /* Tombol Kirim */
    .btn-submit {
        width: 100%;
        padding: 16px;
        background-color: #F2B377;
        border: none;
        border-radius: 12px;
        color: white;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
        margin-bottom: 25px;
    }

    .btn-submit:hover {
        background-color: #e59e5d;
    }

    /* Link Kembali (Center agar seimbang di bawah tombol) */
    .back-to-login-wrapper {
        text-align: center;
    }

    .back-to-login {
        display: inline-block;
        text-decoration: none;
        color: #F2B377;
        font-weight: 600;
        font-size: 14px;
    }

    .back-to-login:hover {
        text-decoration: underline;
    }
</style>

<div class="auth-wrapper">
    <div class="auth-card">
        <h1>Lupa Password</h1>
        <p class="sub-text">Masukkan email anda untuk reset password</p>

        @if (session('status'))
            <div class="alert-status">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="form-group">
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan Email" required autofocus>
            </div>

            <button type="submit" class="btn-submit">
                Kirim
            </button>
        </form>

        <div class="back-to-login-wrapper">
            <a href="{{ route('login') }}" class="back-to-login">
                Kembali ke halaman Login
            </a>
        </div>
    </div>
</div>

@include('layout.footer')
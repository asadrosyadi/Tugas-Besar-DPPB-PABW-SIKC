@include('layout.header')

<style>
    /* Reset & Background Utama Putih */
    body {
        margin: 0;
        padding: 0;
        background-color: #ffffff; /* Latar belakang putih bersih */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Membuat konten ke tengah layar secara vertikal & horizontal */
    .auth-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    .auth-container {
        width: 100%;
        max-width: 400px;
        display: flex;
        flex-direction: column;
        border-radius: 30px; /* Memberikan lengkungan di semua sisi card */
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1); /* Shadow agar card terlihat melayang */
    }

    /* Bagian Atas (Orange) Tetap Ada di Dalam Card */
    .header-section {
        background-color: #F2B377;
        padding: 40px 30px;
        color: white;
        text-align: left;
    }

    .header-section h1 {
        font-size: 36px;
        margin: 0;
        font-weight: bold;
    }

    .header-section .welcome-text {
        font-size: 18px;
        margin: 5px 0;
        opacity: 0.9;
    }

    .header-section .sub-text {
        font-size: 13px;
        margin-top: 10px;
        opacity: 0.8;
    }

    /* Bagian Form (Krem Terang) */
    .form-section {
        background-color: #FFF9F1;
        padding: 40px 30px;
    }

    .form-section h2 {
        color: #E6A36A;
        font-size: 28px;
        margin-top: 0;
        margin-bottom: 25px;
        font-weight: bold;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #A0A0A0;
        margin-bottom: 8px;
        font-size: 14px;
        margin-left: 10px;
    }

    .form-group input {
        width: 100%;
        padding: 14px 20px;
        border: 1px solid #f2f2f2;
        border-radius: 30px;
        background-color: white;
        box-sizing: border-box;
        font-size: 15px;
        color: #555;
        outline: none;
    }

    .form-group input:focus {
        border-color: #F2B377;
    }

    /* Link Lupa Password */
    .forgot-password {
        text-align: right;
        margin-top: -10px;
        margin-bottom: 25px;
    }

    .forgot-password a {
        color: #E6A36A;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
    }

    /* Tombol Login */
    .btn-login {
        width: 100%;
        padding: 14px;
        background-color: #F2B377;
        border: none;
        border-radius: 30px;
        color: white;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-login:hover {
        background-color: #e59e5d;
    }

    /* Footer link */
    .register-footer {
        text-align: center;
        margin-top: 25px;
        color: #888;
        font-size: 14px;
    }

    .register-footer a {
        color: #F2B377;
        text-decoration: none;
        font-weight: bold;
    }

    /* Error Alert */
    .alert-danger {
        background-color: #fee2e2;
        color: #b91c1c;
        padding: 12px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
    }
    
    ul { margin: 0; padding-left: 20px; }
</style>

<div class="auth-wrapper">
    <div class="auth-container">
        <div class="header-section">
            <h1>Hello!</h1>
            <p class="welcome-text">Welcome to JASTY</p>
        </div>

        <div class="form-section">
            <h2>Login</h2>

            @if($errors->any())
                <div class="alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/login') }}" method="post">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan Email" required autofocus>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan Password" required>
                </div>

                <div class="forgot-password">
                    <a href="{{ route('password.request') }}">Lupa password?</a>
                </div>

                <button type="submit" class="btn-login">Login</button>
            </form>

            <div class="register-footer">
                Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
            </div>
        </div>
    </div>
</div>

@include('layout.footer')
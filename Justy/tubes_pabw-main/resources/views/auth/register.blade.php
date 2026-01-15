@include('layout.header')

<style>
    body {
        margin: 0;
        padding: 0;
        background-color: #ffffff; 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .auth-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 40px 20px; 
    }

    .auth-container {
        width: 100%;
        max-width: 450px;
        display: flex;
        flex-direction: column;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .header-section {
        background-color: #F2B377;
        padding: 40px 30px;
        color: white;
    }

    .header-section h1 {
        font-size: 36px;
        margin: 0;
        font-weight: bold;
    }

    .header-section .sub-text {
        font-size: 14px;
        margin-top: 10px;
        opacity: 0.9;
    }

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
        margin-bottom: 15px; 
    }

    .form-group label {
        display: block;
        color: #A0A0A0;
        margin-bottom: 5px;
        font-size: 13px;
        margin-left: 10px;
    }

    .form-group input {
        width: 100%;
        padding: 12px 20px;
        border: 1px solid #f2f2f2;
        border-radius: 30px;
        background-color: white;
        box-sizing: border-box;
        font-size: 14px;
        color: #555;
        outline: none;
    }

    .form-group input:focus {
        border-color: #F2B377;
    }

    /* Tombol Register */
    .btn-register {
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
        margin-top: 10px;
    }

    .btn-register:hover {
        background-color: #e59e5d;
    }

    /* Footer link */
    .login-footer {
        text-align: center;
        margin-top: 20px;
        color: #888;
        font-size: 14px;
    }

    .login-footer a {
        color: #F2B377;
        text-decoration: none;
        font-weight: bold;
    }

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

        <div class="form-section">
            <h2>Registrasi</h2>

            @if($errors->any())
                <div class="alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan Nama" required autofocus>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan Email" required>
                </div>

                <div class="form-group">
                    <label>NIK</label>
                    <input type="text" name="nik" value="{{ old('nik') }}" placeholder="Masukkan NIK" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Buat Password" required autocomplete="new-password">
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
                </div>

                <button type="submit" class="btn-register">Daftar Sekarang</button>
            </form>

            <div class="login-footer">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
            </div>
        </div>
    </div>
</div>

@include('layout.footer')
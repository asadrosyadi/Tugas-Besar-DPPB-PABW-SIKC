@include('layout.header')

<div class="auth-page">
    <div class="auth-card">
        <h1>Login</h1>
        <p style="color:#666; margin-bottom:6px">Masuk untuk melanjutkan ke aplikasi.</p>

        @if($errors->any())
            <div class="errors">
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
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="auth-actions">
                <div><a href="{{ route('password.request') }}" style="font-size:13px; color:#666">Lupa password?</a></div>
                <button type="submit" class="tombol">Masuk</button>
            </div>
        </form>

        <p style="margin-top:12px">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
    </div>
</div>

@include('layout.footer')
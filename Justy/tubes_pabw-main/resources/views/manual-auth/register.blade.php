@include('layout.header')

<div class="auth-page">
    <div class="auth-card">
        <h1>Daftar</h1>
        <p style="color:#666; margin-bottom:6px">Buat akun baru untuk mengakses fitur aplikasi.</p>

        @if($errors->any())
            <div class="errors">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/register') }}" method="post">
            @csrf
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required>
            </div>

            <div class="auth-actions">
                <a href="{{ route('login') }}">Sudah punya akun?</a>
                <button type="submit" class="tombol">Daftar</button>
            </div>
        </form>
    </div>
</div>

@include('layout.footer')
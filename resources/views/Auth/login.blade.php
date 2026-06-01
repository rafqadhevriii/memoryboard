<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MemoryBoard</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="auth-bg-dark login-page">

    <div class="absolute top-16 left-16 polaroid-prop -rotate-6 hidden lg:block w-36 bg-[#f8f1e7]">
        <div class="bg-[#8b5e3c]/10 aspect-square w-full flex items-center justify-center text-xs text-[#8b5e3c]/60">
            Memory
        </div>
    </div>

    <div class="login-note hidden xl:block">
        Simpan cerita yang ingin selalu kamu ingat.
    </div>

    <div class="login-card">

        <div class="pin-deco"></div>

        <div class="login-header">
            <p class="login-label">
                MemoryBoard
            </p>

            <h2 class="login-title">
                Selamat Datang
            </h2>

            <p class="login-subtitle">
                Masuk untuk menyimpan dan melihat kenanganmu.
            </p>
        </div>

        @if(session('success'))
            <div class="login-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="login-form">
            @csrf

            <div class="login-group">
                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    required
                    class="login-input"
                >

                @error('email')
                    <p class="text-red-500 text-xs mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="login-group">
                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                    class="login-input"
                >
            </div>

            <div class="login-options">

                <label class="login-remember">
                    <input type="checkbox" name="remember">
                    <span>Ingat saya</span>
                </label>

                <a href="#" class="login-forgot">
                    Lupa password?
                </a>

            </div>

            <button type="submit" class="login-btn">
                Masuk
            </button>

        </form>

        <div class="login-footer">
            Belum punya akun?
            <a href="{{ route('register') }}">
                Daftar di sini
            </a>
        </div>

    </div>

</body>
</html>

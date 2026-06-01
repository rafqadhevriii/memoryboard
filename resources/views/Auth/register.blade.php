<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - MemoryBoard</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="auth-bg-light login-page">

    <div class="absolute top-16 left-16 polaroid-prop -rotate-6 hidden lg:block w-36 bg-[#f8f1e7]">
        <div class="bg-[#8b5e3c]/10 aspect-square w-full flex items-center justify-center text-xs text-[#8b5e3c]/60">
            Memory
        </div>
    </div>

    <div class="login-note hidden xl:block">
        Mulai simpan cerita yang ingin selalu kamu kenang.
    </div>

    <div class="login-card">

        <div class="pin-deco"></div>

        <div class="login-header">
            <p class="login-label">
                MemoryBoard
            </p>

            <h2 class="login-title">
                Buat Akun Baru
            </h2>

            <p class="login-subtitle">
                Daftar untuk mulai menyimpan kenangan dan cerita berhargamu.
            </p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="login-form">
            @csrf

            <div class="login-group">
                <label>Nama</label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Nama lengkap"
                    required
                    class="login-input"
                >

                @error('name')
                    <p class="text-red-500 text-xs mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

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

                @error('password')
                    <p class="text-red-500 text-xs mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="login-group">
                <label>Konfirmasi Password</label>

                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    required
                    class="login-input"
                >
            </div>

            <button type="submit" class="login-btn">
                Daftar Sekarang
            </button>

        </form>

        <div class="login-footer">
            Sudah punya akun?
            <a href="{{ route('login') }}">
                Masuk di sini
            </a>
        </div>

    </div>

</body>
</html>

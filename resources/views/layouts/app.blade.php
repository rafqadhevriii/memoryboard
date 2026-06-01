<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MemoryBoard - Abadikan Momen Indahmu</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="min-h-screen antialiased font-sans">

    @include('components.navbar', ['categories' => $categories ?? []])

    <main>
        @yield('content')
    </main>

    <footer class="w-full text-center py-8 border-t border-[#eadfce] text-[11px] text-[#9c8a78] font-light mt-20">
        &copy; {{ date('Y') }} MemoryBoard. Diabadikan dengan penuh kehangatan.
    </footer>

</body>
</html>

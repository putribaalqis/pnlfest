<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Autentikasi | PNL FEST')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAF3DC] min-h-screen flex items-center justify-center font-sans antialiased">

    <!-- Container Utama Form -->
    <main class="w-full max-w-md mx-4">
        @yield('content')
    </main>

</body>
</html>
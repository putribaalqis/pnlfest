<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'PNL FEST') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /*! tailwindcss v4.0.7 | MIT License | https://tailwindcss.com */
            </style>
        @endif
    </head>
    <body class="bg-[#FAF3DC] text-[#5C1D18] min-h-screen flex flex-col font-serif">

        <!-- NAVBAR -->
        <header class="w-full py-4 px-6 lg:px-16 flex items-center justify-between bg-[#FAF3DC]">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/logo.png') }}" alt="Logo PNL Fest" class="h-10 w-auto">
            </div>
            
            <div class="flex space-x-6 bg-[#F8F3E9] px-6 py-2 rounded-full shadow-sm">
                <a href="{{ url('/') }}" class="font-serif text-sm font-bold text-[#5C1D18]">Beranda</a>
                <a href="{{ route('jelajahi') }}" class="font-serif text-sm text-[#5C1D18]/70 hover:text-[#5C1D18]">Jelajahi</a>
                <a href="{{ route('tentang') }}" class="font-serif text-sm text-[#5C1D18]/70 hover:text-[#5C1D18]">Tentang</a>
                <a href="{{ route('kontak') }}" class="font-serif text-sm text-[#5C1D18]/70 hover:text-[#5C1D18]">Hubungi Kami</a>
            </div>

            <div class="flex items-center gap-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-[#5C1D18] text-[#FAF3DC] px-5 py-2 rounded-full text-sm font-bold shadow-sm">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-[#5C1D18] text-sm font-bold px-4 py-2 border border-[#5C1D18]/30 rounded-full">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('pilih.role.daftar') }}" class="bg-[#E5A93B] text-white px-5 py-2 rounded-full text-sm font-bold shadow-sm">
                                Daftar
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </header>

        <!-- KONTEN UTAMA BERANDA -->
        <main class="flex-1 w-full max-w-7xl mx-auto px-6 lg:px-16 py-6 space-y-10">
            
            <!-- ✨ SNACKBAR / NOTIFIKASI BERHASIL DAFTAR DENGAN JAVASCRIPT -->
            @if(session('success'))
                <div id="successSnackbar" class="w-full max-w-md mx-auto bg-[#065245] text-[#FAF3DC] border border-[#FAF3DC]/30 px-6 py-3.5 rounded-2xl shadow-lg flex items-center justify-center gap-3 transition-all duration-500 transform opacity-100">
                    <span class="text-lg">🎉</span>
                    <span class="font-serif text-sm font-bold tracking-wide">{{ session('success') }}</span>
                </div>
            @endif

            <!-- BANNER / HEADER SAMBUTAN "Welcome To" -->
            <div class="w-full bg-[#FAF3DC] border border-[#5C1D18]/15 rounded-3xl py-8 px-4 text-center space-y-2 shadow-sm">
                <div class="flex items-center justify-center gap-4 text-[#E5A93B]">
                    <span class="tracking-widest">✦ ───</span>
                    <span class="tracking-widest">─── ✦</span>
                </div>
                <h1 class="text-4xl md:text-6xl font-bold text-[#5C1D18] tracking-wide" style="font-family: serif;">
                    Welcome To
                </h1>
            </div>

            <!-- SEARCH BAR KAPSUL -->
            <div class="w-full flex justify-center">
                <form action="{{ route('jelajahi') }}" method="GET" class="w-full max-w-2xl bg-[#FFF8EE] border border-[#5C1D18]/20 rounded-full shadow-sm flex items-center px-4 py-2">
                    <input type="text" name="search" placeholder="Cari Event : Festival Seni Aneuk Nanggroe" class="w-full bg-transparent border-none outline-none text-sm text-[#5C1D18] px-2 placeholder-[#5C1D18]/50 font-serif">
                    <button type="submit" class="bg-[#5C1D18] text-[#FAF3DC] text-xs font-bold px-6 py-2 rounded-full hover:bg-[#72231C] transition-all">
                        Cari
                    </button>
                </form>
            </div>

            <!-- REKOMENDASI EVENT -->
            <section class="space-y-4">
                <h2 class="text-xl md:text-2xl font-bold text-[#5C1D18]">Rekomendasi Event</h2>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @forelse($recommendations ?? [] as $event)
                        <div class="bg-white rounded-3xl p-3 shadow-md border border-[#5C1D18]/15 flex flex-col justify-between">
                            <div>
                                <div class="rounded-2xl overflow-hidden mb-3">
                                    <img src="{{ $event->banner ? asset('storage/' . $event->banner) : asset('images/pnl.png') }}" alt="{{ $event->nama_event }}" class="w-full h-36 object-cover">
                                </div>
                                <span class="inline-block bg-[#5C1D18] text-[#FAF3DC] text-[10px] font-bold px-3 py-0.5 rounded-full mb-1">
                                    {{ $event->kategori->nama_kategori ?? 'Umum' }}
                                </span>
                                <h3 class="font-bold text-sm text-[#5C1D18] line-clamp-1 mb-1">{{ $event->nama_event }}</h3>
                                <p class="text-[11px] text-[#5C1D18]/80 flex items-center gap-1 mb-1">📅 {{ $event->tanggal_pelaksanaan ?? 'Segera' }}</p>
                                <p class="text-[11px] text-[#5C1D18]/80 flex items-center gap-1">📍 {{ $event->lokasi ?? 'Kampus PNL' }}</p>
                            </div>
                            <div class="pt-4 text-center">
                                <a href="#" class="block w-full bg-[#FAF3DC] border border-[#5C1D18]/20 text-[#5C1D18] text-xs font-bold py-2 rounded-full hover:bg-[#F2E5D5] transition-all">
                                    Lihat Detail →
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-3xl p-3 shadow-md border border-[#5C1D18]/15 flex flex-col justify-between">
                            <div>
                                <div class="rounded-2xl overflow-hidden mb-3">
                                    <img src="{{ asset('images/pnl.png') }}" alt="Event Banner" class="w-full h-36 object-cover">
                                </div>
                                <span class="inline-block bg-[#5C1D18] text-[#FAF3DC] text-[10px] font-bold px-3 py-0.5 rounded-full mb-1">Seni</span>
                                <h3 class="font-bold text-sm text-[#5C1D18] line-clamp-1 mb-1">Festival Seni Aneuk Nanggroe IX</h3>
                                <p class="text-[11px] text-[#5C1D18]/80 flex items-center gap-1 mb-1">📅 2-3 Oktober 2026</p>
                                <p class="text-[11px] text-[#5C1D18]/80 flex items-center gap-1">📍 Auditorium PNL</p>
                            </div>
                            <div class="pt-4 text-center">
                                <a href="#" class="block w-full bg-[#FAF3DC] border border-[#5C1D18]/20 text-[#5C1D18] text-xs font-bold py-2 rounded-full hover:bg-[#F2E5D5] transition-all">
                                    Lihat Detail →
                                </a>
                            </div>
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- GAMBAR BANNER PNL FEST -->
            <div class="w-full overflow-hidden rounded-3xl shadow-md my-6">
                <img src="{{ asset('images/pnl-banner.png') }}" alt="Banner PNL Fest" class="w-full h-auto object-cover max-h-80">
            </div>

            <!-- KATEGORI IKON BULAT -->
            <section class="py-4">
                <div class="flex flex-wrap items-center justify-center gap-6 md:gap-10">
                    <div class="flex flex-col items-center space-y-2">
                        <div class="w-16 h-16 md:w-20 md:h-20 bg-[#5C1D18] text-[#FAF3DC] rounded-full flex items-center justify-center text-2xl font-bold shadow-md">S</div>
                        <span class="text-xs font-bold bg-[#FAF3DC] px-4 py-1 rounded-full border border-[#5C1D18]/20 text-[#5C1D18]">Seni</span>
                    </div>
                    <div class="flex flex-col items-center space-y-2">
                        <div class="w-16 h-16 md:w-20 md:h-20 bg-[#5C1D18] text-[#FAF3DC] rounded-full flex items-center justify-center text-2xl font-bold shadow-md">T</div>
                        <span class="text-xs font-bold bg-[#FAF3DC] px-4 py-1 rounded-full border border-[#5C1D18]/20 text-[#5C1D18]">Talkshow</span>
                    </div>
                    <div class="flex flex-col items-center space-y-2">
                        <div class="w-16 h-16 md:w-20 md:h-20 bg-[#5C1D18] text-[#FAF3DC] rounded-full flex items-center justify-center text-2xl font-bold shadow-md">O</div>
                        <span class="text-xs font-bold bg-[#FAF3DC] px-4 py-1 rounded-full border border-[#5C1D18]/20 text-[#5C1D18]">Olahraga</span>
                    </div>
                    <div class="flex flex-col items-center space-y-2">
                        <div class="w-16 h-16 md:w-20 md:h-20 bg-[#5C1D18] text-[#FAF3DC] rounded-full flex items-center justify-center text-2xl font-bold shadow-md">P</div>
                        <span class="text-xs font-bold bg-[#FAF3DC] px-4 py-1 rounded-full border border-[#5C1D18]/20 text-[#5C1D18]">Pameran</span>
                    </div>
                </div>
            </section>

            <!-- SECTION "Punya Event Sendiri?" -->
            <section class="w-full mt-12">
                <div class="bg-[#065245] rounded-3xl py-10 px-8 md:px-12 flex flex-col md:flex-row items-center justify-between gap-6 shadow-lg">
                    <h2 class="font-serif text-2xl md:text-3xl font-bold text-[#FAF3DC] text-center md:text-left">
                        Punya Event Sendiri?
                    </h2>
                    <a href="{{ route('pilih.role.daftar') }}" class="bg-[#EAA44F] text-[#5C1D18] px-8 py-3 rounded-full text-sm font-serif font-bold hover:opacity-90 transition-opacity shadow-md whitespace-nowrap">
                        Daftarkan Sekarang
                    </a>
                </div>
            </section>

        </main>

        <!-- FOOTER UTAMA -->
        <footer class="w-full bg-[#5C1D18] text-[#FAF3DC] py-10 px-6 lg:px-16 mt-auto">
            <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8 items-start">
                <div>
                    <img src="{{ asset('images/logo.png') }}" alt="PNL FEST Logo" class="h-12 w-auto mb-4 filter brightness-0 invert">
                </div>
                <div>
                    <h4 class="font-bold text-sm mb-3 text-[#FAF3DC]">Tentang Kami</h4>
                    <ul class="space-y-1.5 text-xs text-[#FAF3DC]/80">
                        <li><a href="#" class="hover:underline">Hubungi Kami</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-sm mb-3 text-[#FAF3DC]">Informasi</h4>
                    <ul class="space-y-1.5 text-xs text-[#FAF3DC]/80">
                        <li><a href="#" class="hover:underline">Syarat & Ketentuan</a></li>
                        <li><a href="#" class="hover:underline">Kebijakan dan Privasi</a></li>
                        <li><a href="#" class="hover:underline">FAQ</a></li>
                    </ul>
                </div>
                <div class="flex flex-col justify-between h-full space-y-4">
                    <div>
                        <h4 class="font-bold text-sm mb-3 text-[#FAF3DC]">Kategori</h4>
                        <ul class="space-y-1 text-xs text-[#FAF3DC]/80">
                            <li><a href="#" class="hover:underline">Seni</a></li>
                            <li><a href="#" class="
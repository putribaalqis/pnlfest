@extends('layouts.app')

@section('title', 'Beranda | PNL FEST')

@section('content')

<div class="opacity-0 animate-[fadeIn_0.5s_ease-in-out_forwards]">

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <!-- Snackbar / Alert Sukses Berhasil Daftar -->
    @if(session('success'))
        <div id="snackbar" class="fixed bottom-5 right-5 z-50 bg-emerald-600 text-white px-5 py-3 rounded-xl shadow-xl flex items-center space-x-2 transition-all duration-300 animate-bounce">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            <span class="font-medium text-sm">{{ session('success') }}</span>
        </div>

        <script>
            setTimeout(() => {
                const box = document.getElementById('snackbar');
                if(box) {
                    box.style.opacity = '0';
                    setTimeout(() => box.remove(), 300);
                }
            }, 3000);
        </script>
    @endif

    <!-- 1. BANNER FULL-WIDTH DI PALING ATAS -->
    <section class="w-full mb-6">
        <div class="w-full overflow-hidden shadow-sm">
            <img src="{{ asset('images/selamat.png') }}" alt="Welcome To PNL Fest" class="w-full h-auto max-h-[380px] object-cover block transition-transform duration-700 hover:scale-[1.01]">
        </div>
    </section>

    <!-- Kotak Pencarian Event -->
    <div class="max-w-2xl mx-auto px-6 my-8">
        <form action="{{ route('jelajahi') }}" method="GET" class="flex items-center bg-white border border-[#5C1D18]/30 rounded-full shadow-sm p-1.5 focus-within:ring-2 focus-within:ring-[#5C1D18]/50 transition-all duration-300">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari Event : Festival Seni Aneuk Nanggroe" class="w-full bg-transparent px-4 py-2 text-sm text-gray-700 placeholder-gray-400 focus:outline-none">
            <button type="submit" class="bg-[#5C1D18] hover:opacity-90 active:scale-95 text-[#FAF3DC] font-serif font-bold text-sm px-6 py-2.5 rounded-full transition-all duration-200 whitespace-nowrap shadow-sm">
                Cari
            </button>
        </form>
    </div>

    <!-- CONTAINER UTAMA UNTUK EVENT -->
    <div class="max-w-6xl mx-auto px-6 mb-16">
        @if ($event->isEmpty())
            <p class="text-center py-10 text-gray-500 font-serif">Belum ada event saat ini.</p>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($event as $e)
                    @php
                        $rawPoster = trim((string) ($e->poster ?? $e->gambar ?? $e->banner ?? ''));
                        $cleanPoster = ltrim(str_replace('\\', '/', $rawPoster), '/');

                        if (str_starts_with($cleanPoster, 'public/')) {
                            $cleanPoster = substr($cleanPoster, 7);
                        }

                        $fallbackUrl = asset('images/pnl.png');

                        if ($cleanPoster === '') {
                            $gambarEvent = $fallbackUrl;
                        } elseif (str_starts_with($cleanPoster, 'http://') || str_starts_with($cleanPoster, 'https://')) {
                            $gambarEvent = $cleanPoster;
                        } elseif (str_starts_with($cleanPoster, 'storage/')) {
                            $gambarEvent = asset($cleanPoster);
                        } else {
                            $gambarEvent = asset('storage/' . $cleanPoster);
                        }
                    @endphp
                    <div class="kartu-event bg-white rounded-2xl border border-gray-200 p-4 shadow-sm flex flex-col justify-between transition-all duration-300 hover:-translate-y-1.5 hover:shadow-md">
                        <div>
                            <div class="w-full h-36 rounded-xl overflow-hidden mb-3 bg-gray-100 relative group">
                                <img src="{{ $gambarEvent }}"
                                     alt="{{ $e->nama_event }}"
                                     data-fallback="{{ $fallbackUrl }}"
                                     onerror="if (this.dataset.fallback && this.src !== this.dataset.fallback) { this.src = this.dataset.fallback; }"
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            </div>

                            <span class="inline-block px-3 py-0.5 text-xs bg-[#FAF3DC] text-[#5C1D18] rounded-full font-serif mb-2 border border-[#5C1D18]/20">
                                {{ $e->kategori->nama_kategori ?? 'Umum' }}
                            </span>
                            <h3 class="font-serif font-bold text-sm text-[#5C1D18] mb-1 line-clamp-1">{{ $e->nama_event }}</h3>

                            <!-- [UBAHAN 1] Ikon kalender flat (menggantikan emoji 📅) -->
                            <div class="flex items-center gap-1.5 text-xs text-gray-500 mb-3">
                                <svg class="w-3.5 h-3.5 shrink-0 text-[#5C1D18]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                <span>{{ $e->tanggal_mulai ?? $e->tanggal_pelaksanaan ?? 'Segera' }}</span>
                            </div>
                        </div>

                        <a href="{{ route('event.show', $e->id_event ?? 1) }}" class="block text-center w-full py-1.5 border border-[#5C1D18] text-[#5C1D18] rounded-full text-xs font-bold hover:bg-[#5C1D18] hover:text-white active:scale-95 transition-all duration-200">
                            Lihat Detail
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-8">
                <a href="{{ route('jelajahi') }}" class="inline-block px-6 py-2.5 rounded-full border border-[#7a2a1f] text-sm font-serif text-[#7a2a1f] hover:bg-[#7a2a1f] hover:text-white active:scale-95 transition-all duration-200 shadow-sm">Lihat Semua Event</a>
            </div>
        @endif
    </div>

    <!-- 3. GAMBAR BANNER PNL FEST DI TENGAH -->
    <section class="w-full mt-16 relative overflow-hidden">
        <div class="relative w-full max-w-6xl mx-auto px-6">
            <img src="{{ asset('images/pnl.png') }}" alt="Banner PNL FEST" class="w-full h-auto block object-cover rounded-2xl shadow-sm transition-transform duration-700 hover:scale-[1.01]">
        </div>
    </section>

    <!-- 4. SECTION "Punya Event Sendiri?" -->
    <section class="max-w-6xl mx-auto px-6 mt-16">
        <div class="bg-[#065245] rounded-3xl py-10 px-8 md:px-12 flex flex-col md:flex-row items-center justify-between gap-6 shadow-lg transition-all duration-300 hover:shadow-xl overflow-hidden">
            <h2 class="font-serif text-2xl md:text-3xl font-bold text-[#FAF3DC] text-center md:text-left">
                Punya Event Sendiri?
            </h2>

            @auth
                @php
                    $roleName = auth()->user()->role->nama_role ?? '';
                @endphp

                @if(in_array($roleName, ['admin', 'panitia']))
                    <!-- Jika Panitia / Admin: Langsung ke form buat event -->
                    <a href="{{ route('panitia.event.create') }}" class="bg-[#EAA44F] text-[#FAF3DC] px-8 py-3 rounded-full text-sm font-serif font-bold hover:opacity-95 active:scale-95 transition-all duration-200 shadow-md whitespace-nowrap flex-shrink-0">
                        Daftarkan Sekarang
                    </a>
                @else
                    <!-- Jika Peserta: Picu fungsi modal vanilla JS -->
                    <button type="button" onclick="bukaModalAkses()" class="bg-[#EAA44F] text-[#FAF3DC] px-8 py-3 rounded-full text-sm font-serif font-bold hover:opacity-95 active:scale-95 transition-all duration-200 shadow-md whitespace-nowrap flex-shrink-0 cursor-pointer">
                        Daftarkan Sekarang
                    </button>
                @endif
            @else
                <!-- Jika Belum Login: Arahkan ke halaman pilih role -->
                <a href="{{ route('pilih.role') }}" class="bg-[#EAA44F] text-[#FAF3DC] px-8 py-3 rounded-full text-sm font-serif font-bold hover:opacity-95 active:scale-95 transition-all duration-200 shadow-md whitespace-nowrap flex-shrink-0">
                    Daftarkan Sekarang
                </a>
            @endauth
        </div>
    </section>

    <!-- Custom Modal Peringatan (Hidden by default) -->
    <div id="modalAkses" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300">
        <div class="bg-[#FAF3DC] border border-[#5C1D18]/20 rounded-3xl p-8 max-w-md w-full mx-4 shadow-2xl transform scale-95 transition-transform duration-300" id="modalKonten">
            <div class="text-center space-y-4">
                <div class="w-12 h-12 bg-[#5C1D18]/10 rounded-full flex items-center justify-center mx-auto text-[#5C1D18] text-xl font-bold">
                    ⚠️
                </div>
                <h3 class="font-serif text-2xl font-bold text-[#5C1D18]">Akses Dibatasi</h3>
                <p class="text-sm text-gray-700 leading-relaxed">
                    Mohon maaf, halaman pendaftaran event hanya dapat diakses oleh akun dengan role <span class="font-bold text-[#065245]">Panitia</span> atau <span class="font-bold text-[#065245]">Admin</span>.
                </p>
                <div class="pt-4">
                    <button type="button" onclick="tutupModalAkses()" class="w-full bg-[#065245] text-[#FAF3DC] font-serif font-bold py-3 rounded-full hover:opacity-95 transition-all">
                        Saya Mengerti
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Vanilla JavaScript untuk Mengontrol Modal -->
    <script>
        const modal = document.getElementById('modalAkses');
        const modalKonten = document.getElementById('modalKonten');

        function bukaModalAkses() {
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modalKonten.classList.remove('scale-95');
                modalKonten.classList.add('scale-100');
            }, 10);
        }

        function tutupModalAkses() {
            modal.classList.add('opacity-0');
            modalKonten.classList.remove('scale-100');
            modalKonten.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                tutupModalAkses();
            }
        }
    </script>

    <!-- [UBAHAN 2] 5. KATEGORI IKON FLAT TANPA KOTAK PUTIH -->
    <section class="max-w-6xl mx-auto px-6 py-12">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6 items-center justify-center text-center">

            @php
                $kategoris = [
                    ['slug' => 'bazar', 'nama' => 'Bazar', 'path' => 'M3 9l1-4h16l1 4M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9M9 22V12h6v10'],
                    ['slug' => 'olahraga', 'nama' => 'Olahraga', 'path' => 'M8 21h8m-4-4v4m0-4V9m0 0a4 4 0 100-8 4 4 0 000 8zM5 7H3a2 2 0 00-2 2v2a4 4 0 004 4h1m12-8h2a2 2 0 012 2v2a4 4 0 01-4 4h-1'],
                    ['slug' => 'talkshow', 'nama' => 'Talkshow', 'path' => 'M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 100-6 3 3 0 000 6z'],
                    ['slug' => 'seni', 'nama' => 'Seni', 'path' => 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01'],
                    ['slug' => 'workshop', 'nama' => 'Workshop', 'path' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                    ['slug' => 'konser', 'nama' => 'Konser', 'path' => 'M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3']
                ];
            @endphp

            @foreach($kategoris as $kat)
                <a href="{{ route('jelajahi', ['kategori' => $kat['slug']]) }}" class="group flex flex-col items-center">
                    <div class="w-16 h-16 flex items-center justify-center mb-2 group-hover:-translate-y-1 transition-transform duration-300">
                        <svg class="w-11 h-11 text-[#5C1D18] transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $kat['path'] }}"></path>
                        </svg>
                    </div>
                    <span class="inline-block border border-[#5C1D18] text-[#5C1D18] px-5 py-1 rounded-full text-xs font-serif group-hover:bg-[#5C1D18] group-hover:text-white transition-all duration-200">
                        {{ $kat['nama'] }}
                    </span>
                </a>
            @endforeach

        </div>
    </section>

</div>

@endsection
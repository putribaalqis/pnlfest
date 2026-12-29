<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $event->nama_event ?? 'Detail Event' }} | PNL FEST</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F3E9] text-[#2D1A18] min-h-screen flex flex-col font-sans">

    @php
        $penyelenggara = $event->panitia ?? null;

        $igRaw = trim($penyelenggara->instagram ?? '');
        $igClean = ltrim(preg_replace('#^https?://(www\.)?instagram\.com/#i', '', $igRaw), '@/');
        $igUrl = $igClean !== '' ? 'https://www.instagram.com/' . $igClean : null;

        $ttRaw = trim($penyelenggara->tiktok ?? '');
        $ttClean = ltrim(preg_replace('#^https?://(www\.)?tiktok\.com/@?#i', '', $ttRaw), '@/');
        $ttUrl = $ttClean !== '' ? 'https://www.tiktok.com/@' . $ttClean : null;

        $hpDigits = preg_replace('/[^0-9]/', '', $penyelenggara->no_hp ?? '');
        if (str_starts_with($hpDigits, '0')) {
            $hpDigits = '62' . substr($hpDigits, 1);
        }
        $waUrl = $hpDigits !== '' ? 'https://wa.me/' . $hpDigits : null;

        $cabangList = $event->cabangLomba ?? $cabangLomba ?? collect();
        $terdaftarCabang = $sudahTerdaftarCabang ?? [];
    @endphp

    <!-- NAVBAR -->
    <header class="bg-[#F8F3E9] border-b border-[#5C1D18]/10 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <img src="{{ asset('images/logo.png') }}" alt="PNL Fest" class="h-10 w-auto object-contain">
            </a>

            <nav class="hidden md:flex items-center gap-7 text-xs font-semibold text-[#5C1D18]">
                <a href="{{ url('/') }}" class="hover:text-[#EAA44F] transition">Beranda</a>
                <a href="{{ url('/#jelajahi') }}" class="hover:text-[#EAA44F] transition">Jelajahi</a>
                <a href="{{ url('/#tentang') }}" class="hover:text-[#EAA44F] transition">Tentang</a>
                <a href="{{ url('/#kontak') }}" class="hover:text-[#EAA44F] transition">Hubungi Kami</a>
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('pendaftaran.riwayat') }}"
                       class="px-4 py-1.5 rounded-full text-xs font-semibold border border-[#5C1D18]/30 text-[#5C1D18] hover:bg-[#FAF3DC] transition">
                        Riwayat
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-1.5 rounded-full text-xs font-semibold bg-[#1B4D3E] text-white hover:opacity-90 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register', ['role' => 'peserta']) }}"
                       class="px-4 py-1.5 rounded-full text-xs font-semibold bg-[#EAA44F] text-white hover:opacity-90 transition">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- BANNER ATAS -->
    <section class="w-full">
        <img src="{{ asset('images/banner.png') }}" alt="Banner PNL Fest" class="w-full h-36 sm:h-48 object-cover block">
    </section>

    <!-- KONTEN UTAMA -->
    <main class="flex-grow max-w-6xl w-full mx-auto px-4 sm:px-6 py-8">

        <!-- Badge Kategori -->
        <div class="mb-3">
            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-semibold bg-[#3B2F2F] text-white">
                {{ $event->kategori ?? 'Seni' }}
            </span>
        </div>

        <!-- Judul Event -->
        <h1 class="font-serif text-2xl sm:text-4xl font-bold text-[#1A1A1A] mb-5">
            {{ $event->nama_event ?? 'Festival Seni Aneuk Nanggroe IX' }}
        </h1>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- KOLOM KIRI -->
            <div class="lg:col-span-8">

                <!-- Info Penyelenggara -->
                <div class="mb-6">
                    <p class="text-[11px] text-gray-500 mb-1.5">Penyelenggara</p>
                    <div class="flex items-center gap-3">
                        <img src="{{ ($penyelenggara && $penyelenggara->logo) ? asset('storage/' . $penyelenggara->logo) : asset('images/default-logo.png') }}"
                             alt="{{ $penyelenggara->nama_instansi ?? 'Penyelenggara' }}"
                             class="w-9 h-9 rounded-full object-cover border border-[#5C1D18]/20 bg-white">
                        <div>
                            <p class="text-xs sm:text-sm font-semibold text-[#1F2937]">
                                {{ $penyelenggara->nama_instansi ?? 'UKM Sanggar Seni Politeknik Negeri Lhokseumawe' }}
                            </p>
                            @if(!empty($penyelenggara?->nama_ketua))
                                <p class="text-[11px] text-gray-500">
                                    Ketua Pelaksana: {{ $penyelenggara->nama_ketua }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Link Sosial Media & WhatsApp -->
                    <div class="flex items-center gap-3 mt-2.5 pl-12 text-[#2D1A18]">
                        @if($igUrl)
                            <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer" title="Instagram"
                               class="hover:text-[#EAA44F] transition">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                    <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5A4.25 4.25 0 0 0 7.75 20.5h8.5a4.25 4.25 0 0 0 4.25-4.25v-8.5A4.25 4.25 0 0 0 16.25 3.5h-8.5zm4.25 3.25a5.25 5.25 0 1 1 0 10.5 5.25 5.25 0 0 1 0-10.5zm0 1.5a3.75 3.75 0 1 0 0 7.5 3.75 3.75 0 0 0 0-7.5zm5.5-2.25a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                                </svg>
                            </a>
                        @endif

                        @if($ttUrl)
                            <a href="{{ $ttUrl }}" target="_blank" rel="noopener noreferrer" title="TikTok"
                               class="hover:text-[#EAA44F] transition">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                    <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                                </svg>
                            </a>
                        @endif

                        @if($waUrl)
                            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" title="WhatsApp"
                               class="hover:text-[#EAA44F] transition">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                    <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.82 14.02c-.24.68-1.41 1.3-1.93 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.38-.15-.2-1.18-1.57-1.18-3 0-1.43.75-2.13 1.01-2.42.27-.29.59-.36.79-.36h.57c.18 0 .43-.07.67.51.24.58.82 2.01.89 2.16.07.15.12.32.02.52-.1.2-.15.32-.29.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.02 1.12 1 2.06 1.31 2.35 1.46.29.15.46.12.63-.07.17-.2.73-.85.92-1.14.2-.29.39-.24.66-.15.27.1 1.71.81 2 .95.29.15.49.22.56.34.07.12.07.7-.17 1.38z"/>
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Tab Deskripsi / Cabang Lomba -->
                <div class="flex items-center gap-6 border-b border-[#5C1D18]/15 mb-5 text-xs font-semibold">
                    <button type="button" id="tabBtnDeskripsi"
                            class="text-gray-400 pb-2.5 hover:text-[#5C1D18] transition">
                        Deskripsi
                    </button>
                    <button type="button" id="tabBtnCabang"
                            class="text-[#5C1D18] border-b-2 border-[#5C1D18] pb-2.5 transition">
                        Cabang Lomba
                    </button>
                </div>

                <!-- Konten Tab Deskripsi -->
                <div id="tabPanelDeskripsi"
                     class="hidden bg-[#FAF3DC] border border-[#5C1D18]/10 rounded-2xl p-6 text-xs sm:text-sm leading-relaxed text-gray-700">
                    {!! nl2br(e($event->deskripsi ?? 'Deskripsi event belum ditambahkan.')) !!}
                </div>

                <!-- Konten Tab Cabang Lomba -->
                <div id="tabPanelCabang" class="space-y-3.5">
                    @forelse($cabangList as $cabang)
                        @php
                            $cabangId = $cabang->getKey();
                            $sudahDaftar = in_array($cabangId, $terdaftarCabang);
                            $posterCabang = $cabang->poster
                                ? asset('storage/' . $cabang->poster)
                                : (($event->poster ?? null) ? asset('storage/' . $event->poster) : asset('images/default-poster.png'));
                        @endphp
                        <div class="bg-[#F6ECD0] border border-[#5C1D18]/10 rounded-2xl p-3.5 sm:px-5 flex items-center justify-between gap-4 shadow-2xs">
                            <div class="flex items-center gap-4 min-w-0">
                                <img src="{{ $posterCabang }}" alt="{{ $cabang->nama_cabang }}"
                                     class="w-16 h-12 sm:w-20 sm:h-14 rounded-lg object-cover shrink-0 border border-[#5C1D18]/15 bg-white">
                                <div class="text-[11px] text-gray-500 shrink-0 hidden sm:block">
                                    <p class="font-semibold text-gray-700">{{ $cabang->tanggal_pelaksanaan ?? ($event->tanggal_mulai ?? 'Jadwal TBA') }}</p>
                                    <p>{{ $cabang->waktu_pelaksanaan ?? ($event->jam_mulai ?? '') }}</p>
                                </div>
                            </div>

                            <div class="flex-1 text-center min-w-0">
                                <h3 class="font-serif text-sm sm:text-base font-bold text-[#2D1A18] truncate">
                                    {{ $cabang->nama_cabang }}
                                </h3>
                                <p class="text-[11px] text-gray-400 truncate">
                                    {{ $cabang->lokasi ?? ($event->lokasi ?? 'Auditorium Politeknik Negeri Lhokseumawe') }}
                                </p>
                            </div>

                            <div class="shrink-0">
                                @if($sudahDaftar)
                                    <span class="inline-block px-4 py-1.5 rounded-md text-xs font-semibold bg-emerald-800/15 text-emerald-900">
                                        Terdaftar
                                    </span>
                                @else
                                    <a href="{{ route('pendaftaran.create', ['event' => $event->getKey(), 'cabang' => $cabangId]) }}"
                                       class="inline-block px-5 py-1.5 rounded-md text-xs font-semibold bg-[#EAA44F] hover:opacity-90 text-white shadow-xs transition">
                                        Daftar
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="bg-[#FAF3DC] border border-[#5C1D18]/10 rounded-2xl p-6 text-center text-xs text-gray-500">
                            Belum ada cabang lomba yang tersedia untuk event ini.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- KOLOM KANAN: POSTER & DETAIL WAKTU/LOKASI -->
            <div class="lg:col-span-4 space-y-5">
                <div class="rounded-2xl overflow-hidden shadow-md border border-[#5C1D18]/15 bg-[#FAF3DC]">
                    <img src="{{ ($event->poster ?? null) ? asset('storage/' . $event->poster) : asset('images/default-poster.png') }}"
                         alt="Poster {{ $event->nama_event ?? 'Event' }}"
                         class="w-full h-auto object-cover block">
                </div>

                <div class="space-y-3 text-xs text-gray-700 px-1">
                    <div class="flex items-start gap-2.5">
                        <span class="mt-0.5 text-[#5C1D18]">📅</span>
                        <span>{{ $event->rentang_tanggal ?? ($event->tanggal_mulai ?? '2 - 3 Oktober 2026') }}</span>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <span class="mt-0.5 text-[#5C1D18]">🕒</span>
                        <span>{{ $event->rentang_waktu ?? ($event->jam_mulai ?? '08.00 - 16.00') }}</span>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <span class="mt-0.5 text-[#5C1D18]">📍</span>
                        <span>{{ $event->lokasi ?? 'Auditorium Politeknik Negeri Lhokseumawe' }}</span>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- FOOTER MARUN -->
    <footer class="bg-[#72231C] text-[#F8F3E9] mt-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 grid grid-cols-1 sm:grid-cols-4 gap-8 text-xs">
            <div>
                <img src="{{ asset('images/logo.png') }}" alt="PNL Fest" class="h-12 w-auto object-contain mb-3">
            </div>

            <div class="space-y-2">
                <p><a href="{{ url('/#tentang') }}" class="hover:underline">Tentang Kami</a></p>
                <p><a href="{{ url('/#kontak') }}" class="hover:underline">Hubungi Kami</a></p>
            </div>

            <div class="space-y-1.5">
                <p class="font-bold mb-2">Informasi</p>
                <p><a href="#" class="text-[#F8F3E9]/80 hover:underline">Syarat & Ketentuan</a></p>
                <p><a href="#" class="text-[#F8F3E9]/80 hover:underline">Kebijakan dan Privasi</a></p>
                <p><a href="#" class="text-[#F8F3E9]/80 hover:underline">FAQ</a></p>
            </div>

            <div class="space-y-1.5">
                <p class="font-bold mb-2">Kategori</p>
                <p><a href="#" class="text-[#F8F3E9]/80 hover:underline">Seni</a></p>
                <p><a href="#" class="text-[#F8F3E9]/80 hover:underline">Talkshow</a></p>
                <p><a href="#" class="text-[#F8F3E9]/80 hover:underline">Olahraga</a></p>
                <p><a href="#" class="text-[#F8F3E9]/80 hover:underline">Pameran</a></p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const btnDeskripsi = document.getElementById("tabBtnDeskripsi");
            const btnCabang = document.getElementById("tabBtnCabang");
            const panelDeskripsi = document.getElementById("tabPanelDeskripsi");
            const panelCabang = document.getElementById("tabPanelCabang");

            function switchTab(tab) {
                if (!btnDeskripsi || !btnCabang || !panelDeskripsi || !panelCabang) return;

                if (tab === "deskripsi") {
                    panelDeskripsi.classList.remove("hidden");
                    panelCabang.classList.add("hidden");

                    btnDeskripsi.classList.add("text-[#5C1D18]", "border-b-2", "border-[#5C1D18]");
                    btnDeskripsi.classList.remove("text-gray-400");

                    btnCabang.classList.remove("text-[#5C1D18]", "border-b-2", "border-[#5C1D18]");
                    btnCabang.classList.add("text-gray-400");
                } else {
                    panelCabang.classList.remove("hidden");
                    panelDeskripsi.classList.add("hidden");

                    btnCabang.classList.add("text-[#5C1D18]", "border-b-2", "border-[#5C1D18]");
                    btnCabang.classList.remove("text-gray-400");

                    btnDeskripsi.classList.remove("text-[#5C1D18]", "border-b-2", "border-[#5C1D18]");
                    btnDeskripsi.classList.add("text-gray-400");
                }
            }

            if (btnDeskripsi) btnDeskripsi.addEventListener("click", function () { switchTab("deskripsi"); });
            if (btnCabang) btnCabang.addEventListener("click", function () { switchTab("cabang"); });
        });
    </script>

</body>
</html>
@extends('layouts.app')

@section('title', $event->nama_event . ' | PNL FEST')

@section('content')
@php
    $panitiaObj = $event->panitia instanceof \Illuminate\Support\Collection
        ? $event->panitia->first()
        : $event->panitia;

    if (!$panitiaObj && !empty($event->id_panitia)) {
        $panitiaObj = \App\Models\Panitia::find($event->id_panitia);
    }

    $namaPenyelenggara = $panitiaObj?->nama_instansi
        ?? $panitiaObj?->nama_ketua
        ?? (is_string($event->penyelenggara ?? null) ? $event->penyelenggara : 'Panitia PNL Fest');

    $rawLogo = str_replace('\\', '/', ltrim((string) ($panitiaObj?->logo ?? ''), '/'));
    $logoPenyelenggara = !empty($rawLogo)
        ? (str_starts_with($rawLogo, 'storage/') ? asset($rawLogo) : asset('storage/' . $rawLogo))
        : asset('images/pnl.png');

    $igHandle = ltrim((string) ($panitiaObj?->instagram ?? ''), '@');
    $tiktokHandle = ltrim((string) ($panitiaObj?->tiktok ?? ''), '@');
    $waNumber = preg_replace('/[^0-9]/', '', (string) ($panitiaObj?->no_hp ?? ''));
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }

    $posterEvent = !empty($event->poster)
        ? asset('storage/' . ltrim(str_replace('\\', '/', $event->poster), '/'))
        : asset('images/pnl.png');
    $logoCabangDefault = $logoPenyelenggara ?: $posterEvent;

    $daftarCabang = ($cabangLomba ?? ($event->cabangLombas ?? collect()))->values();
    $jumlahTerdaftar = isset($sudahTerdaftarCabang)
        ? $daftarCabang->filter(fn($c) => $sudahTerdaftarCabang->contains($c->id_cabang ?? $c->id ?? null))->count()
        : 0;

    $authUser = auth()->user();
    $roleName = strtolower((string) ($authUser?->role->nama_role ?? $authUser?->role ?? ''));
    $roleId = $authUser?->id_role ?? $authUser?->role_id ?? null;
    $isPanitiaOrAdmin = auth()->check() && (
        in_array($roleName, ['panitia', 'admin'], true) ||
        in_array((int) $roleId, [1, 2], true)
    );
@endphp

<div class="bg-[#F8F3E9] min-h-screen py-8 opacity-0 animate-[fadeIn_0.35s_ease-out_forwards]">
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes tabPop {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .tab-anim {
            animation: tabPop 0.22s ease-out forwards;
        }
    </style>

    <div class="max-w-6xl mx-auto px-6">
        <!-- Kategori Badge & Quick Action -->
        <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
            <span class="inline-block px-4 py-1 text-xs bg-[#FAF3DC] text-[#5C1D18] rounded-full font-serif border border-[#5C1D18]/20 shadow-sm">
                {{ $event->kategori->nama_kategori ?? 'Umum' }}
            </span>

            <button
                type="button"
                onclick="copyEventLink(this)"
                data-url="{{ url()->current() }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-1 text-xs font-serif bg-white/80 hover:bg-white text-[#5C1D18] rounded-full border border-[#5C1D18]/20 transition-all cursor-pointer"
            >
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                </svg>
                <span class="copy-label">Salin Link Event</span>
            </button>
        </div>

        <!-- Judul Event -->
        <h1 class="font-serif text-3xl md:text-4xl font-bold text-[#5C1D18] mb-3">
            {{ $event->nama_event }}
        </h1>

        <!-- Info Penyelenggara & Sosmed -->
        <div class="mb-8 pb-5 border-b border-[#5C1D18]/15">
            <p class="text-xs font-serif text-gray-500 mb-2">Penyelenggara</p>

            <div class="flex items-center gap-3 mb-2.5">
                <img
                    src="{{ $logoPenyelenggara }}"
                    alt="{{ $namaPenyelenggara }}"
                    data-fallback="{{ asset('images/pnl.png') }}"
                    class="w-9 h-9 rounded-full object-cover border border-[#5C1D18]/20 bg-white shrink-0 js-fallback-img"
                >
                <span class="font-serif text-sm md:text-base font-medium text-[#2E241E]">
                    {{ $namaPenyelenggara }}
                </span>
            </div>

            <div class="flex items-center gap-4 pl-12 text-[#2E241E]">
                @if(!empty($igHandle))
                    <a href="https://instagram.com/{{ $igHandle }}" target="_blank" rel="noopener noreferrer" title="Instagram ({{ '@' . $igHandle }})" class="hover:text-[#5C1D18] hover:scale-110 transition-all">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                    </a>
                @endif

                @if(!empty($tiktokHandle))
                    <a href="https://www.tiktok.com/{{ str_starts_with($tiktokHandle, '@') ? $tiktokHandle : '@' . $tiktokHandle }}" target="_blank" rel="noopener noreferrer" title="TikTok" class="hover:text-[#5C1D18] hover:scale-110 transition-all">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"></path>
                        </svg>
                    </a>
                @endif

                @if(!empty($waNumber))
                    <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" title="WhatsApp" class="hover:text-[#5C1D18] hover:scale-110 transition-all">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                        </svg>
                    </a>
                @endif
            </div>
        </div>

        <!-- Layout Utama -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <!-- Kolom Kiri: Tab & Konten -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Tab Navigasi -->
                <div class="flex items-center justify-between border-b border-[#5C1D18]/20">
                    <div class="flex space-x-6">
                        <button
                            type="button"
                            id="btnTabDeskripsi"
                            onclick="switchTab('deskripsi')"
                            aria-selected="true"
                            class="font-serif text-sm font-bold text-[#5C1D18] pb-3 border-b-2 border-[#5C1D18] transition-all cursor-pointer"
                        >
                            Deskripsi
                        </button>
                        <button
                            type="button"
                            id="btnTabCabang"
                            onclick="switchTab('cabang')"
                            aria-selected="false"
                            class="font-serif text-sm font-bold text-gray-400 pb-3 border-b-2 border-transparent hover:text-[#5C1D18] transition-all cursor-pointer flex items-center gap-2"
                        >
                            <span>Cabang Lomba</span>
                            <span class="px-2 py-0.5 text-[11px] rounded-full bg-[#FAF3DC] text-[#5C1D18] border border-[#5C1D18]/15">
                                {{ $daftarCabang->count() }}
                            </span>
                        </button>
                    </div>

                    @if($jumlahTerdaftar > 0)
                        <span class="hidden sm:inline-block text-xs font-serif text-emerald-800 bg-emerald-100/80 px-3 py-1 rounded-full mb-2">
                            {{ $jumlahTerdaftar }} cabang terdaftar
                        </span>
                    @endif
                </div>

                <!-- Tab Deskripsi -->
                <div id="contentDeskripsi" class="tab-anim bg-white/85 border border-[#5C1D18]/10 rounded-[28px] p-6 md:p-8 shadow-sm">
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <h3 class="font-serif font-bold text-[#5C1D18] text-lg">Tentang Event Ini</h3>
                        @if($daftarCabang->count() > 0)
                            <button
                                type="button"
                                onclick="switchTab('cabang')"
                                class="text-xs font-serif font-bold text-[#EAA44F] hover:underline cursor-pointer"
                            >
                                Lihat {{ $daftarCabang->count() }} Cabang Lomba
                            </button>
                        @endif
                    </div>
                    <div class="text-xs md:text-sm text-gray-700 leading-relaxed whitespace-pre-line font-serif">
                        {{ $event->deskripsi }}
                    </div>
                </div>

                <!-- Tab Cabang Lomba -->
                <div id="contentCabang" class="space-y-4 hidden">
                    @if($daftarCabang->count() > 1)
                        <div class="relative">
                            <input
                                type="text"
                                id="searchCabang"
                                oninput="filterCabang()"
                                placeholder="Cari cabang lomba atau lokasi..."
                                class="w-full px-4 py-2.5 pl-10 text-xs md:text-sm font-serif bg-white/90 border border-[#5C1D18]/20 rounded-2xl focus:outline-none focus:border-[#5C1D18] text-[#2E241E]"
                            >
                            <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </div>
                    @endif

                    <div id="listCabangContainer" class="space-y-4">
                        @forelse($daftarCabang as $lomba)
                            @php
                                $idCabang = $lomba->id_cabang ?? $lomba->id ?? null;
                                $namaCabang = $lomba->nama_cabang ?? $lomba->nama_lomba ?? 'Cabang Lomba';
                                $tglCabang = $lomba->tanggal ?? $event->tanggal_mulai;
                                $lokCabang = $lomba->lokasi ?? $event->lokasi;
                                $imgCabang = !empty($lomba->gambar)
                                    ? asset('storage/' . ltrim(str_replace('\\', '/', $lomba->gambar), '/'))
                                    : $logoCabangDefault;
                                $sudahDaftar = isset($sudahTerdaftarCabang) && $idCabang
                                    ? $sudahTerdaftarCabang->contains($idCabang)
                                    : false;
                                $editCabangUrl = $idCabang
                                    ? (\Illuminate\Support\Facades\Route::has('panitia.cabang.form.edit')
                                        ? route('panitia.cabang.form.edit', $idCabang)
                                        : (\Illuminate\Support\Facades\Route::has('panitia.cabang.edit')
                                            ? route('panitia.cabang.edit', $idCabang)
                                            : url('/panitia/cabang/' . $idCabang . '/form/edit')))
                                    : '#';
                            @endphp

                            <div
                                data-cabang-item
                                data-nama="{{ strtolower($namaCabang . ' ' . $lokCabang . ' ' . $tglCabang) }}"
                                class="bg-white/90 border border-[#5C1D18]/10 rounded-2xl p-4 md:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm hover:shadow-md hover:border-[#5C1D18]/25 transition-all"
                            >
                                <div class="flex items-center gap-4 min-w-0">
                                    <div class="w-16 h-16 rounded-xl overflow-hidden bg-[#FAF3DC] border border-[#5C1D18]/10 shrink-0">
                                        <img
                                            src="{{ $imgCabang }}"
                                            alt="{{ $namaCabang }}"
                                            data-fallback="{{ asset('images/pnl.png') }}"
                                            class="w-full h-full object-cover js-fallback-img"
                                        >
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="font-serif font-bold text-sm md:text-base text-[#5C1D18] truncate mb-1">
                                            {{ $namaCabang }}
                                        </h4>
                                        <p class="text-xs text-gray-500 mb-0.5 flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-[#5C1D18] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                            </svg>
                                            <span>{{ $tglCabang }}</span>
                                        </p>
                                        <p class="text-xs text-gray-600 flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-[#5C1D18] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 21s-7-6.35-7-11.5a7 7 0 0 1 14 0C19 14.65 12 21 12 21z"></path>
                                                <circle cx="12" cy="9.5" r="2.5"></circle>
                                            </svg>
                                            <span>{{ $lokCabang }}</span>
                                        </p>
                                    </div>
                                </div>

                                <div class="w-full sm:w-auto flex items-center justify-end gap-2 shrink-0">
                                    @if($sudahDaftar)
                                        <span class="flex-1 sm:flex-initial text-center px-5 py-2 bg-emerald-700/15 text-emerald-900 font-serif font-bold text-xs rounded-full whitespace-nowrap">
                                            Terdaftar
                                        </span>
                                    @elseif($idCabang)
                                        <a href="{{ route('pendaftaran.create', $idCabang) }}" class="flex-1 sm:flex-initial text-center px-6 py-2.5 bg-[#EAA44F] text-white font-serif font-bold text-xs rounded-full hover:opacity-90 active:scale-95 transition-all shadow-sm whitespace-nowrap">
                                            Daftar
                                        </a>
                                    @endif

                                    @if($isPanitiaOrAdmin && $idCabang)
                                        <a href="{{ $editCabangUrl }}"
                                           title="Edit Form Pendaftaran {{ $namaCabang }}"
                                           class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-[#FAF3DC] hover:bg-[#5C1D18] text-[#5C1D18] hover:text-[#FAF3DC] border border-[#5C1D18]/25 font-serif font-bold text-xs rounded-full transition-all whitespace-nowrap">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                            <span>Edit</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="bg-white/80 border border-[#5C1D18]/10 rounded-[28px] p-8 text-center text-gray-500 font-serif text-xs md:text-sm">
                                Belum ada cabang lomba khusus yang ditambahkan untuk event ini.
                            </div>
                        @endforelse
                    </div>

                    <div id="emptyFilterState" class="hidden bg-white/80 border border-[#5C1D18]/10 rounded-[28px] p-6 text-center text-gray-500 font-serif text-xs">
                        Cabang lomba yang kamu cari tidak ditemukan.
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Poster & Detail Informasi -->
            <div class="bg-white border border-[#5C1D18]/10 rounded-[28px] p-4 shadow-sm space-y-4">
                <div class="relative group cursor-pointer overflow-hidden rounded-2xl" onclick="openPosterModal()">
                    <img
                        src="{{ $posterEvent }}"
                        alt="{{ $event->nama_event }}"
                        data-fallback="{{ asset('images/pnl.png') }}"
                        class="w-full h-auto rounded-2xl object-cover shadow-sm transition-transform duration-300 group-hover:scale-[1.02] js-fallback-img"
                    >
                    <span class="absolute bottom-2.5 right-2.5 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-black/65 text-white text-[11px] font-serif opacity-90 group-hover:opacity-100 transition-opacity">
                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            <line x1="11" y1="8" x2="11" y2="14"></line>
                            <line x1="8" y1="11" x2="14" y2="11"></line>
                        </svg>
                        <span>Perbesar Poster</span>
                    </span>
                </div>

                <div class="space-y-3 px-2 pb-2 text-xs font-serif text-gray-700">
                    <div class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-[#5C1D18] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <div>
                            <p class="font-bold text-[#5C1D18]">Tanggal Pelaksanaan</p>
                            <p>
                                {{ $event->tanggal_mulai }}
                                @if(!empty($event->tanggal_selesai) && $event->tanggal_selesai !== $event->tanggal_mulai)
                                    - {{ $event->tanggal_selesai }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-[#5C1D18] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <div>
                            <p class="font-bold text-[#5C1D18]">Waktu</p>
                            <p>{{ $event->waktu ?? '08:00 - Selesai' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-[#5C1D18] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 21s-7-6.35-7-11.5a7 7 0 0 1 14 0C19 14.65 12 21 12 21z"></path>
                            <circle cx="12" cy="9.5" r="2.5"></circle>
                        </svg>
                        <div>
                            <p class="font-bold text-[#5C1D18]">Lokasi</p>
                            <p>{{ $event->lokasi }}</p>
                        </div>
                    </div>

                    @if(!empty($event->juknis))
                        <div class="pt-2">
                            <a href="{{ asset('storage/' . ltrim(str_replace('\\', '/', $event->juknis), '/')) }}" target="_blank" rel="noopener noreferrer" class="block w-full text-center px-4 py-2.5 bg-[#065245] text-[#FAF3DC] font-serif font-bold text-xs rounded-full hover:opacity-90 transition-all">
                                Lihat Juknis Event
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Preview Poster -->
    <div id="posterModal" onclick="closePosterModal()" class="fixed inset-0 z-50 hidden bg-black/75 backdrop-blur-[2px] items-center justify-center p-4">
        <div onclick="event.stopPropagation()" class="relative max-w-2xl w-full bg-[#F8F3E9] rounded-3xl p-4 shadow-2xl border border-[#5C1D18]/20">
            <div class="flex items-center justify-between mb-3 px-1">
                <h4 class="font-serif font-bold text-sm text-[#5C1D18] truncate">{{ $event->nama_event }}</h4>
                <button type="button" onclick="closePosterModal()" class="px-3 py-1 rounded-full bg-[#5C1D18] text-white text-xs font-serif hover:opacity-90 cursor-pointer">
                    Tutup
                </button>
            </div>
            <img
                src="{{ $posterEvent }}"
                alt="{{ $event->nama_event }}"
                data-fallback="{{ asset('images/pnl.png') }}"
                class="w-full max-h-[80vh] object-contain rounded-2xl bg-white js-fallback-img"
            >
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.js-fallback-img').forEach(function (img) {
        img.addEventListener('error', function () {
            const fallback = img.getAttribute('data-fallback');
            if (fallback && img.src !== fallback) {
                img.src = fallback;
            }
        });
    });

    function switchTab(tab) {
        const btnDeskripsi = document.getElementById('btnTabDeskripsi');
        const btnCabang = document.getElementById('btnTabCabang');
        const contentDeskripsi = document.getElementById('contentDeskripsi');
        const contentCabang = document.getElementById('contentCabang');

        const activeClasses = ['text-[#5C1D18]', 'border-[#5C1D18]'];
        const inactiveClasses = ['text-gray-400', 'border-transparent'];

        if (tab === 'deskripsi') {
            btnDeskripsi.classList.add(...activeClasses);
            btnDeskripsi.classList.remove(...inactiveClasses);
            btnDeskripsi.setAttribute('aria-selected', 'true');

            btnCabang.classList.remove(...activeClasses);
            btnCabang.classList.add(...inactiveClasses);
            btnCabang.setAttribute('aria-selected', 'false');

            contentDeskripsi.classList.remove('hidden');
            contentDeskripsi.classList.add('tab-anim');
            contentCabang.classList.add('hidden');
        } else {
            btnCabang.classList.add(...activeClasses);
            btnCabang.classList.remove(...inactiveClasses);
            btnCabang.setAttribute('aria-selected', 'true');

            btnDeskripsi.classList.remove(...activeClasses);
            btnDeskripsi.classList.add(...inactiveClasses);
            btnDeskripsi.setAttribute('aria-selected', 'false');

            contentCabang.classList.remove('hidden');
            contentCabang.classList.add('tab-anim');
            contentDeskripsi.classList.add('hidden');
        }
    }

    function filterCabang() {
        const input = document.getElementById('searchCabang');
        const emptyState = document.getElementById('emptyFilterState');
        if (!input) return;

        const keyword = input.value.trim().toLowerCase();
        const items = document.querySelectorAll('[data-cabang-item]');
        let visibleCount = 0;

        items.forEach((item) => {
            const hay = item.getAttribute('data-nama') || '';
            const match = hay.includes(keyword);
            item.classList.toggle('hidden', !match);
            if (match) visibleCount++;
        });

        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }
    }

    function copyEventLink(btn) {
        const url = btn.getAttribute('data-url') || window.location.href;
        const label = btn.querySelector('.copy-label');
        const setCopiedState = () => {
            if (!label) return;
            const prev = label.textContent;
            label.textContent = 'Tersalin';
            setTimeout(() => { label.textContent = prev; }, 1800);
        };

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(url).then(setCopiedState).catch(() => fallbackCopy(url, setCopiedState));
        } else {
            fallbackCopy(url, setCopiedState);
        }
    }

    function fallbackCopy(text, cb) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
        cb();
    }

    function openPosterModal() {
        const modal = document.getElementById('posterModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closePosterModal() {
        const modal = document.getElementById('posterModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closePosterModal();
    });
</script>
@endsection
@extends('layouts.app')

@section('title', 'Jelajahi Event | PNL FEST')

@section('content')
@php
    $daftarEvent = ($events ?? collect())->filter(function ($item) {
        return ($item->status ?? 'disetujui') === 'disetujui';
    });
@endphp

    <!-- Header Banner Ilustrasi -->
    <section class="w-full bg-[#FFF1DE] pb-6">
        <div class="max-w-7xl mx-auto px-4 pt-4">
            <div class="w-full overflow-hidden rounded-2xl shadow-sm">
                <img src="{{ asset('images/pnl.png') }}" alt="PNL Fest Banner" class="w-full h-auto object-cover">
            </div>
        </div>
    </section>

    <!-- Bagian Filter, Urutkan, & Grid Event -->
    <section class="w-full bg-[#FFF1DE] min-h-screen pb-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">

            <!-- Baris Tombol Filter dan Urutkan -->
            <div class="flex items-center justify-between gap-4 mb-8 flex-wrap">
                <!-- Dropdown Filter Kategori -->
                <div class="relative">
                    <button type="button" id="filterToggleBtn"
                            class="flex items-center gap-2 px-6 py-2 rounded-full border border-[#5C1D18] text-[#5C1D18] font-serif text-sm bg-white shadow-sm hover:bg-[#5C1D18] hover:text-white transition-colors cursor-pointer">
                        <span>{{ request('kategori') ? 'Filter: ' . ucfirst(request('kategori')) : 'Filter' }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div id="filterMenu" class="hidden absolute left-0 mt-2 w-48 bg-white border border-[#5C1D18]/20 rounded-2xl shadow-lg py-2 z-30">
                        <a href="{{ route('jelajahi', array_filter(['cari' => request('cari'), 'urutkan' => request('urutkan')])) }}"
                           class="block px-4 py-2 text-xs font-serif text-[#5C1D18] hover:bg-[#FAF3DC]">
                            Semua Kategori
                        </a>
                        @foreach (['bazar' => 'Bazar', 'olahraga' => 'Olahraga', 'talkshow' => 'Talkshow', 'seni' => 'Seni', 'workshop' => 'Workshop', 'konser' => 'Konser'] as $slug => $label)
                            <a href="{{ route('jelajahi', array_filter(['kategori' => $slug, 'cari' => request('cari'), 'urutkan' => request('urutkan')])) }}"
                               class="block px-4 py-2 text-xs font-serif {{ request('kategori') === $slug ? 'bg-[#FAF3DC] font-bold text-[#5C1D18]' : 'text-gray-700 hover:bg-[#FAF3DC]' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Dropdown Urutkan -->
                <div class="relative">
                    <button type="button" id="sortToggleBtn"
                            class="flex items-center gap-2 px-6 py-2 rounded-full border border-[#5C1D18] text-[#5C1D18] font-serif text-sm bg-white shadow-sm hover:bg-[#5C1D18] hover:text-white transition-colors cursor-pointer">
                        <span>Urutkan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div id="sortMenu" class="hidden right-0 absolute mt-2 w-48 bg-white border border-[#5C1D18]/20 rounded-2xl shadow-lg py-2 z-30">
                        <a href="{{ route('jelajahi', array_filter(['kategori' => request('kategori'), 'cari' => request('cari'), 'urutkan' => 'terbaru'])) }}"
                           class="block px-4 py-2 text-xs font-serif text-gray-700 hover:bg-[#FAF3DC]">
                            Terbaru
                        </a>
                        <a href="{{ route('jelajahi', array_filter(['kategori' => request('kategori'), 'cari' => request('cari'), 'urutkan' => 'terlama'])) }}"
                           class="block px-4 py-2 text-xs font-serif text-gray-700 hover:bg-[#FAF3DC]">
                            Terlama
                        </a>
                        <a href="{{ route('jelajahi', array_filter(['kategori' => request('kategori'), 'cari' => request('cari'), 'urutkan' => 'nama_asc'])) }}"
                           class="block px-4 py-2 text-xs font-serif text-gray-700 hover:bg-[#FAF3DC]">
                            Nama (A - Z)
                        </a>
                    </div>
                </div>
            </div>

            <!-- Grid Kartu Event dari Database -->
            @if ($daftarEvent->isEmpty())
                <div class="text-center py-16 bg-white/70 rounded-3xl border border-[#5C1D18]/10">
                    <p class="font-serif text-gray-600">Belum ada event yang tersedia saat ini.</p>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($daftarEvent as $item)
                        @php
                            $rawPoster = trim((string) ($item->poster ?? $item->banner ?? $item->gambar ?? ''));
                            $cleanPoster = ltrim(str_replace('\\', '/', $rawPoster), '/');

                            if (str_starts_with($cleanPoster, 'public/')) {
                                $cleanPoster = substr($cleanPoster, 7);
                            }

                            $isPom = stripos((string) ($item->nama_event ?? ''), 'POM') !== false;

                            if ($cleanPoster === '' || $isPom) {
                                $posterUrl = asset('images/pnl.png');
                            } elseif (str_starts_with($cleanPoster, 'http://') || str_starts_with($cleanPoster, 'https://')) {
                                $posterUrl = $cleanPoster;
                            } elseif (str_starts_with($cleanPoster, 'storage/')) {
                                $posterUrl = asset($cleanPoster);
                            } else {
                                $posterUrl = asset('storage/' . $cleanPoster);
                            }
                        @endphp

                        <!-- Kartu Event (Disamakan dengan Beranda) -->
                        <div class="kartu-event bg-white rounded-2xl border border-gray-200 p-4 shadow-sm flex flex-col justify-between transition-all duration-300 hover:-translate-y-1.5 hover:shadow-md">
                            <div>
                                <!-- Poster Event di Atas -->
                                <div class="w-full h-36 rounded-xl overflow-hidden mb-3 bg-gray-100 relative group">
                                    <img src="{{ $posterUrl }}"
                                         alt="{{ $item->nama_event }}"
                                         data-fallback="{{ asset('images/pnl.png') }}"
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 event-poster-img">
                                </div>

                                <!-- Badge Kategori -->
                                <span class="inline-block px-3 py-0.5 text-xs bg-[#FAF3DC] text-[#5C1D18] rounded-full font-serif mb-2 border border-[#5C1D18]/20">
                                    {{ $item->kategori->nama_kategori ?? 'Umum' }}
                                </span>

                                <!-- Judul Event -->
                                <h3 class="font-serif font-bold text-sm text-[#5C1D18] mb-1 line-clamp-1">
                                    {{ $item->nama_event }}
                                </h3>

                                <!-- Tanggal (Ikon Kalender Flat) -->
                                <div class="flex items-center gap-1.5 text-xs text-gray-500 mb-3">
                                    <svg class="w-3.5 h-3.5 shrink-0 text-[#5C1D18]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    <span>{{ !empty($item->tanggal_mulai) ? \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') : ($item->tanggal_pelaksanaan ?? 'Segera') }}</span>
                                </div>
                            </div>

                            <!-- Tombol Lihat Detail -->
                            <a href="{{ route('event.show', $item->id_event ?? $item->id) }}"
                               class="block text-center w-full py-1.5 border border-[#5C1D18] text-[#5C1D18] rounded-full text-xs font-bold hover:bg-[#5C1D18] hover:text-white active:scale-95 transition-all duration-200">
                                Lihat Detail
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </section>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const filterBtn = document.getElementById("filterToggleBtn");
            const filterMenu = document.getElementById("filterMenu");
            const sortBtn = document.getElementById("sortToggleBtn");
            const sortMenu = document.getElementById("sortMenu");

            if (filterBtn && filterMenu) {
                filterBtn.addEventListener("click", function (e) {
                    e.stopPropagation();
                    filterMenu.classList.toggle("hidden");
                    if (sortMenu) sortMenu.classList.add("hidden");
                });
            }

            if (sortBtn && sortMenu) {
                sortBtn.addEventListener("click", function (e) {
                    e.stopPropagation();
                    sortMenu.classList.toggle("hidden");
                    if (filterMenu) filterMenu.classList.add("hidden");
                });
            }

            document.addEventListener("click", function () {
                if (filterMenu) filterMenu.classList.add("hidden");
                if (sortMenu) sortMenu.classList.add("hidden");
            });

            document.querySelectorAll("img.event-poster-img").forEach(function (img) {
                img.addEventListener("error", function () {
                    const fallback = img.getAttribute("data-fallback");
                    if (fallback && img.src !== fallback) {
                        img.src = fallback;
                    }
                });
            });
        });
    </script>

@endsection
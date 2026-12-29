@props(['event'])

@php
    $namaEvent = $event->nama_event ?? 'Event';
    $kategoriNama = $event->kategori->nama_kategori ?? 'Umum';
    $tanggalEvent = !empty($event->tanggal_mulai)
        ? \Carbon\Carbon::parse($event->tanggal_mulai)->format('Y-m-d')
        : ($event->tanggal_pelaksanaan ?? $event->tanggal ?? 'Segera');
    $eventId = $event->id_event ?? $event->id ?? 1;

    // Ambil otomatis sesuai inputan poster panitia dari kolom yang tersedia
    $rawGambar = trim((string) ($event->gambar ?? $event->poster ?? $event->banner ?? ''));
    $cleanGambar = ltrim(str_replace('\\', '/', $rawGambar), '/');

    if (str_starts_with($cleanGambar, 'public/')) {
        $cleanGambar = substr($cleanGambar, 7);
    }

    $fallbackUrl = asset('images/pnl.png');

    if ($cleanGambar === '') {
        $posterUrl = $fallbackUrl;
    } elseif (str_starts_with($cleanGambar, 'http://') || str_starts_with($cleanGambar, 'https://')) {
        $posterUrl = $cleanGambar;
    } elseif (str_starts_with($cleanGambar, 'storage/')) {
        $posterUrl = asset($cleanGambar);
    } else {
        $posterUrl = asset('storage/' . $cleanGambar);
    }
@endphp

<div class="kartu-event bg-white rounded-2xl border border-gray-200 p-4 shadow-sm flex flex-col justify-between transition-all duration-300 hover:-translate-y-1.5 hover:shadow-md">
    <div>
        <div class="w-full h-36 rounded-xl overflow-hidden mb-3 bg-gray-100 relative group">
            <img src="{{ $posterUrl }}"
                 alt="{{ $namaEvent }}"
                 data-fallback="{{ $fallbackUrl }}"
                 onerror="if (this.dataset.fallback && this.src !== this.dataset.fallback) { this.src = this.dataset.fallback; }"
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
        </div>

        <span class="inline-block px-3 py-0.5 text-xs bg-[#FAF3DC] text-[#5C1D18] rounded-full font-serif mb-2 border border-[#5C1D18]/20">
            {{ $kategoriNama }}
        </span>

        <h3 class="font-serif font-bold text-sm text-[#5C1D18] mb-1 line-clamp-1">
            {{ $namaEvent }}
        </h3>

        <div class="flex items-center gap-1.5 text-xs text-gray-500 mb-3">
            <svg class="w-3.5 h-3.5 shrink-0 text-[#5C1D18]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
            </svg>
            <span>{{ $tanggalEvent }}</span>
        </div>
    </div>

    <a href="{{ route('event.show', $eventId) }}"
       class="block text-center w-full py-1.5 border border-[#5C1D18] text-[#5C1D18] rounded-full text-xs font-bold hover:bg-[#5C1D18] hover:text-white active:scale-95 transition-all duration-200">
        Lihat Detail
    </a>
</div>
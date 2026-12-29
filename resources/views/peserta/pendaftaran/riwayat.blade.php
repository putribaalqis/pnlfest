@extends('layouts.app')

@section('title', 'Riwayat Pendaftaran | PNL FEST')

@section('content')
@php
    $riwayatList = $pendaftarans ?? ($riwayat ?? ($data ?? collect()));
@endphp

<div class="max-w-7xl mx-auto px-6 py-10 min-h-[75vh]">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="font-serif text-2xl font-bold text-[#5C1D18]">Riwayat Pendaftaran</h1>
            <p class="text-xs text-gray-600 mt-1">
                Daftar event dan cabang lomba yang sudah kamu daftarkan.
            </p>
        </div>

        <a href="{{ route('jelajahi') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-[#065245] text-[#FAF3DC] font-serif text-xs font-bold hover:opacity-95 transition">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            <span>Cari Event Lain</span>
        </a>
    </div>

    @forelse ($riwayatList as $daftar)
        @php
            $cabangObj = $daftar->cabangLomba ?? ($daftar->cabang ?? null);
            $event = $daftar->event ?? ($cabangObj->event ?? null);
            $namaCabang = $cabangObj->nama_cabang ?? ($cabangObj->nama_lomba ?? ($daftar->nama_cabang ?? null));
            $namaEvent = $event->nama_event ?? ($event->nama ?? ($daftar->nama_event ?? 'Event PNL Fest'));

            $rawStatus = $daftar->status ?? ($daftar->status_pendaftaran ?? 'menunggu');
            $statusDaftar = strtolower(trim((string) $rawStatus));
            if ($statusDaftar === '') {
                $statusDaftar = 'menunggu';
            }

            $badgeClass = match ($statusDaftar) {
                'diterima', 'disetujui', 'lunas', 'terverifikasi' => 'bg-emerald-100 text-emerald-800',
                'ditolak', 'batal' => 'bg-red-100 text-red-700',
                default => 'bg-amber-100 text-amber-800',
            };

            $tanggalDaftar = '-';
            if (!empty($daftar->created_at)) {
                try {
                    $tanggalDaftar = \Illuminate\Support\Carbon::parse($daftar->created_at)->format('d M Y, H:i');
                } catch (\Throwable $e) {
                    $tanggalDaftar = (string) $daftar->created_at;
                }
            }

            $eventKey = $event?->getKey() ?? ($event->id_event ?? ($event->id ?? null));
        @endphp

        <div class="bg-white rounded-3xl p-5 mb-4 border border-[#5C1D18]/10 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="font-serif font-bold text-base text-[#5C1D18]">
                        {{ $namaEvent }}
                    </h2>
                    <span class="px-3 py-0.5 rounded-full text-[11px] font-bold {{ $badgeClass }}">
                        {{ ucfirst($statusDaftar) }}
                    </span>
                </div>

                @if (!empty($namaCabang))
                    <p class="text-xs text-gray-600">
                        Cabang: <strong class="text-gray-800">{{ $namaCabang }}</strong>
                    </p>
                @endif

                <p class="text-xs text-gray-500">
                    Terdaftar pada: {{ $tanggalDaftar }}
                </p>
            </div>

            @if ($event && $eventKey)
                <a href="{{ route('event.show', $eventKey) }}"
                   class="px-4 py-2 rounded-full text-xs font-bold border border-[#5C1D18] text-[#5C1D18] hover:bg-[#5C1D18] hover:text-white transition self-start md:self-center">
                    Lihat Event
                </a>
            @endif
        </div>
    @empty
        <div class="bg-white rounded-3xl p-10 text-center border border-[#5C1D18]/10 space-y-3">
            <p class="font-serif text-sm font-bold text-[#5C1D18]">Belum ada riwayat pendaftaran</p>
            <p class="text-xs text-gray-500">Yuk jelajahi event yang tersedia dan daftarkan dirimu.</p>
            <a href="{{ route('jelajahi') }}"
               class="inline-block mt-2 px-5 py-2.5 rounded-full bg-[#EAA44F] text-white font-serif text-xs font-bold hover:opacity-95 transition">
                Jelajahi Event
            </a>
        </div>
    @endforelse
</div>
@endsection
@extends('layouts.app')

@section('title', 'Dashboard Peserta | PNL FEST')

@section('content')
@php
    $user = auth()->user();
    $peserta = $peserta ?? null;
    $pendaftarans = $pendaftarans ?? collect();
    $totalPendaftaran = is_countable($pendaftarans) ? count($pendaftarans) : 0;
@endphp

<div class="bg-[#F8F3E9] min-h-screen py-10 text-[#2D1A18]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 space-y-6">

        <!-- Header Sambutan -->
        <div class="bg-[#FAF3DC] border border-[#5C1D18]/20 rounded-[32px] p-6 sm:p-8 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <p class="text-xs font-serif font-bold uppercase tracking-wider text-[#065245]">
                    Dashboard Peserta
                </p>
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#5C1D18]">
                    Selamat Datang, {{ $peserta->nama_peserta ?? $peserta->nama ?? $user->nama ?? $user->username ?? 'Peserta' }}
                </h1>
                <p class="text-xs sm:text-sm font-serif text-[#5C1D18]/75">
                    Pantau status pendaftaran cabang lomba dan jelajahi event PNL Fest yang sedang dibuka.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('jelajahi') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#EAA44F] text-white font-serif font-bold text-xs shadow-sm hover:opacity-90 active:scale-95 transition">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <span>Jelajahi Event</span>
                </a>
                <a href="{{ route('beranda') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#F3E9CE] text-[#5C1D18] border border-[#5C1D18]/20 font-serif font-bold text-xs hover:opacity-90 transition">
                    <span>Beranda</span>
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="p-4 rounded-2xl bg-[#065245]/15 text-[#065245] border border-[#065245]/25 text-xs font-serif font-bold">
                {{ session('success') }}
            </div>
        @endif

        <!-- Ringkasan Statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white/90 border border-[#5C1D18]/15 rounded-2xl p-5 flex items-center justify-between shadow-xs">
                <div>
                    <p class="text-xs font-serif text-[#5C1D18]/70 mb-1">Total Cabang Diikuti</p>
                    <p class="font-serif text-2xl font-bold text-[#5C1D18]">{{ $totalPendaftaran }}</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-[#FAF3DC] border border-[#5C1D18]/15 flex items-center justify-center text-[#5C1D18]">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 11l3 3L22 4"></path>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                    </svg>
                </div>
            </div>

            <div class="bg-white/90 border border-[#5C1D18]/15 rounded-2xl p-5 flex items-center justify-between shadow-xs">
                <div>
                    <p class="text-xs font-serif text-[#5C1D18]/70 mb-1">Akun Peserta</p>
                    <p class="font-serif text-sm font-bold text-[#2D1A18] truncate">{{ $user->email ?? ($user->username ?? '-') }}</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-[#FAF3DC] border border-[#5C1D18]/15 flex items-center justify-center text-[#065245]">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Daftar Pendaftaran Cabang -->
        <div class="bg-white/90 border border-[#5C1D18]/15 rounded-[28px] p-6 sm:p-8 shadow-xs space-y-4">
            <div class="flex items-center justify-between gap-2 pb-3 border-b border-[#5C1D18]/15">
                <h2 class="font-serif text-lg font-bold text-[#5C1D18]">Riwayat Pendaftaran Lomba</h2>
                <a href="{{ route('jelajahi') }}" class="text-xs font-serif font-bold text-[#065245] hover:underline">
                    Daftar Cabang Baru
                </a>
            </div>

            @forelse ($pendaftarans as $item)
                @php
                    $cabangItem = $item->cabangLomba ?? ($item->cabang ?? null);
                    $eventItem = $cabangItem?->event ?? ($item->event ?? null);
                    $statusItem = $item->status ?? $item->status_pendaftaran ?? 'Menunggu Verifikasi';
                @endphp
                <div class="bg-[#F8F3E9] border border-[#5C1D18]/10 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-0.5">
                        <p class="font-serif text-sm font-bold text-[#5C1D18]">
                            {{ $cabangItem->nama_cabang ?? $cabangItem->nama_lomba ?? 'Cabang Lomba' }}
                        </p>
                        <p class="text-xs font-serif text-[#5C1D18]/75">
                            Event: {{ $eventItem->nama_event ?? 'PNL Fest' }}
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="px-3.5 py-1 rounded-full text-xs font-serif font-bold bg-[#FAF3DC] text-[#5C1D18] border border-[#5C1D18]/20">
                            {{ ucfirst((string) $statusItem) }}
                        </span>
                        @if($eventItem && ($eventItem->id_event ?? $eventItem->id))
                            <a href="{{ route('event.show', $eventItem->id_event ?? $eventItem->id) }}"
                               class="px-4 py-1.5 rounded-full text-xs font-serif font-bold bg-[#065245] text-[#FAF3DC] hover:opacity-90 transition">
                                Detail Event
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-8 text-center space-y-3">
                    <p class="font-serif text-sm text-[#5C1D18]/75">
                        Kamu belum mendaftar ke cabang lomba mana pun.
                    </p>
                    <a href="{{ route('jelajahi') }}"
                       class="inline-block px-6 py-2.5 rounded-full bg-[#EAA44F] text-white font-serif font-bold text-xs hover:opacity-90 transition">
                        Cari Event & Cabang Lomba
                    </a>
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection
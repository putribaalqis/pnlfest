@extends('layouts.app')

@section('title', 'Verifikasi Pendaftaran | PNL FEST')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10">
    <h1 class="font-serif text-3xl font-bold mb-6">Verifikasi Pendaftaran</h1>

    @if (session('sukses'))
        <p class="text-sm text-green-700 bg-green-50 p-3 rounded mb-4">{{ session('sukses') }}</p>
    @endif

    <div class="flex flex-wrap gap-2 mb-4 text-xs">
        @foreach ([null => 'Semua', 'menunggu' => 'Menunggu', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak'] as $nilai => $label)
            <a href="{{ route('verifikasi.index', $nilai ? ['status' => $nilai] : []) }}"
               class="px-3 py-1 rounded-full border border-[#7a2a1f] {{ request('status') == $nilai ? 'bg-[#7a2a1f] text-white' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    @if ($pendaftaran->isEmpty())
        <p class="text-center py-12">Belum ada pendaftaran.</p>
    @else
        <div class="overflow-x-auto bg-white rounded-2xl shadow">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#fbeecb]">
                    <tr>
                        <th class="px-4 py-3">Peserta</th>
                        <th class="px-4 py-3">Event / Cabang</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">KRS/KTM</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pendaftaran as $p)
                        <tr class="border-t align-top">
                            <td class="px-4 py-3">
                                <p class="font-semibold">{{ $p->peserta->nama_lengkap }}</p>
                                <p class="text-xs">{{ $p->peserta->nim }} · {{ $p->peserta->prodi }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <p>{{ $p->cabangLomba->event->nama_event }}</p>
                                <p class="text-xs">{{ $p->cabangLomba->nama_cabang }}</p>
                            </td>
                            <td class="px-4 py-3">{{ \Carbon\Carbon::parse($p->tanggal_daftar)->translatedFormat('d F Y') }}</td>
                            <td class="px-4 py-3">
                                @if ($p->peserta->file_krs_ktm)
                                    <a href="{{ asset('storage/' . $p->peserta->file_krs_ktm) }}" target="_blank" class="underline">Lihat</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-block rounded-full px-3 py-0.5 text-xs bg-[#fbeecb]">{{ ucfirst($p->status_pendaftaran) }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <form method="POST" action="{{ route('verifikasi.update', $p->id_pendaftaran) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status_pendaftaran" value="diterima">
                                        <button class="bg-green-600 text-white rounded-full px-3 py-1 text-xs">Terima</button>
                                    </form>
                                    <form method="POST" action="{{ route('verifikasi.update', $p->id_pendaftaran) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status_pendaftaran" value="ditolak">
                                        <button class="bg-red-500 text-white rounded-full px-3 py-1 text-xs">Tolak</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection